    <!-- Statistik Singkat (Stat Bar) -->
    <section class="relative z-20 -mt-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" aria-label="Statistik Layanan KI">
        <div
            class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-200/80 p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-3 gap-6 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
            <div class="text-center px-4 py-2">
                <div class="inline-flex p-3 rounded-2xl bg-blue-50 text-blue-600 mb-3">
                    <i data-lucide="book-open-check" class="w-6 h-6" aria-hidden="true"></i>
                </div>
                <div class="text-2xl sm:text-3xl font-bold font-heading text-navy-900">
                    {{ $stats['copyright_count'] ?? 0 }}
                </div>
                <div class="text-sm text-slate-500 font-medium mt-1">Hak Cipta Terdaftar</div>
            </div>
            <div class="text-center px-4 py-2 pt-4 sm:pt-2">
                <div class="inline-flex p-3 rounded-2xl bg-amber-50 text-amber-600 mb-3">
                    <i data-lucide="lightbulb" class="w-6 h-6" aria-hidden="true"></i>
                </div>
                <div class="text-2xl sm:text-3xl font-bold font-heading text-navy-900">
                    {{ $stats['patent_count'] ?? 0 }}
                </div>
                <div class="text-sm text-slate-500 font-medium mt-1">Paten &amp; Sederhana</div>
            </div>
            <div class="text-center px-4 py-2 pt-4 sm:pt-2">
                <div class="inline-flex p-3 rounded-2xl bg-emerald-50 text-emerald-600 mb-3">
                    <i data-lucide="award" class="w-6 h-6" aria-hidden="true"></i>
                </div>
                <div class="text-2xl sm:text-3xl font-bold font-heading text-navy-900">
                    {{ $stats['brand_count'] ?? 0 }}
                </div>
                <div class="text-sm text-slate-500 font-medium mt-1">Merek &amp; Desain Industri</div>
            </div>
        </div>
    </section>

    <!-- Tentang Kami Section -->
    <section id="tentang" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <div
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-navy-900/5 text-navy-900 text-sm font-semibold">
                    <i data-lucide="info" class="w-4 h-4 text-gold-600" aria-hidden="true"></i>
                    Tentang {{ app_setting('app_name', 'Sentra KI') }}
                </div>
                <h2 class="font-heading font-bold text-3xl sm:text-4xl text-navy-900 tracking-tight">
                    Mendorong Budaya Inovasi &amp; Pelindungan Hukum Kampus
                </h2>
                <p class="text-slate-600 leading-relaxed">
                    Unit layanan resmi di bawah LPPM {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}
                    untuk edukasi, pendampingan, dan fasilitasi pendaftaran Kekayaan Intelektual secara transparan.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="flex items-start gap-3 p-4 rounded-2xl bg-white border border-slate-200 shadow-sm">
                        <div class="p-2 rounded-xl bg-navy-900 text-white shrink-0 mt-0.5">
                            <i data-lucide="check" class="w-4 h-4 text-gold-500" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm text-navy-900">Konsultasi Ahli</h3>
                            <p class="text-sm text-slate-500 mt-0.5">Didampingi oleh konsultan KI berpengalaman.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-4 rounded-2xl bg-white border border-slate-200 shadow-sm">
                        <div class="p-2 rounded-xl bg-navy-900 text-white shrink-0 mt-0.5">
                            <i data-lucide="check" class="w-4 h-4 text-gold-500" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm text-navy-900">Proses Transparan</h3>
                            <p class="text-sm text-slate-500 mt-0.5">Tracking usulan secara online dan realtime.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="relative">
                    <div class="absolute inset-0 bg-gold-500/10 rounded-3xl transform rotate-3" aria-hidden="true">
                    </div>
                    <div class="relative bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xl space-y-6">
                        <blockquote class="text-slate-600 text-sm italic border-l-4 border-gold-500 pl-4 py-1">
                            "Perlindungan kekayaan intelektual bukan sekadar legalitas hukum, tetapi bentuk penghargaan
                            tertinggi terhadap kreativitas dan karya anak bangsa."
                        </blockquote>
                        @if (filled(app_setting('head_sentra_name')))
                            <div
                                class="flex items-center justify-between pt-4 border-t border-slate-100 text-sm text-slate-500 font-medium">
                                <span>{{ app_setting('head_sentra_title', 'Ketua Sentra KI Universitas') }}</span>
                                <span
                                    class="text-navy-900 font-bold">{{ app_setting('head_sentra_name') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan Utama Section (Grid Cards) -->
    <section id="layanan" class="py-20 bg-slate-100/70 border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto space-y-3 mb-16">
                <span class="px-3.5 py-1.5 rounded-full bg-navy-900/5 text-navy-900 text-sm font-semibold">
                    Kategori Layanan
                </span>
                <h2 class="font-heading font-bold text-3xl sm:text-4xl text-navy-900 tracking-tight">
                    Pilih Layanan KI yang Anda Butuhkan
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Card 1: Hak Cipta -->
                <div
                    class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm hover:shadow-xl hover:border-gold-500/50 transition-all duration-300 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div
                            class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-navy-900 group-hover:text-gold-500 transition-colors">
                            <i data-lucide="book-open" class="w-7 h-7" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-navy-900">Hak Cipta</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Buku, karya ilmiah, modul, program komputer, dan karya seni.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-slate-100">
                        <button type="button" onclick="openModal('hak-cipta')"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-50 hover:bg-navy-900 hover:text-white text-navy-900 font-semibold text-sm transition-colors cursor-pointer">
                            <span>Panduan &amp; Syarat</span>
                            <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <!-- Card 2: Paten -->
                <div
                    class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm hover:shadow-xl hover:border-gold-500/50 transition-all duration-300 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div
                            class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-navy-900 group-hover:text-gold-500 transition-colors">
                            <i data-lucide="cpu" class="w-7 h-7" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-navy-900">Paten &amp; Sederhana</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Invensi teknologi, mesin, alat tepat guna, dan proses industri.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-slate-100">
                        <button type="button" onclick="openModal('paten')"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-50 hover:bg-navy-900 hover:text-white text-navy-900 font-semibold text-sm transition-colors cursor-pointer">
                            <span>Panduan &amp; Syarat</span>
                            <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <!-- Card 3: Merek -->
                <div
                    class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm hover:shadow-xl hover:border-gold-500/50 transition-all duration-300 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div
                            class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-navy-900 group-hover:text-gold-500 transition-colors">
                            <i data-lucide="tag" class="w-7 h-7" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-navy-900">Merek Dagang</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Logo, nama produk, dan brand usaha atau startup kampus.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-slate-100">
                        <button type="button" onclick="openModal('merek')"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-50 hover:bg-navy-900 hover:text-white text-navy-900 font-semibold text-sm transition-colors cursor-pointer">
                            <span>Panduan &amp; Syarat</span>
                            <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <!-- Card 4: Desain Industri -->
                <div
                    class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm hover:shadow-xl hover:border-gold-500/50 transition-all duration-300 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div
                            class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center group-hover:bg-navy-900 group-hover:text-gold-500 transition-colors">
                            <i data-lucide="layout" class="w-7 h-7" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-navy-900">Desain Industri</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Kreasi bentuk, konfigurasi, garis, dan warna produk fisik.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-slate-100">
                        <button type="button" onclick="openModal('desain')"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-50 hover:bg-navy-900 hover:text-white text-navy-900 font-semibold text-sm transition-colors cursor-pointer">
                            <span>Panduan &amp; Syarat</span>
                            <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Layanan / Prosedur (Step-by-Step Workflow Dinamis) -->
    <section id="alur" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto space-y-3 mb-16">
            <span class="px-3.5 py-1.5 rounded-full bg-navy-900/5 text-navy-900 text-sm font-semibold">
                SOP Pengajuan
            </span>
            <h2 class="font-heading font-bold text-3xl sm:text-4xl text-navy-900 tracking-tight">
                Alur Mudah Pengajuan KI
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
            @forelse($alurs as $index => $step)
                <div
                    class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm relative space-y-4 hover:border-gold-500/50 transition flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div
                            class="w-12 h-12 rounded-2xl {{ $index === 0 ? 'bg-gold-500 text-navy-950 shadow-gold-500/30' : ($index === 3 ? 'bg-emerald-600 text-white shadow-emerald-600/30' : 'bg-navy-900 text-white') }} font-bold font-heading text-lg flex items-center justify-center shadow-md">
                            {{ sprintf('%02d', $step->order ?: $index + 1) }}
                        </div>
                        <h3 class="font-heading font-bold text-lg text-navy-900">{{ $step->title }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            {{ $step->description }}
                        </p>
                    </div>
                    @if ($step->content)
                        <div class="pt-2">
                            <a href="{{ route('informasi.show', $step->slug) }}"
                                class="text-sm font-semibold text-blue-600 hover:underline inline-flex items-center gap-1">
                                <span>Rincian Syarat</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div
                    class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm relative space-y-4 hover:border-gold-500/50 transition">
                    <div
                        class="w-12 h-12 rounded-2xl bg-gold-500 text-navy-950 font-bold font-heading text-lg flex items-center justify-center shadow-md shadow-gold-500/30">
                        01
                    </div>
                    <h3 class="font-heading font-bold text-lg text-navy-900">Konsultasi &amp; Dokumen</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Siapkan draf karya, KTP, dan surat pernyataan keaslian.
                    </p>
                </div>

                <div
                    class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm relative space-y-4 hover:border-gold-500/50 transition">
                    <div
                        class="w-12 h-12 rounded-2xl bg-navy-900 text-white font-bold font-heading text-lg flex items-center justify-center shadow-md">
                        02
                    </div>
                    <h3 class="font-heading font-bold text-lg text-navy-900">Unggah ke Sistem</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Isi formulir pengajuan online dan unggah berkas scan asli.
                    </p>
                </div>

                <div
                    class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm relative space-y-4 hover:border-gold-500/50 transition">
                    <div
                        class="w-12 h-12 rounded-2xl bg-navy-900 text-white font-bold font-heading text-lg flex items-center justify-center shadow-md">
                        03
                    </div>
                    <h3 class="font-heading font-bold text-lg text-navy-900">Verifikasi &amp; Review</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Tim ahli Sentra KI memeriksa kelayakan berkas sebelum diajukan ke DJKI.
                    </p>
                </div>

                <div
                    class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm relative space-y-4 hover:border-gold-500/50 transition">
                    <div
                        class="w-12 h-12 rounded-2xl bg-emerald-600 text-white font-bold font-heading text-lg flex items-center justify-center shadow-md shadow-emerald-600/30">
                        04
                    </div>
                    <h3 class="font-heading font-bold text-lg text-navy-900">Terbit Sertifikat</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Sertifikat resmi DJKI terbit dan siap diunduh di portal.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    @if ($announcements->isNotEmpty())
        <!-- Pengumuman Terbaru Section -->
        <section id="pengumuman" class="py-16 bg-white border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="px-3.5 py-1.5 rounded-full bg-amber-50 text-amber-700 text-sm font-semibold">
                            Info Terkini
                        </span>
                        <h2 class="font-heading font-bold text-2xl sm:text-3xl mt-3 text-navy-900 tracking-tight">
                            Pengumuman Sentra KI
                        </h2>
                    </div>
                    <a href="{{ route('informasi.index', ['kategori' => 'pengumuman']) }}"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-800 hover:underline">
                        <span>Lihat Semua Pengumuman</span>
                        <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($announcements->take(3) as $item)
                        <article
                            class="bg-slate-50 rounded-2xl border border-slate-200 p-6 flex flex-col justify-between hover:border-navy-800/40 transition">
                            <div class="space-y-2.5">
                                <div class="text-xs font-medium text-slate-500">
                                    {{ $item->created_at?->translatedFormat('d M Y') }}
                                </div>
                                <h3 class="font-heading font-bold text-lg text-navy-900 line-clamp-2">
                                    {{ $item->title }}
                                </h3>
                                @if ($item->description)
                                    <p class="text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                        {{ $item->description }}
                                    </p>
                                @endif
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-200/80">
                                <a href="{{ route('informasi.show', $item->slug) }}"
                                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-700 hover:underline">
                                    <span>Baca Selengkapnya</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Direktori Publikasi & Karya KI Terbaru (Maks. 3 Data Default) -->
    @php
        $pubIndexLabels = [
            'scopus' => 'Scopus',
            'wos' => 'WoS',
            'sinta' => 'SINTA',
            'garuda' => 'Garuda',
        ];
        $iprLabels = [
            'hak_cipta' => 'Hak Cipta',
            'copyright' => 'Hak Cipta',
            'paten' => 'Paten',
            'patent' => 'Paten',
            'paten_sederhana' => 'Paten Sederhana',
            'simple_patent' => 'Paten Sederhana',
            'merek' => 'Merek',
            'trademark' => 'Merek',
            'desain_industri' => 'Desain Industri',
            'industrial_design' => 'Desain Industri',
        ];
    @endphp
    <section id="karya" class="py-20 bg-slate-50 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="px-3.5 py-1.5 rounded-full bg-navy-900/5 text-navy-900 text-sm font-semibold">
                    Direktori Karya
                </span>
                <h2 class="font-heading font-bold text-3xl sm:text-4xl text-navy-900 tracking-tight">
                    Publikasi, KI &amp; Pengabdian Terbaru
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Publikasi Ilmiah Terbaru (3 Data) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                            <h3 class="font-heading font-bold text-lg text-navy-900 flex items-center gap-2">
                                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 inline-flex items-center justify-center shrink-0">
                                    <i data-lucide="book-open-text" class="w-4 h-4" aria-hidden="true"></i>
                                </span>
                                <span>Publikasi Ilmiah</span>
                            </h3>
                            <a href="{{ route('public.publications.index') }}"
                                class="text-xs sm:text-sm font-semibold text-blue-700 hover:underline shrink-0">
                                Lihat Semua &rarr;
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse ($recentPublications ?? collect() as $pub)
                                @php
                                    $pubAuthors = $pub->authors->pluck('author_name')->filter()->implode(', ');
                                    $pubIdx = $pubIndexLabels[$pub->indexation] ?? null;
                                @endphp
                                <article class="py-3.5 first:pt-0 last:pb-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        @if ($pub->publication_year)
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold">{{ $pub->publication_year }}</span>
                                        @endif
                                        @if ($pubIdx)
                                            <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 font-semibold">{{ $pubIdx }}</span>
                                        @endif
                                    </div>
                                    <h4 class="font-semibold text-sm text-navy-900 line-clamp-2 leading-snug">
                                        {{ $pub->title }}
                                    </h4>
                                    <p class="text-xs text-slate-500 truncate">
                                        {{ $pubAuthors ?: ($pub->user->name ?? '-') }}
                                        @if ($pub->journal_name)
                                            &bull; {{ $pub->journal_name }}
                                        @endif
                                    </p>
                                </article>
                            @empty
                                <p class="py-6 text-sm text-slate-500 text-center">Belum ada publikasi terverifikasi.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('public.publications.index') }}"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-100 hover:bg-navy-900 hover:text-white text-navy-900 text-sm font-semibold transition">
                            <span>Jelajahi Semua Publikasi</span>
                            <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <!-- Kekayaan Intelektual Terbaru (3 Data) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                            <h3 class="font-heading font-bold text-lg text-navy-900 flex items-center gap-2">
                                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 inline-flex items-center justify-center shrink-0">
                                    <i data-lucide="shield-check" class="w-4 h-4" aria-hidden="true"></i>
                                </span>
                                <span>Kekayaan Intelektual</span>
                            </h3>
                            <a href="{{ route('public.ipr.index') }}"
                                class="text-xs sm:text-sm font-semibold text-emerald-700 hover:underline shrink-0">
                                Lihat Semua &rarr;
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse ($recentIprs ?? collect() as $ipr)
                                @php
                                    $iprInventors = $ipr->inventors->pluck('inventor_name')->filter()->implode(', ');
                                    $iprType = $iprLabels[$ipr->ipr_type] ?? ucfirst(str_replace('_', ' ', (string) $ipr->ipr_type));
                                    $iprYear = $ipr->grant_date?->year ?? $ipr->application_date?->year;
                                @endphp
                                <article class="py-3.5 first:pt-0 last:pb-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">{{ $iprType }}</span>
                                        @if ($iprYear)
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold">{{ $iprYear }}</span>
                                        @endif
                                    </div>
                                    <h4 class="font-semibold text-sm text-navy-900 line-clamp-2 leading-snug">
                                        {{ $ipr->title }}
                                    </h4>
                                    <p class="text-xs text-slate-500 truncate">
                                        {{ $iprInventors ?: ($ipr->user->name ?? '-') }}
                                        @if ($ipr->registration_number)
                                            &bull; {{ $ipr->registration_number }}
                                        @endif
                                    </p>
                                </article>
                            @empty
                                <p class="py-6 text-sm text-slate-500 text-center">Belum ada karya KI terverifikasi.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('public.ipr.index') }}"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-100 hover:bg-navy-900 hover:text-white text-navy-900 text-sm font-semibold transition">
                            <span>Jelajahi Semua Karya KI</span>
                            <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <!-- Pengabdian Masyarakat Terbaru (3 Data) -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                            <h3 class="font-heading font-bold text-lg text-navy-900 flex items-center gap-2">
                                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 inline-flex items-center justify-center shrink-0">
                                    <i data-lucide="hand-heart" class="w-4 h-4" aria-hidden="true"></i>
                                </span>
                                <span>Pengabdian</span>
                            </h3>
                            <a href="{{ route('public.community-services.index') }}"
                                class="text-xs sm:text-sm font-semibold text-amber-700 hover:underline shrink-0">
                                Lihat Semua &rarr;
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse ($recentCommunityServices ?? collect() as $pkm)
                                @php
                                    $pkmMembers = $pkm->members->pluck('member_name')->filter()->implode(', ');
                                @endphp
                                <article class="py-3.5 first:pt-0 last:pb-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 font-semibold">{{ $pkm->scheme_label }}</span>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold">{{ $pkm->year }}</span>
                                    </div>
                                    <h4 class="font-semibold text-sm text-navy-900 line-clamp-2 leading-snug">
                                        {{ $pkm->title }}
                                    </h4>
                                    <p class="text-xs text-slate-500 truncate">
                                        {{ $pkmMembers ?: ($pkm->user->name ?? '-') }}
                                        @if ($pkm->partner_name)
                                            &bull; {{ $pkm->partner_name }}
                                        @endif
                                    </p>
                                </article>
                            @empty
                                <p class="py-6 text-sm text-slate-500 text-center">Belum ada pengabdian terverifikasi.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('public.community-services.index') }}"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-100 hover:bg-navy-900 hover:text-white text-navy-900 text-sm font-semibold transition">
                            <span>Jelajahi Semua Pengabdian</span>
                            <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dokumen & Template Unduhan Section (Tablet-Safe Grid) -->
    <section id="dokumen" class="py-20 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div>
                    <span class="px-3.5 py-1.5 rounded-full bg-white/10 text-gold-400 text-sm font-semibold">
                        Pusat Unduhan
                    </span>
                    <h2 class="font-heading font-bold text-3xl sm:text-4xl mt-3 text-white tracking-tight">
                        Template &amp; Dokumen Penting
                    </h2>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('informasi.index', ['kategori' => 'template_dokumen']) }}"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm border border-slate-700 transition-all">
                        <i data-lucide="folder" class="w-4 h-4 text-gold-400" aria-hidden="true"></i>
                        <span>Semua Dokumen</span>
                    </a>
                    @auth
                        @if (auth()->user()->hasAnyRole(['dosen', 'admin_lppm']))
                            <a href="{{ route('dosen.ipr.create') }}"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 font-bold text-sm transition-all">
                                <i data-lucide="plus-circle" class="w-4 h-4" aria-hidden="true"></i>
                                Ajukan Permohonan Baru
                            </a>
                        @endif
                    @else
                        <button type="button" onclick="openModal('pengajuan')"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 font-bold text-sm transition-all cursor-pointer">
                            <i data-lucide="plus-circle" class="w-4 h-4" aria-hidden="true"></i>
                            Ajukan Permohonan Baru
                        </button>
                    @endauth
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($templates as $doc)
                    <div
                        class="bg-slate-800/80 border border-slate-700 p-6 rounded-3xl flex items-center justify-between gap-3 hover:border-slate-500 transition">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="p-3.5 rounded-2xl bg-blue-500/10 text-gold-400 shrink-0">
                                <i data-lucide="file-text" class="w-6 h-6" aria-hidden="true"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-base text-white truncate">{{ $doc->title }}</h3>
                                <p class="text-sm text-slate-400 mt-0.5">Format {{ $doc->file_type ?? 'DOCX' }} •
                                    {{ $doc->file_size ?? 'Resmi LPPM' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('informasi.unduh', $doc->slug) }}"
                            onclick="downloadFile('{{ addslashes($doc->title) }}')"
                            aria-label="Unduh {{ $doc->title }}"
                            class="p-3 rounded-xl bg-slate-700 hover:bg-gold-500 hover:text-navy-950 text-white transition-colors flex items-center justify-center shrink-0"
                            title="Unduh Berkas {{ $doc->file_type ?? 'Dokumen' }}">
                            <i data-lucide="download" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
                    </div>
                @empty
                    <div
                        class="bg-slate-800/80 border border-slate-700 p-6 rounded-3xl flex items-center justify-between gap-3 hover:border-slate-500 transition">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="p-3.5 rounded-2xl bg-blue-500/10 text-blue-400 shrink-0">
                                <i data-lucide="file-text" class="w-6 h-6" aria-hidden="true"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-base text-white truncate">Surat Pernyataan Hak Cipta</h3>
                                <p class="text-sm text-slate-400 mt-0.5">Format DOCX • Resmi LPPM</p>
                            </div>
                        </div>
                        <a href="{{ route('dokumen.unduh', 'surat-pernyataan-hak-cipta') }}"
                            onclick="downloadFile('Surat Pernyataan Hak Cipta')"
                            aria-label="Unduh Surat Pernyataan Hak Cipta"
                            class="p-3 rounded-xl bg-slate-700 hover:bg-gold-500 hover:text-navy-950 text-white transition-colors flex items-center justify-center shrink-0"
                            title="Unduh Berkas DOCX">
                            <i data-lucide="download" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div
                        class="bg-slate-800/80 border border-slate-700 p-6 rounded-3xl flex items-center justify-between gap-3 hover:border-slate-500 transition">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="p-3.5 rounded-2xl bg-amber-500/10 text-amber-400 shrink-0">
                                <i data-lucide="file-text" class="w-6 h-6" aria-hidden="true"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-base text-white truncate">Panduan Pengajuan Paten</h3>
                                <p class="text-sm text-slate-400 mt-0.5">Format PDF • Resmi LPPM</p>
                            </div>
                        </div>
                        <a href="{{ route('dokumen.unduh', 'panduan-pengajuan-paten') }}"
                            onclick="downloadFile('Panduan Pengajuan Paten')"
                            aria-label="Unduh Panduan Pengajuan Paten"
                            class="p-3 rounded-xl bg-slate-700 hover:bg-gold-500 hover:text-navy-950 text-white transition-colors flex items-center justify-center shrink-0"
                            title="Unduh Berkas PDF">
                            <i data-lucide="download" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div
                        class="bg-slate-800/80 border border-slate-700 p-6 rounded-3xl flex items-center justify-between gap-3 hover:border-slate-500 transition">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="p-3.5 rounded-2xl bg-emerald-500/10 text-emerald-400 shrink-0">
                                <i data-lucide="file-text" class="w-6 h-6" aria-hidden="true"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-base text-white truncate">Formulir Pendaftaran Merek</h3>
                                <p class="text-sm text-slate-400 mt-0.5">Format DOCX • Resmi LPPM</p>
                            </div>
                        </div>
                        <a href="{{ route('dokumen.unduh', 'formulir-pendaftaran-merek') }}"
                            onclick="downloadFile('Formulir Pendaftaran Merek')"
                            aria-label="Unduh Formulir Pendaftaran Merek"
                            class="p-3 rounded-xl bg-slate-700 hover:bg-gold-500 hover:text-navy-950 text-white transition-colors flex items-center justify-center shrink-0"
                            title="Unduh Berkas DOCX">
                            <i data-lucide="download" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FAQ Section (Dinamis dari Database) -->
    <section id="faq" class="py-20 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-3 mb-16">
            <span class="px-3.5 py-1.5 rounded-full bg-navy-900/5 text-navy-900 text-sm font-semibold">
                Pertanyaan Umum
            </span>
            <h2 class="font-heading font-bold text-3xl sm:text-4xl text-navy-900 tracking-tight">
                Frequently Asked Questions
            </h2>
        </div>

        <div class="space-y-4">
            @forelse($faqs as $faq)
                <details class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm cursor-pointer">
                    <summary
                        class="flex justify-between items-center font-heading font-semibold text-navy-900 text-base list-none">
                        <span>{{ $faq->title }}</span>
                        <span class="transition group-open:rotate-180" aria-hidden="true">
                            <i data-lucide="chevron-down" class="w-5 h-5 text-slate-500"></i>
                        </span>
                    </summary>
                    <div class="text-slate-600 text-sm mt-3 pt-3 border-t border-slate-100 leading-relaxed space-y-2">
                        <p>{{ $faq->description ?: $faq->content }}</p>
                        @if ($faq->content && $faq->description && $faq->content !== $faq->description)
                            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 text-slate-700 text-sm">
                                {!! nl2br(e($faq->content)) !!}
                            </div>
                        @endif
                    </div>
                </details>
            @empty
                <details class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm cursor-pointer">
                    <summary
                        class="flex justify-between items-center font-heading font-semibold text-navy-900 text-base list-none">
                        <span>Berapa lama proses penerbitan sertifikat Hak Cipta?</span>
                        <span class="transition group-open:rotate-180" aria-hidden="true">
                            <i data-lucide="chevron-down" class="w-5 h-5 text-slate-500"></i>
                        </span>
                    </summary>
                    <p class="text-slate-600 text-sm mt-3 pt-3 border-t border-slate-100 leading-relaxed">
                        Sekitar 7–14 hari kerja setelah berkas dinyatakan lengkap dan valid.
                    </p>
                </details>

                <details class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm cursor-pointer">
                    <summary
                        class="flex justify-between items-center font-heading font-semibold text-navy-900 text-base list-none">
                        <span>Apakah mahasiswa bisa mendaftarkan Hak Cipta tugas akhir/skripsi?</span>
                        <span class="transition group-open:rotate-180" aria-hidden="true">
                            <i data-lucide="chevron-down" class="w-5 h-5 text-slate-500"></i>
                        </span>
                    </summary>
                    <p class="text-slate-600 text-sm mt-3 pt-3 border-t border-slate-100 leading-relaxed">
                        Bisa. Mahasiswa didorong mendaftarkan skripsi, tugas akhir, atau perangkat lunak dengan
                        pendampingan Sentra KI.
                    </p>
                </details>

                <details class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm cursor-pointer">
                    <summary
                        class="flex justify-between items-center font-heading font-semibold text-navy-900 text-base list-none">
                        <span>Berapakah biaya pendaftaran melalui Sentra KI Universitas?</span>
                        <span class="transition group-open:rotate-180" aria-hidden="true">
                            <i data-lucide="chevron-down" class="w-5 h-5 text-slate-500"></i>
                        </span>
                    </summary>
                    <p class="text-slate-600 text-sm mt-3 pt-3 border-t border-slate-100 leading-relaxed">
                        Mengikuti tarif PNBP resmi DJKI, dengan tarif khusus dan fasilitasi subsidi LPPM bagi sivitas
                        akademika.
                    </p>
                </details>
            @endforelse
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('informasi.index', ['kategori' => 'faq']) }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-navy-900 hover:text-blue-700 transition">
                <span>Lihat Semua FAQ &rarr;</span>
            </a>
        </div>
    </section>
