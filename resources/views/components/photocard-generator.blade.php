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

        // 1. Deep Royal Emerald-Obsidian Studio Background
        const bgGrad = ctx.createRadialGradient(W * 0.5, H * 0.34, 80, W * 0.5, H * 0.5, W * 0.78);
        bgGrad.addColorStop(0, '#065f46');
        bgGrad.addColorStop(0.45, '#03281f');
        bgGrad.addColorStop(1, '#050b16');
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        // Subtle diagonal editorial light beams & geometric grid accents
        ctx.save();
        const beamGrad = ctx.createLinearGradient(0, 0, W, H);
        beamGrad.addColorStop(0, 'rgba(251, 191, 36, 0.08)');
        beamGrad.addColorStop(0.5, 'rgba(16, 185, 129, 0.03)');
        beamGrad.addColorStop(1, 'rgba(251, 191, 36, 0.07)');
        ctx.fillStyle = beamGrad;
        ctx.beginPath();
        ctx.moveTo(0, 0);
        ctx.lineTo(W * 0.45, 0);
        ctx.lineTo(W, H * 0.65);
        ctx.lineTo(W, H);
        ctx.lineTo(W * 0.55, H);
        ctx.lineTo(0, H * 0.35);
        ctx.closePath();
        ctx.fill();

        // Subtle decorative dots top-right & bottom-left
        ctx.fillStyle = 'rgba(251, 191, 36, 0.14)';
        for (let r = 0; r < 5; r++) {
            for (let c = 0; c < 5; c++) {
                ctx.beginPath();
                ctx.arc(W - 140 + c * 18, 175 + r * 18, 2.5, 0, Math.PI * 2);
                ctx.fill();
            }
        }
        ctx.restore();

        // 2. Brushed Metallic Gold Outer Frame + Inner Hairline
        const goldBorder = ctx.createLinearGradient(0, 0, W, H);
        goldBorder.addColorStop(0, '#fde68a');
        goldBorder.addColorStop(0.3, '#d97706');
        goldBorder.addColorStop(0.65, '#fef08a');
        goldBorder.addColorStop(1, '#b45309');

        ctx.strokeStyle = goldBorder;
        ctx.lineWidth = 7;
        drawRoundedRect(ctx, 24, 24, W - 48, H - 48, 30);
        ctx.stroke();

        ctx.strokeStyle = 'rgba(167, 243, 208, 0.35)';
        ctx.lineWidth = 2;
        drawRoundedRect(ctx, 38, 38, W - 76, H - 76, 22);
        ctx.stroke();

        // 3. Top Header: White Logo Card (left) + Graduate Badge (right)
        if (state.logoImg) {
            ctx.save();
            ctx.shadowColor = 'rgba(0, 0, 0, 0.35)';
            ctx.shadowBlur = 16;
            ctx.shadowOffsetY = 6;
            ctx.fillStyle = '#ffffff';
            drawRoundedRect(ctx, 64, 58, 224, 76, 18);
            ctx.fill();
            ctx.restore();

            const ratio = Math.min(194 / state.logoImg.width, 54 / state.logoImg.height);
            const lw = state.logoImg.width * ratio;
            const lh = state.logoImg.height * ratio;
            ctx.drawImage(state.logoImg, 64 + (224 - lw) / 2, 58 + (76 - lh) / 2, lw, lh);
        }

        // Top-right Official Graduate Pill
        ctx.save();
        ctx.fillStyle = 'rgba(251, 191, 36, 0.14)';
        drawRoundedRect(ctx, W - 360, 62, 296, 68, 18);
        ctx.fill();
        ctx.strokeStyle = 'rgba(251, 191, 36, 0.65)';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        ctx.textAlign = 'right';
        ctx.fillStyle = '#fde68a';
        ctx.font = '800 22px "Hind Siliguri", sans-serif';
        ctx.fillText('কোর্স সমাপনী সম্মাননা', W - 82, 92);
        ctx.fillStyle = '#a7f3d0';
        ctx.font = '700 17px "Hind Siliguri", sans-serif';
        ctx.fillText((certNumber ? certNumber + '  •  ' : '') + batchName, W - 82, 118);
        ctx.restore();

        // 4. Studio-Lit Portrait Frame
        const cx = W / 2;
        const cy = 335;
        const radius = 172;

        // Soft golden studio halo behind portrait
        ctx.save();
        const haloGrad = ctx.createRadialGradient(cx, cy, radius * 0.7, cx, cy, radius + 65);
        haloGrad.addColorStop(0, 'rgba(251, 191, 36, 0.35)');
        haloGrad.addColorStop(0.6, 'rgba(16, 185, 129, 0.14)');
        haloGrad.addColorStop(1, 'rgba(0, 0, 0, 0)');
        ctx.fillStyle = haloGrad;
        ctx.beginPath();
        ctx.arc(cx, cy, radius + 65, 0, Math.PI * 2);
        ctx.fill();

        // Outer metallic gold ring
        ctx.beginPath();
        ctx.arc(cx, cy, radius + 13, 0, Math.PI * 2);
        const ringGrad = ctx.createLinearGradient(cx - radius, cy - radius, cx + radius, cy + radius);
        ringGrad.addColorStop(0, '#fef08a');
        ringGrad.addColorStop(0.35, '#f59e0b');
        ringGrad.addColorStop(0.7, '#10b981');
        ringGrad.addColorStop(1, '#fbbf24');
        ctx.fillStyle = ringGrad;
        ctx.fill();

        // Crisp white inner mat
        ctx.beginPath();
        ctx.arc(cx, cy, radius + 5, 0, Math.PI * 2);
        ctx.fillStyle = '#ffffff';
        ctx.fill();

        // Inner circular clip for user photo
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.closePath();
        ctx.clip();

        ctx.fillStyle = '#0f172a';
        ctx.fillRect(cx - radius, cy - radius, radius * 2, radius * 2);

        if (state.userImg) {
            const img = state.userImg;
            const baseScale = Math.max((radius * 2) / img.width, (radius * 2) / img.height);
            const finalScale = baseScale * zoom;
            const dw = img.width * finalScale;
            const dh = img.height * finalScale;
            ctx.drawImage(img, cx - dw / 2, cy - dh / 2 + offsetY, dw, dh);
        } else {
            ctx.fillStyle = '#94a3b8';
            ctx.textAlign = 'center';
            ctx.font = 'bold 26px "Hind Siliguri", sans-serif';
            ctx.fillText('আপনার ছবি এখানে', cx, cy - 8);
            ctx.font = '500 19px "Hind Siliguri", sans-serif';
            ctx.fillStyle = '#64748b';
            ctx.fillText('বাম পাশ থেকে ছবি আপলোড করুন', cx, cy + 28);
        }
        ctx.restore();

        // 5. Overlapping Gold Metallic Ribbon Badge across bottom of portrait
        ctx.save();
        ctx.shadowColor = 'rgba(0, 0, 0, 0.45)';
        ctx.shadowBlur = 18;
        ctx.shadowOffsetY = 6;
        const ribbonGrad = ctx.createLinearGradient(cx - 230, 496, cx + 230, 548);
        ribbonGrad.addColorStop(0, '#f59e0b');
        ribbonGrad.addColorStop(0.5, '#fde047');
        ribbonGrad.addColorStop(1, '#d97706');
        ctx.fillStyle = ribbonGrad;
        drawRoundedRect(ctx, cx - 230, 494, 460, 52, 26);
        ctx.fill();
        ctx.restore();

        ctx.textAlign = 'center';
        ctx.fillStyle = '#022c22';
        ctx.font = '800 23px "Hind Siliguri", sans-serif';
        ctx.fillText('★  সফলভাবে কোর্স সম্পন্ন করেছি!  ★', cx, 528);

        // 6. Student Name (auto-scaled so long names never clip)
        let nameFontSize = 48;
        ctx.font = `800 ${nameFontSize}px "Hind Siliguri", sans-serif`;
        while (ctx.measureText(studentName).width > W - 150 && nameFontSize > 28) {
            nameFontSize -= 2;
            ctx.font = `800 ${nameFontSize}px "Hind Siliguri", sans-serif`;
        }
        ctx.save();
        ctx.shadowColor = 'rgba(0, 0, 0, 0.5)';
        ctx.shadowBlur = 12;
        ctx.fillStyle = '#ffffff';
        ctx.fillText(studentName, cx, 610);
        ctx.restore();

        // 7. Frosted Glass Course Showcase Card
        ctx.save();
        ctx.fillStyle = 'rgba(6, 78, 59, 0.48)';
        drawRoundedRect(ctx, 88, 636, W - 176, 114, 20);
        ctx.fill();
        ctx.strokeStyle = 'rgba(52, 211, 153, 0.45)';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        ctx.fillStyle = '#6ee7b7';
        ctx.font = '800 32px "Hind Siliguri", sans-serif';
        ctx.fillText('“' + courseTitle + '”', cx, 686);

        ctx.fillStyle = '#e2e8f0';
        ctx.font = '600 20px "Hind Siliguri", sans-serif';
        ctx.fillText('১ মাস মেয়াদী অনলাইন প্রশিক্ষণ • Journalists Care and Capacity Foundation (NC26-7RQ30ZJCBB)', cx, 726);
        ctx.restore();

        // 8. High-Contrast Promotional Footer Banner
        ctx.save();
        const promoGrad = ctx.createLinearGradient(64, 778, W - 64, 1004);
        promoGrad.addColorStop(0, 'rgba(15, 23, 42, 0.96)');
        promoGrad.addColorStop(1, 'rgba(2, 44, 34, 0.96)');
        ctx.fillStyle = promoGrad;
        drawRoundedRect(ctx, 64, 778, W - 128, 224, 24);
        ctx.fill();
        ctx.strokeStyle = 'rgba(251, 191, 36, 0.65)';
        ctx.lineWidth = 2;
        ctx.stroke();

        ctx.fillStyle = '#fde047';
        ctx.font = '800 28px "Hind Siliguri", sans-serif';
        ctx.fillText('সাংবাদিকতা, আইন ও উপস্থাপনায় নিজেকে গড়তে চান?', cx, 830);

        ctx.fillStyle = '#f1f5f9';
        ctx.font = '600 21px "Hind Siliguri", sans-serif';
        ctx.fillText('৮টি লাইভ ক্লাস, রেকর্ডিং ও অফিসিয়াল সার্টিফিকেটসহ নতুন ব্যাচে ভর্তি চলছে!', cx, 872);

        // Bright Emerald-Gold Action Bar
        const ctaGrad = ctx.createLinearGradient(110, 904, W - 110, 972);
        ctaGrad.addColorStop(0, '#059669');
        ctaGrad.addColorStop(1, '#0d9488');
        ctx.fillStyle = ctaGrad;
        drawRoundedRect(ctx, 110, 904, W - 220, 68, 18);
        ctx.fill();
        ctx.strokeStyle = 'rgba(253, 224, 71, 0.65)';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        ctx.fillStyle = '#ffffff';
        ctx.font = '800 23px "Hind Siliguri", sans-serif';
        ctx.fillText('ভর্তি হতে ভিজিট: ' + siteUrl + '   |   হেল্পলাইন: ০১৩৩২-৫৪৯৫৪৯', cx, 946);
        ctx.restore();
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
