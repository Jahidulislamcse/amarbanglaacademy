<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BatchStudentsController extends Controller
{
    /**
     * Return the list of enrolled students (name & phone) for the next batch.
     */
    public function nextBatchStudents(Request $request): JsonResponse
    {
        $configuredKey = config('services.portal.api_key');
        if (!empty($configuredKey)) {
            $providedKey = $request->header('X-API-Key')
                ?? $request->bearerToken()
                ?? $request->query('api_key');

            if (!is_string($providedKey) || !hash_equals((string) $configuredKey, $providedKey)) {
                return $this->withCorsHeaders(response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401));
            }
        }

        $batch = $this->resolveNextBatch($request);

        if (!$batch) {
            return $this->withCorsHeaders(response()->json([
                'success' => true,
                'batch' => null,
                'students' => [],
                'message' => 'No active or upcoming batch found.',
            ]));
        }

        $enrollments = $batch->enrollments()
            ->whereIn('status', ['active', 'completed'])
            ->orderByDesc('enrolled_at')
            ->orderByDesc('id')
            ->get(['id', 'student_name', 'student_phone', 'enrolled_at']);

        $students = $enrollments->map(fn ($enrollment) => [
            'id' => $enrollment->id,
            'name' => $enrollment->student_name,
            'phone' => $enrollment->student_phone,
            'enrolled_at' => $enrollment->enrolled_at?->toIso8601String(),
        ])->values();

        return $this->withCorsHeaders(response()->json([
            'success' => true,
            'batch' => [
                'id' => $batch->id,
                'name' => $batch->name,
                'batch_number' => $batch->batch_number,
                'batch_code' => $batch->display_code,
                'status' => $batch->status,
                'enrollment_open' => (bool) $batch->enrollment_open,
                'start_date' => $batch->start_date?->toDateString(),
                'formatted_start_date' => $batch->formatted_start_date,
                'total_enrolled' => $students->count(),
            ],
            'students' => $students,
        ]));
    }

    /**
     * Handle CORS preflight requests for cross-origin portal usage.
     */
    public function preflight(): JsonResponse
    {
        return $this->withCorsHeaders(response()->json(null, 204));
    }

    /**
     * Resolve the target "next batch" (or explicit batch_id / batch_number if provided).
     */
    protected function resolveNextBatch(Request $request): ?Batch
    {
        if ($request->filled('batch_id')) {
            return Batch::where('is_active', true)
                ->find((int) $request->query('batch_id'));
        }

        if ($request->filled('batch_code')) {
            return Batch::where('is_active', true)
                ->where('batch_code', strtoupper(trim((string) $request->query('batch_code'))))
                ->first();
        }

        if ($request->filled('batch_number')) {
            return Batch::where('is_active', true)
                ->where('batch_number', (int) $request->query('batch_number'))
                ->first();
        }

        // 1. Prefer active upcoming batch (prioritizing open enrollment, then earliest batch number)
        $upcoming = Batch::where('is_active', true)
            ->where('status', 'upcoming')
            ->orderByDesc('enrollment_open')
            ->orderBy('batch_number', 'asc')
            ->orderBy('id', 'asc')
            ->first();

        if ($upcoming) {
            return $upcoming;
        }

        // 2. Fallback to active batch currently open for enrollment
        $open = Batch::where('is_active', true)
            ->where('enrollment_open', true)
            ->orderByDesc('batch_number')
            ->orderByDesc('id')
            ->first();

        if ($open) {
            return $open;
        }

        // 3. Final fallback to latest active batch
        return Batch::where('is_active', true)
            ->orderByDesc('batch_number')
            ->orderByDesc('id')
            ->first();
    }

    protected function withCorsHeaders(JsonResponse $response): JsonResponse
    {
        return $response
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-API-Key');
    }
}
