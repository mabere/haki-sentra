    <!-- Footer -->
    <footer id="kontak" class="bg-navy-950 text-slate-400 pt-16 pb-12 border-t border-slate-800">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ app_setting_logo('logo') }}"
                        alt="Logo {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}"
                        width="44" height="44" loading="lazy"
                        class="h-11 w-11 object-contain drop-shadow-sm shrink-0">
                    <div>
                        <span
                            class="block font-heading font-bold text-lg text-white leading-tight">{{ app_setting('app_name', 'Sentra KI') }}</span>
                        <span
                            class="block text-sm text-slate-400">{{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-400">
                    {{ app_setting('app_tagline', 'Melindungi karya, mewujudkan inovasi mandiri.') }}
                </p>
                <div class="pt-2">
                    {{-- <a href="https://wa.me/{{ $whatsappNumber }}?text=Halo%20{{ urlencode(app_setting('app_name', 'Sentra KI')) }},%20saya%20ingin%20konsultasi"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-emerald-600/20 text-emerald-400 border border-emerald-500/30 text-sm font-semibold hover:bg-emerald-600 hover:text-white transition">
                        <i data-lucide="phone-call" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        Chat WhatsApp Helpdesk
                    </a> --}}
                </div>
            </div>

            <div class="space-y-3">
                <h3 class="font-heading font-semibold text-white text-sm">Tautan Cepat</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#beranda" class="hover:text-gold-400 transition-colors">Beranda</a></li>
                    <li><a href="{{ route('public.publications.index') }}"
                            class="hover:text-gold-400 transition-colors">Direktori Publikasi</a></li>
                    <li><a href="{{ route('public.ipr.index') }}"
                            class="hover:text-gold-400 transition-colors">Direktori Karya KI</a></li>
                    <li><a href="{{ route('public.community-services.index') }}"
                            class="hover:text-gold-400 transition-colors">Direktori Pengabdian</a></li>
                    <li><a href="#tentang" class="hover:text-gold-400 transition-colors">Tentang Kami</a></li>
                    <li><a href="#alur" class="hover:text-gold-400 transition-colors">Panduan &amp; SOP</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-gold-400 transition-colors">Login Portal
                            Dosen</a></li>
                    @guest
                        <li><a href="{{ route('register') }}" class="hover:text-gold-400 transition-colors">Registrasi
                                Akun Dosen</a></li>
                    @endguest
                </ul>
            </div>

            <div class="space-y-3">
                <h3 class="font-heading font-semibold text-white text-sm">Layanan Utama</h3>
                <ul class="space-y-2 text-sm">
                    <li><button type="button" onclick="openModal('hak-cipta')"
                            class="hover:text-gold-400 transition-colors cursor-pointer text-left">Pendaftaran Hak Cipta</button></li>
                    <li><button type="button" onclick="openModal('paten')"
                            class="hover:text-gold-400 transition-colors cursor-pointer text-left">Paten &amp; Paten Sederhana</button></li>
                    <li><button type="button" onclick="openModal('merek')"
                            class="hover:text-gold-400 transition-colors cursor-pointer text-left">Merek Dagang &amp; Jasa</button></li>
                    <li><button type="button" onclick="openModal('desain')"
                            class="hover:text-gold-400 transition-colors cursor-pointer text-left">Desain Industri</button></li>
                </ul>
            </div>

            <div class="space-y-3">
                <h3 class="font-heading font-semibold text-white text-sm">Kontak &amp; Sekretariat</h3>
                <p class="text-sm leading-relaxed text-slate-400">
                    {{ app_setting('lppm_building', 'Gedung LPPM Lantai 2, Kampus Universitas Panca Sakti Bekasi') }}<br>
                    {{ app_setting('institution_address', 'Jl. Raya Hankam, Pondok Melati, Kota Bekasi, Jawa Barat.') }}<br>
                    Email: {{ app_setting('institution_email', 'lppm@panca-sakti.ac.id') }}
                    @if (filled(app_setting('institution_phone')))
                        <br>Kontak: {{ app_setting('institution_phone') }}
                    @endif
                </p>
            </div>
        </div>

        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 flex flex-col sm:flex-row items-center justify-between text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} {{ app_setting('app_name', 'Sentra KI') }} &bull;
                {{ app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi') }}.</p>
        </div>
    </footer>
