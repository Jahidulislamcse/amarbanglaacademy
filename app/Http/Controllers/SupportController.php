<?php

namespace App\Http\Controllers;

use App\Models\SupportReply;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    /**
     * Public Support Desk & Ticket Tracking
     */
    public function publicIndex(Request $request)
    {
        $trackedTicket = null;
        if ($request->filled('ticket_number')) {
            $ticketNumber = strtoupper(trim((string) $request->query('ticket_number')));
            $phone = trim((string) $request->query('phone', ''));

            $query = SupportTicket::with('replies.user')
                ->where('ticket_number', $ticketNumber);

            if ($phone !== '') {
                $query->where('phone', $phone);
            }

            $trackedTicket = $query->first();
        }

        return view('support.index', compact('trackedTicket'));
    }

    /**
     * Store Public Support Ticket
     */
    public function publicStore(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:120'],
            'category' => ['required', 'string', 'in:general,payment,class,certificate,technical'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:3000'],
        ], [
            'name.required' => 'আপনার নাম লিখুন।',
            'phone.required' => 'মোবাইল নম্বর লিখুন।',
            'subject.required' => 'সমস্যার বিষয় লিখুন।',
            'message.required' => 'বিস্তারিত বার্তা লিখুন।',
        ]);

        $ticket = SupportTicket::create([
            'ticket_number' => SupportTicket::generateTicketNumber(),
            'user_id' => Auth::id(),
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'email' => $validated['email'] ?? null,
            'category' => $validated['category'],
            'subject' => trim($validated['subject']),
            'status' => 'open',
            'last_reply_at' => now(),
        ]);

        SupportReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'is_admin' => false,
            'message' => trim($validated['message']),
        ]);

        return redirect()->route('support.index', [
            'ticket_number' => $ticket->ticket_number,
            'phone' => $ticket->phone,
        ])->with('success', "আপনার সাপোর্ট টিকেট ({$ticket->ticket_number}) সফলভাবে জমা হয়েছে! আমাদের টিম শীঘ্রই উত্তর দেবে।");
    }

    /**
     * Student Portal Support Index
     */
    public function studentIndex()
    {
        $user = Auth::user();

        $tickets = SupportTicket::withCount('replies')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if (!empty($user->phone)) {
                    $q->orWhere('phone', $user->phone);
                }
            })
            ->orderByDesc('last_reply_at')
            ->orderByDesc('id')
            ->get();

        return view('student.support.index', compact('user', 'tickets'));
    }

    /**
     * Student Portal: Create Support Ticket
     */
    public function studentStore(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'category' => ['required', 'string', 'in:general,payment,class,certificate,technical'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:3000'],
        ], [
            'subject.required' => 'সমস্যার বিষয় লিখুন।',
            'message.required' => 'বিস্তারিত বার্তা লিখুন।',
        ]);

        $ticket = SupportTicket::create([
            'ticket_number' => SupportTicket::generateTicketNumber(),
            'user_id' => $user->id,
            'name' => $user->name,
            'phone' => $user->phone ?? $user->username ?? '',
            'email' => $user->email,
            'category' => $validated['category'],
            'subject' => trim($validated['subject']),
            'status' => 'open',
            'last_reply_at' => now(),
        ]);

        SupportReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'is_admin' => false,
            'message' => trim($validated['message']),
        ]);

        return redirect()->route('student.support.show', $ticket->id)
            ->with('success', "সাপোর্ট টিকেট ({$ticket->ticket_number}) তৈরি হয়েছে!");
    }

    /**
     * Student Portal: View Ticket Thread
     */
    public function studentShow(SupportTicket $ticket)
    {
        $user = Auth::user();
        if ($ticket->user_id !== $user->id && (empty($user->phone) || $ticket->phone !== $user->phone)) {
            abort(403);
        }

        $ticket->load('replies.user');

        return view('student.support.show', compact('user', 'ticket'));
    }

    /**
     * Student Portal: Reply to Ticket
     */
    public function studentReply(Request $request, SupportTicket $ticket)
    {
        $user = Auth::user();
        if ($ticket->user_id !== $user->id && (empty($user->phone) || $ticket->phone !== $user->phone)) {
            abort(403);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:3000'],
        ], [
            'message.required' => 'উত্তর বা বার্তা লিখুন।',
        ]);

        SupportReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'is_admin' => false,
            'message' => trim($validated['message']),
        ]);

        $ticket->update([
            'status' => 'open',
            'last_reply_at' => now(),
        ]);

        return back()->with('success', 'আপনার বার্তা পাঠানো হয়েছে।');
    }
}
