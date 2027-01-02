@if(isset($publicRecordings) && $publicRecordings->isNotEmpty())
@php
    $publicRecItems = $publicRecordings->map(function ($rec) {
        $embed = $rec->embed_info;
        $ytId = $rec->youtube_id;
        return [
            'id' => $rec->id,
            'title' => $rec->title,
            'batch_name' => $rec->batch?->name ?? 'অফিশিয়াল ব্যাচ',
            'duration' => $rec->recording_duration ?? '',
            'notes' => $rec->recording_notes ?? '',
            'date' => $rec->starts_at ? $rec->starts_at->format('d M, Y') : '',
            'type' => $embed['type'],
            'embed_url' => $embed['embed_url'],
            'raw_url' => $embed['type'] === 'link' ? $rec->recording_url : null,
            'thumbnail_url' => $ytId ? "https://i.ytimg.com/vi/{$ytId}/maxresdefault.jpg" : null,
            'thumbnail_fallback' => $ytId ? "https://i.ytimg.com/vi/{$ytId}/hqdefault.jpg" : null,
        ];
    })->values();
    $demoPriceBn = $heroPriceBn ?? \App\Models\Batch::toBanglaNumber(number_format((int) ($activeBatch?->effective_price ?? $flagshipCourse?->effective_price ?? 1499)));
    $demoIsOpen = $heroIsOpen ?? ($isEnrollmentOpen ?? !is_null($activeBatch ?? null));
@endphp
<section id="public-class-recordings" class="py-10 sm:py-14 bg-slate-950 text-white border-y border-slate-800"
         x-data='publicDemoPlayer({!! json_encode($publicRecItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT) !!})'>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-6 sm:mb-8 space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                <i class="fa-solid fa-circle-play"></i> ফ্রি ডেমো ক্লাস রেকর্ডিং
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-white">
                আমাদের লাইভ ক্লাস কেমন হয়? সরাসরি দেখুন
            </h2>
            <p class="text-sm sm:text-base text-slate-300">
                ভর্তির আগেই আমাদের আসল ক্লাস রেকর্ডিং দেখে প্রশিক্ষণ মান ও উপস্থাপনা সম্পর্কে নিশ্চিত হোন।
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Active Video Player (100% Privacy-shielded: zero channel name, zero copy-link, zero YouTube logo) -->
            <div class="lg:col-span-8 bg-slate-900 rounded-2xl border border-slate-800 p-3 sm:p-4 shadow-2xl space-y-3">
                <div x-ref="playerWrapper"
                     class="relative w-full rounded-xl overflow-hidden bg-black border border-slate-800 select-none flex flex-col"
                     oncontextmenu="return false;">

                    <!-- Branded Top Bar (always hides any top iframe title/channel overlay) -->
                    <div class="bg-slate-950 px-3.5 py-2 flex items-center justify-between border-b border-slate-800/80 z-20">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                            <span class="text-xs font-extrabold text-white truncate" x-text="current ? current.title : ''"></span>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-300 bg-emerald-950 border border-emerald-700/60 px-2 py-0.5 rounded-full shrink-0">
                            আমার বাংলা একাডেমি
                        </span>
                    </div>

                    <!-- 16:9 Stage -->
                    <div class="relative w-full aspect-video bg-black overflow-hidden">
                        <template x-if="current && current.type === 'youtube'">
                            <div class="relative w-full h-full overflow-hidden bg-black">
                                <!-- Fixed 66px top & bottom crop hides YouTube channel bar & logo even on small mobile screens -->
                                <iframe x-ref="ytIframe"
                                        id="aba-public-yt-player"
                                        :src="current.embed_url"
                                        class="w-full h-[calc(100%+132px)] -top-[66px] left-0 border-0 absolute pointer-events-none"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"></iframe>

                                <!-- Full-frame Click-to-Play/Pause Shield with Video Thumbnail Preview (zero YouTube UI) -->
                                <div @click="togglePlay()"
                                     class="absolute inset-0 z-10 cursor-pointer flex items-center justify-center transition-colors overflow-hidden"
                                     :class="!isPlaying ? 'bg-slate-950' : 'bg-transparent'">

                                    <!-- Video Thumbnail Preview shown before play or when paused -->
                                    <template x-if="!isPlaying && current && current.thumbnail_url">
                                        <img :src="current.thumbnail_url"
                                             :data-fallback="current.thumbnail_fallback"
                                             onerror="if(!this.dataset.fb && this.dataset.fallback){this.dataset.fb='1';this.src=this.dataset.fallback;}"
                                             alt="ক্লাস রেকর্ডিং প্রিভিউ"
                                             class="absolute inset-0 w-full h-full object-cover pointer-events-none">
                                    </template>
                                    <div x-show="!isPlaying"
                                         class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/35 to-slate-950/50 pointer-events-none"></div>

                                    <!-- Shown before play or when paused (completely hides YouTube 'More videos' & logos) -->
                                    <div x-show="!isPlaying" x-transition.opacity
                                         class="relative z-10 text-center space-y-3 px-4">
                                        <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto rounded-full bg-emerald-600/95 hover:bg-emerald-500 text-white flex items-center justify-center shadow-2xl shadow-emerald-600/40 border-4 border-white/20 transition transform hover:scale-105">
                                            <i class="fa-solid fa-play text-xl sm:text-2xl ml-1"></i>
                                        </div>
                                        <div>
                                            <span class="inline-block px-3 py-1 rounded-full bg-slate-900/90 border border-slate-700 text-[11px] font-bold text-amber-300">
                                                <span x-text="hasStarted ? 'ক্লাস পজ করা আছে — চালিয়ে যেতে ক্লিক করুন' : 'ফ্রি ডেমো ক্লাস দেখতে প্লে করুন'"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="current && current.type === 'iframe'">
                            <iframe :src="current.embed_url"
                                    class="w-full h-full border-0 absolute inset-0"
                                    allow="autoplay; encrypted-media; picture-in-picture"
                                    allowfullscreen></iframe>
                        </template>

                        <template x-if="current && current.type === 'video'">
                            <video :src="current.embed_url" controls controlsList="nodownload" class="w-full h-full absolute inset-0 bg-black"></video>
                        </template>

                        <template x-if="current && current.type === 'link'">
                            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center space-y-3">
                                <i class="fa-solid fa-circle-play text-4xl text-emerald-400"></i>
                                <p class="text-sm font-bold text-white" x-text="current.title"></p>
                                <a :href="current.raw_url" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold transition">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    <span>ক্লাস রেকর্ডিং দেখুন</span>
                                </a>
                            </div>
                        </template>
                    </div>

                    <!-- Custom Privacy Control Bar (for YouTube) -->
                    <template x-if="current && current.type === 'youtube'">
                        <div class="bg-slate-950 px-3 sm:px-4 py-2.5 border-t border-slate-800 flex items-center gap-2.5 sm:gap-3 z-20">
                            <button type="button" @click="togglePlay()"
                                    class="w-8 h-8 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white flex items-center justify-center shrink-0 transition cursor-pointer"
                                    :title="isPlaying ? 'পজ করুন' : 'চালান'">
                                <i class="fa-solid text-xs" :class="isPlaying ? 'fa-pause' : 'fa-play ml-0.5'"></i>
                            </button>

                            <span class="text-[11px] font-mono text-slate-300 shrink-0 w-24 sm:w-28 text-center"
                                  x-text="formatTime(currentTime) + ' / ' + formatTime(duration)">00:00 / 00:00</span>

                            <input type="range" min="0" :max="duration || 100" step="1"
                                   :value="currentTime"
                                   @input="seekTo($event.target.value)"
                                   class="flex-1 h-1.5 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-emerald-500">

                            <button type="button" @click="toggleMute()"
                                    class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 flex items-center justify-center shrink-0 transition cursor-pointer"
                                    :title="isMuted ? 'আনমিউট করুন' : 'মিউট করুন'">
                                <i class="fa-solid text-xs" :class="isMuted ? 'fa-volume-xmark text-rose-400' : 'fa-volume-high'"></i>
                            </button>

                            <button type="button" @click="toggleFullscreen()"
                                    class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 flex items-center justify-center shrink-0 transition cursor-pointer"
                                    title="ফুলস্ক্রিন">
                                <i class="fa-solid fa-expand text-xs"></i>
                            </button>
                        </div>
                    </template>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1">
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-white" x-text="current ? current.title : ''"></h3>
                        <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-slate-400">
                            <span class="px-2 py-0.5 rounded bg-emerald-950 text-emerald-300 border border-emerald-800/60 font-semibold" x-text="current ? current.batch_name : ''"></span>
                            <template x-if="current && current.duration">
                                <span class="inline-flex items-center gap-1"><i class="fa-regular fa-clock text-amber-400"></i> <span x-text="current.duration"></span></span>
                            </template>
                            <template x-if="current && current.date">
                                <span class="inline-flex items-center gap-1"><i class="fa-regular fa-calendar text-slate-400"></i> <span x-text="current.date"></span></span>
                            </template>
                        </div>
                        <template x-if="current && current.notes">
                            <p class="text-xs text-slate-300 mt-2 leading-relaxed" x-text="current.notes"></p>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Playlist / CTA Card -->
            <div class="lg:col-span-4 space-y-4">
                <template x-if="recordings.length > 1">
                    <div class="bg-slate-900 rounded-2xl border border-slate-800 p-4 space-y-2.5">
                        <div class="text-xs font-bold text-slate-300 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-list-ul text-emerald-400"></i>
                            <span>আরও ডেমো ক্লাস (<span x-text="recordings.length"></span>টি)</span>
                        </div>
                        <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                            <template x-for="(rec, idx) in recordings" :key="rec.id">
                                <button type="button"
                                        @click="selectRecording(idx)"
                                        :class="activeIdx === idx ? 'bg-emerald-600/20 border-emerald-500 text-white' : 'bg-slate-800/60 border-slate-700/70 text-slate-300 hover:bg-slate-800'"
                                        class="w-full text-left p-3 rounded-xl border transition flex items-start gap-2.5 cursor-pointer">
                                    <i class="fa-solid fa-circle-play mt-0.5 shrink-0" :class="activeIdx === idx ? 'text-emerald-400' : 'text-slate-500'"></i>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs font-bold truncate" x-text="rec.title"></div>
                                        <div class="text-[11px] text-slate-400 mt-0.5" x-text="rec.batch_name + (rec.duration ? ' • ' + rec.duration : '')"></div>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <div class="bg-gradient-to-br from-emerald-900/70 to-slate-900 rounded-2xl border border-emerald-500/30 p-5 space-y-3">
                    <h4 class="text-base font-black text-white">সম্পূর্ণ কোর্সের সব লাইভ ক্লাস ও রেকর্ডিং পেতে চান?</h4>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        ভর্তি হলেই পাচ্ছেন ৮টি লাইভ ক্লাস, প্রতিটি ক্লাসের পূর্ণাঙ্গ রেকর্ডিং, স্টাডি ম্যাটেরিয়াল এবং অফিশিয়াল সার্টিফিকেট।
                    </p>
                    @if($demoIsOpen && isset($flagshipCourse) && $flagshipCourse)
                        <a href="{{ route('courses.checkout', $flagshipCourse->slug) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-black text-xs sm:text-sm shadow-lg transition">
                            <span>এখনই ভর্তি হোন (৳{{ $demoPriceBn }})</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    function publicDemoPlayer(items) {
        return {
            recordings: items || [],
            activeIdx: 0,
            ytPlayer: null,
            ytReady: false,
            isPlaying: false,
            hasStarted: false,
            isMuted: false,
            currentTime: 0,
            duration: 0,
            ticker: null,
            get current() {
                return this.recordings[this.activeIdx] || this.recordings[0] || null;
            },
            init() {
                if (this.current && this.current.type === 'youtube') {
                    this.loadYoutubeApi();
                }
            },
            loadYoutubeApi() {
                const initPlayer = () => {
                    const el = document.getElementById('aba-public-yt-player');
                    if (!el || !window.YT || !window.YT.Player) return;
                    if (this.ytPlayer) return;
                    this.ytPlayer = new window.YT.Player(el, {
                        events: {
                            onReady: () => {
                                this.ytReady = true;
                                this.duration = Math.floor(this.ytPlayer.getDuration() || 0);
                            },
                            onStateChange: (e) => {
                                if (e.data === window.YT.PlayerState.PLAYING) {
                                    this.isPlaying = true;
                                    this.hasStarted = true;
                                    this.duration = Math.floor(this.ytPlayer.getDuration() || this.duration || 0);
                                    this.startTicker();
                                } else {
                                    this.isPlaying = false;
                                    this.stopTicker();
                                }
                            }
                        }
                    });
                };

                if (window.YT && window.YT.Player) {
                    this.$nextTick(initPlayer);
                } else {
                    const prev = window.onYouTubeIframeAPIReady;
                    window.onYouTubeIframeAPIReady = () => {
                        if (typeof prev === 'function') prev();
                        initPlayer();
                    };
                    if (!document.querySelector('script[src*="youtube.com/iframe_api"]')) {
                        const s = document.createElement('script');
                        s.src = 'https://www.youtube.com/iframe_api';
                        document.head.appendChild(s);
                    }
                }
            },
            startTicker() {
                this.stopTicker();
                this.ticker = setInterval(() => {
                    if (this.ytPlayer && typeof this.ytPlayer.getCurrentTime === 'function') {
                        this.currentTime = Math.floor(this.ytPlayer.getCurrentTime() || 0);
                        const d = Math.floor(this.ytPlayer.getDuration() || 0);
                        if (d > 0) this.duration = d;
                    }
                }, 500);
            },
            stopTicker() {
                if (this.ticker) {
                    clearInterval(this.ticker);
                    this.ticker = null;
                }
            },
            togglePlay() {
                if (!this.ytPlayer || !this.ytReady) return;
                if (this.isPlaying) {
                    this.ytPlayer.pauseVideo();
                } else {
                    this.ytPlayer.playVideo();
                }
            },
            seekTo(sec) {
                const val = Number(sec) || 0;
                this.currentTime = val;
                if (this.ytPlayer && this.ytReady) {
                    this.ytPlayer.seekTo(val, true);
                }
            },
            toggleMute() {
                if (!this.ytPlayer || !this.ytReady) return;
                if (this.isMuted) {
                    this.ytPlayer.unMute();
                    this.isMuted = false;
                } else {
                    this.ytPlayer.mute();
                    this.isMuted = true;
                }
            },
            toggleFullscreen() {
                const wrap = this.$refs.playerWrapper;
                if (!wrap) return;
                if (!document.fullscreenElement) {
                    wrap.requestFullscreen?.();
                } else {
                    document.exitFullscreen?.();
                }
            },
            selectRecording(idx) {
                this.activeIdx = idx;
                this.isPlaying = false;
                this.hasStarted = false;
                this.currentTime = 0;
                this.duration = 0;
                this.stopTicker();
                if (this.ytPlayer && typeof this.ytPlayer.destroy === 'function') {
                    this.ytPlayer.destroy();
                    this.ytPlayer = null;
                    this.ytReady = false;
                }
                this.$nextTick(() => {
                    if (this.current && this.current.type === 'youtube') {
                        this.loadYoutubeApi();
                    }
                });
            },
            formatTime(sec) {
                sec = Math.max(0, Math.floor(sec || 0));
                const h = Math.floor(sec / 3600);
                const m = Math.floor((sec % 3600) / 60);
                const s = sec % 60;
                if (h > 0) {
                    return h + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                }
                return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            }
        };
    }
</script>

@if($showFloatingChip ?? true)
<!-- Bumped Floating Chip for Free Demo Class Recording (Bottom-Left, mobile & desktop safe) -->
<a id="aba-demo-floating-chip"
   href="#public-class-recordings"
   onclick="event.preventDefault(); document.getElementById('public-class-recordings')?.scrollIntoView({ behavior: 'smooth', block: 'start' });"
   class="fixed bottom-20 left-3.5 sm:bottom-6 sm:left-6 z-40 inline-flex items-center gap-2 sm:gap-2.5 px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-full bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-400 hover:from-amber-300 hover:to-yellow-300 text-slate-950 font-black text-xs sm:text-sm shadow-2xl shadow-amber-500/40 ring-2 ring-white/90 hover:scale-105 active:scale-95 transition-all duration-200 animate-bounce group"
   style="animation-duration: 2.2s;"
   title="ফ্রি ডেমো ক্লাস রেকর্ডিং দেখুন">
    <span class="relative flex h-2.5 w-2.5 shrink-0">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-600 opacity-80"></span>
        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600"></span>
    </span>
    <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-slate-950 text-amber-300 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform shadow-sm">
        <i class="fa-solid fa-play text-[10px] sm:text-xs ml-0.5"></i>
    </span>
    <span class="leading-none tracking-tight">ফ্রি ডেমো ক্লাস দেখুন</span>
    <span class="hidden sm:inline-flex items-center px-1.5 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-extrabold uppercase">
        ফ্রি
    </span>
</a>
@endif
@endif
