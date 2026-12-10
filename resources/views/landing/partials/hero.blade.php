    <!-- Hero Section -->
    <section id="beranda"
        class="relative overflow-hidden bg-gradient-to-b from-navy-950 via-navy-900 to-navy-950 text-white py-20 lg:py-28">
        <!-- Background Glow Elements -->
        <div class="absolute inset-0 opacity-15 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-40 -left-40 w-96 h-96 bg-gold-500 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 -right-40 w-96 h-96 bg-blue-500 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Content -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/10 text-gold-400 text-sm font-medium backdrop-blur">
                        <i data-lucide="award" class="w-4 h-4" aria-hidden="true"></i>
                        Layanan Resmi HKI Universitas
                    </div>
                    <h1 class="font-heading font-bold text-3xl sm:text-5xl lg:text-6xl tracking-tight leading-tight">
                        Lindungi Inovasi, <br>Karya, &amp; Riset <span
                            class="text-gold-500 underline decoration-gold-500/50 decoration-wavy">Intelektual</span>
                    </h1>
                    <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 font-light leading-relaxed">
                        Pendampingan resmi pendaftaran Hak Cipta, Paten, Merek, dan Desain Industri bagi sivitas
                        akademika dan umum.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                        @auth
                            @if (in_array(auth()->user()->role, ['dosen', 'admin_lppm']))
                                <a href="{{ route('dosen.ipr.create') }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 font-bold text-base shadow-xl shadow-gold-500/20 transition-all transform hover:-translate-y-0.5">
                                    <i data-lucide="arrow-right-circle" class="w-5 h-5" aria-hidden="true"></i>
                                    Mulai Pengajuan KI
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 font-bold text-base shadow-xl shadow-gold-500/20 transition-all transform hover:-translate-y-0.5">
                                    <i data-lucide="layout-dashboard" class="w-5 h-5" aria-hidden="true"></i>
                                    Buka Dashboard
                                </a>
                            @endif
                        @else
                            <button type="button" onclick="openModal('pengajuan')"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 font-bold text-base shadow-xl shadow-gold-500/20 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                                <i data-lucide="arrow-right-circle" class="w-5 h-5" aria-hidden="true"></i>
                                Mulai Pengajuan KI
                            </button>
                        @endauth
                        <a href="#alur"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 text-white font-medium text-base border border-white/20 backdrop-blur transition-all">
                            <i data-lucide="book-open" class="w-5 h-5 text-gold-400" aria-hidden="true"></i>
                            Lihat Alur &amp; SOP
                        </a>
                    </div>

                    <!-- Quick Search / Status Tracker -->
                    <div id="lacak" class="pt-6 max-w-xl mx-auto lg:mx-0 scroll-mt-24">
                        <label for="search-code" class="sr-only">Nomor Permohonan atau Kode Usulan KI</label>
                        <div
                            class="bg-white/10 p-3 rounded-2xl border border-white/10 backdrop-blur flex items-center gap-2">
                            <div class="flex-1 flex items-center gap-2 px-3 bg-white/5 rounded-xl">
                                <i data-lucide="search" class="w-5 h-5 text-slate-400" aria-hidden="true"></i>
                                <input type="text" id="search-code" onkeydown="if(event.key==='Enter') checkStatus()"
                                    placeholder="Cek No. Permohonan (Cth: EC00202512345)..."
                                    class="w-full bg-transparent py-2.5 text-sm text-white placeholder-slate-400 focus:outline-none">
                            </div>
                            <button type="button" id="btn-search-status" onclick="checkStatus()"
                                class="px-5 py-2.5 bg-navy-800 hover:bg-blue-700 text-white font-medium text-sm rounded-xl transition-colors shrink-0 flex items-center gap-2 cursor-pointer">
                                <span>Cek Status</span>
                            </button>
                        </div>
                        <div id="search-result"
                            class="text-sm text-white mt-3 hidden bg-slate-900/95 p-4 rounded-2xl border border-slate-700/80 backdrop-blur-md shadow-2xl transition-all">
                        </div>
                    </div>
                </div>

                <!-- Right Illustration / Card -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <div class="absolute inset-0 bg-gradient-to-tr from-gold-500 to-blue-600 rounded-3xl blur-2xl opacity-20 transform rotate-3"
                            aria-hidden="true">
                        </div>

                        <div
                            class="relative bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl backdrop-blur-md space-y-6">
                            <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-gold-500/20 flex items-center justify-center text-gold-500">
                                        <i data-lucide="award" class="w-5 h-5" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <h2 class="font-bold text-white text-base">Layanan Prioritas</h2>
                                        <p class="text-sm text-slate-400">Sertifikasi Resmi Ditjen KI</p>
                                    </div>
                                </div>
                                <span
                                    class="px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-sm font-semibold border border-emerald-500/20">Aktif
                                    {{ date('Y') }}</span>
                            </div>

                            <div class="space-y-4">
                                <div
                                    class="flex items-start gap-4 p-3.5 rounded-2xl bg-slate-800/50 border border-slate-700/50">
                                    <div class="p-2.5 rounded-xl bg-blue-500/10 text-blue-400 shrink-0">
                                        <i data-lucide="book" class="w-5 h-5" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-white">Hak Cipta (Copyright)</h3>
                                        <p class="text-sm text-slate-400 mt-0.5">Buku, riset, software, &amp; karya seni.</p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-start gap-4 p-3.5 rounded-2xl bg-slate-800/50 border border-slate-700/50">
                                    <div class="p-2.5 rounded-xl bg-amber-500/10 text-amber-400 shrink-0">
                                        <i data-lucide="cpu" class="w-5 h-5" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-white">Paten &amp; Paten Sederhana</h3>
                                        <p class="text-sm text-slate-400 mt-0.5">Inovasi teknologi, alat, &amp; proses.</p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-start gap-4 p-3.5 rounded-2xl bg-slate-800/50 border border-slate-700/50">
                                    <div class="p-2.5 rounded-xl bg-emerald-500/10 text-emerald-400 shrink-0">
                                        <i data-lucide="tag" class="w-5 h-5" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-white">Merek Dagang &amp; Jasa</h3>
                                        <p class="text-sm text-slate-400 mt-0.5">Logo produk, brand usaha mahasiswa
                                            &amp;
                                            startup kampus.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-2">
                                <a href="#layanan"
                                    class="block w-full py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-center text-sm font-medium text-white transition-colors">
                                    Lihat Semua Kategori Layanan &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
