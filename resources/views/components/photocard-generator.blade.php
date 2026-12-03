@props([
    'studentName' => 'শিক্ষার্থী',
    'courseTitle' => 'সাংবাদিকতা, আইন ও উপস্থাপনা',
    'batchName' => '১ম ব্যাচ',
    'certificateNumber' => '',
    'modalId' => 'photocardModal',
])

<!-- Photocard Generator Modal -->
<div id="{{ $modalId }}" class="no-print hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/85 backdrop-blur-xs">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-4xl rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden text-slate-800">

            <!-- Modal Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 text-white flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-400/20 text-amber-400 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-image"></i>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black">কোর্স সমাপনী প্রমোশনাল ফটোকার্ড তৈরি করুন</h3>
                        <p class="text-[11px] sm:text-xs text-emerald-200">আপনার ছবি আপলোড করে সোশ্যাল মিডিয়ায় শেয়ারযোগ্য ফটোকার্ড ডাউনলোড করুন</p>
                    </div>
                </div>
                <button type="button" onclick="closePhotocardModal('{{ $modalId }}')"
                        class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- Left: Controls -->
                <div class="lg:col-span-5 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">
                            ১. আপনার ছবি নির্বাচন করুন <span class="text-rose-500">*</span>
                        </label>
                        <label class="flex flex-col items-center justify-center gap-2 p-4 rounded-2xl border-2 border-dashed border-emerald-300 bg-emerald-50/50 hover:bg-emerald-50 cursor-pointer transition text-center">
                            <i class="fa-solid fa-cloud-arrow-up text-2xl text-emerald-600"></i>
                            <span class="text-xs font-bold text-emerald-900" id="{{ $modalId }}_fileLabel">ছবি আপলোড করতে এখানে ক্লিক করুন</span>
                            <span class="text-[10px] text-slate-500">JPG, PNG বা WEBP (পরিষ্কার পোর্ট্রেট ছবি)</span>
                            <input type="file" accept="image/*" class="hidden" onchange="handlePhotocardImageUpload(event, '{{ $modalId }}')">
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            ২. কার্ডে প্রদর্শিত নাম
                        </label>
                        <input type="text"
                               id="{{ $modalId }}_nameInput"
                               value="{{ $studentName }}"
                               oninput="renderPhotocard('{{ $modalId }}')"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-bold text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            ৩. ছবির জুম / পজিশন সমন্বয়
                        </label>
                        <div class="space-y-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-[11px]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-slate-600">জুম:</span>
                                <input type="range" min="1" max="2.2" step="0.05" value="1"
                                       id="{{ $modalId }}_zoomInput"
                                       oninput="renderPhotocard('{{ $modalId }}')"
                                       class="w-40 accent-emerald-600">
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-slate-600">উপর-নিচ:</span>
                                <input type="range" min="-80" max="80" step="2" value="0"
                                       id="{{ $modalId }}_offsetYInput"
                                       oninput="renderPhotocard('{{ $modalId }}')"
                                       class="w-40 accent-emerald-600">
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900 leading-relaxed">
                        <i class="fa-solid fa-bullhorn text-amber-600 mr-1"></i>
                        এই ফটোকার্ডটিতে আপনার অর্জনের পাশাপাশি <strong>আমার বাংলা একাডেমি</strong>-এর কোর্সের প্রমোশনাল তথ্য ও ভর্তির আহ্বান যুক্ত থাকবে।
                    </div>

                    <button type="button"
                            onclick="downloadPhotocard('{{ $modalId }}', '{{ $certificateNumber ?: 'amar-bangla-academy' }}')"
                            class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-xs sm:text-sm shadow-lg shadow-emerald-600/25 flex items-center justify-center gap-2 transition cursor-pointer">
                        <i class="fa-solid fa-download"></i>
                        <span>ফটোকার্ড ডাউনলোড করুন (PNG)</span>
                    </button>
                </div>

                <!-- Right: Live Canvas Preview -->
                <div class="lg:col-span-7 flex flex-col items-center">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                        লাইভ প্রিভিউ (১০৮০ × ১০৮০ পিক্সেল)
                    </div>
                    <div class="w-full max-w-[440px] aspect-square rounded-2xl overflow-hidden shadow-xl border border-slate-200 bg-slate-900">
                        <canvas id="{{ $modalId }}_canvas"
                                width="1080"
                                height="1080"
                                data-course="{{ $courseTitle }}"
                                data-batch="{{ $batchName }}"
                                data-cert="{{ $certificateNumber }}"
                                data-site="{{ preg_replace('#^https?://#', '', url('/')) }}"
                                class="w-full h-full block"></canvas>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@once
<script>
    window._photocardState = window._photocardState || {};

    function openPhotocardModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.remove('hidden');

        if (!window._photocardState[modalId]) {
            window._photocardState[modalId] = { userImg: null, logoImg: null };
            const logo = new Image();
            logo.onload = function () {
                window._photocardState[modalId].logoImg = logo;
                renderPhotocard(modalId);
            };
            logo.src = '{{ asset("images/AmarBanglaAcademy.png") }}';
        }
        renderPhotocard(modalId);
    }

    function closePhotocardModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.add('hidden');
    }

    function handlePhotocardImageUpload(event, modalId) {
        const file = event.target.files && event.target.files[0];
        if (!file) return;

        const label = document.getElementById(modalId + '_fileLabel');
        if (label) label.textContent = file.name;

        const reader = new FileReader();
        reader.onload = function (e) {
            const img = new Image();
            img.onload = function () {
                window._photocardState[modalId] = window._photocardState[modalId] || {};
                window._photocardState[modalId].userImg = img;
                renderPhotocard(modalId);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function drawRoundedRect(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + w - r, y);
        ctx.quadraticCurveTo(x + w, y, x + w, y + r);
        ctx.lineTo(x + w, y + h - r);
        ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
        ctx.lineTo(x + r, y + h);
        ctx.quadraticCurveTo(x, y + h, x, y + h - r);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();
    }

    function renderPhotocard(modalId) {
        const canvas = document.getElementById(modalId + '_canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const W = canvas.width;
        const H = canvas.height;
        const state = window._photocardState[modalId] || {};

        const studentName = (document.getElementById(modalId + '_nameInput')?.value || 'শিক্ষার্থী').trim();
        const zoom = parseFloat(document.getElementById(modalId + '_zoomInput')?.value || '1');
        const offsetY = parseFloat(document.getElementById(modalId + '_offsetYInput')?.value || '0');
        const courseTitle = canvas.dataset.course || 'সাংবাদিকতা, আইন ও উপস্থাপনা';
        const batchName = canvas.dataset.batch || '১ম ব্যাচ';
        const certNumber = canvas.dataset.cert || '';
        const siteUrl = canvas.dataset.site || 'amarbanglaacademy.com';

        // 1. Background gradient
        const bgGrad = ctx.createLinearGradient(0, 0, W, H);
        bgGrad.addColorStop(0, '#022c22');
        bgGrad.addColorStop(0.5, '#0f172a');
        bgGrad.addColorStop(1, '#064e3b');
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        // Ambient glow circles
        ctx.save();
        ctx.fillStyle = 'rgba(245, 158, 11, 0.12)';
        ctx.beginPath();
        ctx.arc(W * 0.88, H * 0.14, 210, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = 'rgba(16, 185, 129, 0.14)';
        ctx.beginPath();
        ctx.arc(W * 0.12, H * 0.82, 240, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        // Outer gold border frame
        ctx.strokeStyle = '#d97706';
        ctx.lineWidth = 6;
        drawRoundedRect(ctx, 26, 26, W - 52, H - 52, 28);
        ctx.stroke();

        ctx.strokeStyle = 'rgba(16, 185, 129, 0.5)';
        ctx.lineWidth = 2;
        drawRoundedRect(ctx, 38, 38, W - 76, H - 76, 22);
        ctx.stroke();

        // 2. Top Header: Logo Pill + Title
        if (state.logoImg) {
            ctx.fillStyle = '#ffffff';
            drawRoundedRect(ctx, 64, 62, 210, 74, 16);
            ctx.fill();
            const ratio = Math.min(182 / state.logoImg.width, 54 / state.logoImg.height);
            const lw = state.logoImg.width * ratio;
            const lh = state.logoImg.height * ratio;
            ctx.drawImage(state.logoImg, 64 + (210 - lw) / 2, 62 + (74 - lh) / 2, lw, lh);
        }

        ctx.textAlign = 'right';
        ctx.fillStyle = '#fbbf24';
        ctx.font = 'bold 24px "Hind Siliguri", sans-serif';
        ctx.fillText('আমার বাংলা একাডেমি', W - 68, 92);
        ctx.fillStyle = '#a7f3d0';
        ctx.font = '600 18px "Hind Siliguri", sans-serif';
        ctx.fillText('অফিসিয়াল কোর্স সমাপনী ফটোকার্ড', W - 68, 122);

        // 3. Center Portrait Frame
        const cx = W / 2;
        const cy = 350;
        const radius = 165;

        // Outer gold ring
        ctx.save();
        ctx.beginPath();
        ctx.arc(cx, cy, radius + 12, 0, Math.PI * 2);
        const ringGrad = ctx.createLinearGradient(cx - radius, cy - radius, cx + radius, cy + radius);
        ringGrad.addColorStop(0, '#fbbf24');
        ringGrad.addColorStop(0.5, '#10b981');
        ringGrad.addColorStop(1, '#f59e0b');
        ctx.fillStyle = ringGrad;
        ctx.fill();

        // Inner circular clip for user image
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.closePath();
        ctx.clip();

        ctx.fillStyle = '#1e293b';
        ctx.fillRect(cx - radius, cy - radius, radius * 2, radius * 2);

        if (state.userImg) {
            const img = state.userImg;
            const baseScale = Math.max((radius * 2) / img.width, (radius * 2) / img.height);
            const finalScale = baseScale * zoom;
            const dw = img.width * finalScale;
            const dh = img.height * finalScale;
            ctx.drawImage(img, cx - dw / 2, cy - dh / 2 + offsetY, dw, dh);
        } else {
            ctx.fillStyle = '#64748b';
            ctx.textAlign = 'center';
            ctx.font = 'bold 24px "Hind Siliguri", sans-serif';
            ctx.fillText('আপনার ছবি', cx, cy - 6);
            ctx.font = '500 18px "Hind Siliguri", sans-serif';
            ctx.fillText('বাম পাশ থেকে আপলোড করুন', cx, cy + 26);
        }
        ctx.restore();

        // 4. Completion Badge
        ctx.fillStyle = '#f59e0b';
        drawRoundedRect(ctx, cx - 190, 542, 380, 46, 23);
        ctx.fill();
        ctx.textAlign = 'center';
        ctx.fillStyle = '#022c22';
        ctx.font = '800 22px "Hind Siliguri", sans-serif';
        ctx.fillText('সফলভাবে কোর্স সম্পন্ন করেছি!', cx, 573);

        // 5. Student Name & Course Info
        ctx.fillStyle = '#ffffff';
        ctx.font = '800 44px "Hind Siliguri", sans-serif';
        ctx.fillText(studentName, cx, 646);

        ctx.fillStyle = '#34d399';
        ctx.font = '800 32px "Hind Siliguri", sans-serif';
        ctx.fillText('“' + courseTitle + '”', cx, 700);

        ctx.fillStyle = '#cbd5e1';
        ctx.font = '600 22px "Hind Siliguri", sans-serif';
        const subText = '১ মাস মেয়াদী অনলাইন ব্যবহারিক প্রশিক্ষণ কোর্স • ' + batchName + (certNumber ? ' • ' + certNumber : '');
        ctx.fillText(subText, cx, 742);

        // 6. Promotional Course Banner at Bottom
        ctx.fillStyle = 'rgba(15, 23, 42, 0.9)';
        drawRoundedRect(ctx, 64, 790, W - 128, 210, 24);
        ctx.fill();
        ctx.strokeStyle = 'rgba(251, 191, 36, 0.55)';
        ctx.lineWidth = 2;
        ctx.stroke();

        ctx.fillStyle = '#fbbf24';
        ctx.font = '800 26px "Hind Siliguri", sans-serif';
        ctx.fillText('সাংবাদিকতা, আইন ও উপস্থাপনায় ক্যারিয়ার গড়তে চান?', cx, 842);

        ctx.fillStyle = '#e2e8f0';
        ctx.font = '600 21px "Hind Siliguri", sans-serif';
        ctx.fillText('১২টি লাইভ ক্লাস, রেকর্ডিং ও সার্টিফিকেটসহ ভর্তি চলছে আমার বাংলা একাডেমিতে!', cx, 884);

        // CTA Pill inside promo box
        ctx.fillStyle = '#059669';
        drawRoundedRect(ctx, 130, 914, W - 260, 56, 16);
        ctx.fill();

        ctx.fillStyle = '#ffffff';
        ctx.font = '800 22px "Hind Siliguri", sans-serif';
        ctx.fillText('ভিজিট: ' + siteUrl + '  |  হেল্পলাইন: ০১৩৩২-৫৪৯৫৪৯', cx, 950);
    }

    function downloadPhotocard(modalId, certNumber) {
        const canvas = document.getElementById(modalId + '_canvas');
        if (!canvas) return;
        const link = document.createElement('a');
        link.download = 'photocard-' + (certNumber || 'course-completion') + '.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
</script>
@endonce
