    <!-- Hero Section -->
    <section id="beranda"
        class="relative overflow-hidden bg-gradient-to-b from-navy-950 via-navy-900 to-navy-950 text-white pt-10 pb-16 sm:pt-12 sm:pb-20 lg:pt-14 lg:pb-22">
        <!-- Background Glow Elements -->
        <div class="absolute inset-0 opacity-15 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-40 left-1/4 w-96 h-96 bg-gold-500 rounded-full blur-3xl"></div>
            <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-blue-500 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl mx-auto text-center space-y-4 sm:space-y-5">
                <div
                    class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/10 text-gold-400 text-xs sm:text-sm font-medium backdrop-blur">
                    <i data-lucide="award" class="w-4 h-4" aria-hidden="true"></i>
                    Layanan Resmi KI Universitas
                </div>

                <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl tracking-tight leading-tight">
                    Lindungi Inovasi, Karya, &amp;
                    <span class="block sm:inline">Riset <span
                            class="text-gold-500 underline decoration-gold-500/50 decoration-wavy">Intelektual</span></span>
                </h1>

                <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto font-light leading-relaxed">
                    Pendampingan resmi pendaftaran Hak Cipta, Paten, Merek, dan Desain Industri bagi sivitas
                    akademika dan umum.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-1">
                    @auth
                        @if (auth()->user()->hasAnyRole(['dosen', 'admin_lppm']))
                            <a href="{{ route('dosen.ipr.create') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 font-bold text-sm sm:text-base shadow-xl shadow-gold-500/20 transition-all transform hover:-translate-y-0.5">
                                <i data-lucide="arrow-right-circle" class="w-5 h-5" aria-hidden="true"></i>
                                Mulai Pengajuan KI
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 font-bold text-sm sm:text-base shadow-xl shadow-gold-500/20 transition-all transform hover:-translate-y-0.5">
                                <i data-lucide="layout-dashboard" class="w-5 h-5" aria-hidden="true"></i>
                                Buka Dashboard
                            </a>
                        @endif
                    @else
                        <button type="button" onclick="openModal('pengajuan')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 font-bold text-sm sm:text-base shadow-xl shadow-gold-500/20 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                            <i data-lucide="arrow-right-circle" class="w-5 h-5" aria-hidden="true"></i>
                            Mulai Pengajuan KI
                        </button>
                    @endauth
                    <a href="#alur"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-medium text-sm sm:text-base border border-white/20 backdrop-blur transition-all">
                        <i data-lucide="book-open" class="w-5 h-5 text-gold-400" aria-hidden="true"></i>
                        Lihat Alur &amp; SOP
                    </a>
                </div>

                <!-- Quick Search / Status Tracker -->
                <div id="lacak" class="pt-2 max-w-xl mx-auto scroll-mt-24">
                    <label for="search-code" class="sr-only">Nomor Permohonan atau Kode Usulan KI</label>
                    <div
                        class="bg-white/10 p-2 rounded-2xl border border-white/10 backdrop-blur flex items-center gap-2">
                        <div class="flex-1 flex items-center gap-2 px-3 bg-white/5 rounded-xl">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 shrink-0" aria-hidden="true"></i>
                            <input type="text" id="search-code" onkeydown="if(event.key==='Enter') checkStatus()"
                                placeholder="No. permohonan / pencatatan"
                                class="w-full bg-transparent py-2 text-sm text-white placeholder-slate-400 focus:outline-none">
                        </div>
                        <button type="button" id="btn-search-status" onclick="checkStatus()"
                            class="px-5 py-2 bg-navy-800 hover:bg-blue-700 text-white font-medium text-sm rounded-xl transition-colors shrink-0 flex items-center gap-2 cursor-pointer">
                            <span>Cek Status</span>
                        </button>
                    </div>
                    <div id="search-result"
                        class="text-left text-sm text-white mt-3 hidden bg-slate-900/95 p-4 rounded-2xl border border-slate-700/80 backdrop-blur-md shadow-2xl transition-all">
                    </div>
                </div>
            </div>
        </div>
    </section>
