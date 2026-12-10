    <!-- Modal Dialog Interaktif -->
    <div id="app-modal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-sm hidden p-4"
        role="dialog" aria-modal="true" aria-label="Dialog Sentra KI" tabindex="-1">
        <div
            class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative transform transition-all max-h-[90vh] overflow-y-auto">
            <button type="button" onclick="closeModal()" aria-label="Tutup dialog"
                class="absolute top-5 right-5 p-2 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
            </button>
            <div id="modal-content" class="space-y-4">
                <!-- Konten modal dinamis -->
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="toast" role="status" aria-live="polite"
        class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 bg-navy-900 text-white px-5 py-3.5 rounded-2xl shadow-xl flex items-center gap-3 border border-slate-700">
        <i data-lucide="check-circle-2" class="w-5 h-5 text-gold-500" aria-hidden="true"></i>
        <span id="toast-message" class="text-sm font-medium">Notifikasi berhasil</span>
    </div>

    <!-- JavaScript Interactivity -->
    <script>
        function refreshIcons() {
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }
        }

        // Mobile Menu Toggle + aria-expanded sync
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
            });
        }

        // Accessible Desktop Dropdowns (Keyboard Click + Escape)
        document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            if (!trigger || !menu) return;

            trigger.addEventListener('click', () => {
                const isOpen = !menu.classList.contains('hidden');
                document.querySelectorAll('[data-dropdown]').forEach((other) => {
                    if (other !== dropdown) {
                        other.querySelector('[data-dropdown-menu]')?.classList.add('hidden');
                        other.querySelector('[data-dropdown-trigger]')?.setAttribute('aria-expanded', 'false');
                    }
                });
                menu.classList.toggle('hidden', isOpen);
                trigger.setAttribute('aria-expanded', String(!isOpen));
            });

            dropdown.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    menu.classList.add('hidden');
                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.focus();
                }
            });
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('[data-dropdown]')) {
                document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
                    dropdown.querySelector('[data-dropdown-menu]')?.classList.add('hidden');
                    dropdown.querySelector('[data-dropdown-trigger]')?.setAttribute('aria-expanded', 'false');
                });
            }
        });

        // Helper escape HTML
        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        window.currentTrackedData = null;
        let lastFocusedElement = null;

        async function checkStatus() {
            const codeInput = document.getElementById('search-code');
            const resultEl = document.getElementById('search-result');
            const code = codeInput.value.trim();

            if (!code) {
                showToast('Masukkan nomor permohonan atau kode usulan!');
                codeInput.focus();
                return;
            }

            resultEl.classList.remove('hidden');
            resultEl.innerHTML = `
                <div class="flex items-center gap-3 py-2 text-slate-300">
                    <svg class="animate-spin h-5 w-5 text-gold-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Melacak permohonan <strong>#${escapeHtml(code)}</strong> di database Sentra KI...</span>
                </div>
            `;

            try {
                const response = await fetch(`{{ route('tracking.status') }}?code=${encodeURIComponent(code)}`);
                const json = await response.json();

                if (!response.ok || !json.success) {
                    resultEl.innerHTML = `
                        <div class="space-y-2 text-rose-300">
                            <div class="flex items-center gap-2 font-semibold text-rose-400">
                                <i data-lucide="alert-circle" class="w-4 h-4" aria-hidden="true"></i>
                                <span>Permohonan Tidak Ditemukan</span>
                            </div>
                            <p class="text-sm text-slate-300">${escapeHtml(json.message || 'Data permohonan tidak ditemukan.')}</p>
                            <p class="text-[11px] text-slate-400">Tip: Gunakan Nomor Permohonan (misal: <strong>EC00202512345</strong>), Nomor Pencatatan (misal: <strong>000789123</strong>), atau hubungi LPPM.</p>
                        </div>
                    `;
                    refreshIcons();
                    showToast('Data permohonan tidak ditemukan.');
                    return;
                }

                const d = json.data;
                window.currentTrackedData = d;

                const steps = [
                    { num: 1, title: 'Draf Dokumen' },
                    { num: 2, title: 'Verifikasi LPPM' },
                    { num: 3, title: 'Proses DJKI' },
                    { num: 4, title: 'Sertifikat Terbit' }
                ];

                let stepHtml = '<div class="grid grid-cols-4 gap-2 pt-3 pb-1 border-t border-slate-800">';
                steps.forEach(st => {
                    const isCompleted = d.current_step >= st.num;
                    const stepBg = isCompleted ? 'bg-emerald-500 text-white shadow-sm shadow-emerald-500/50' :
                        'bg-slate-800 text-slate-400 border border-slate-700';
                    const titleColor = isCompleted ? 'text-emerald-400 font-semibold' : 'text-slate-400';
                    stepHtml += `
                        <div class="text-center">
                            <div class="w-6 h-6 rounded-full mx-auto flex items-center justify-center text-[10px] font-bold ${stepBg} mb-1">
                                ${isCompleted && st.num < d.current_step ? '✓' : st.num}
                            </div>
                            <div class="text-[10px] leading-tight ${titleColor}">${st.title}</div>
                        </div>
                    `;
                });
                stepHtml += '</div>';

                resultEl.innerHTML = `
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ${d.badge_class}">
                                    ${escapeHtml(d.status_summary)}
                                </span>
                                <h3 class="font-bold text-white text-sm mt-1.5 line-clamp-2">${escapeHtml(d.title)}</h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] bg-slate-800/60 p-3 rounded-xl border border-slate-700/60">
                            <div>
                                <span class="text-slate-400 block">Kategori / Sub Jenis:</span>
                                <strong class="text-slate-200">${escapeHtml(d.ipr_type_label)} (${escapeHtml(d.sub_type)})</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Nomor Permohonan:</span>
                                <strong class="text-gold-400 font-mono text-sm">${escapeHtml(d.application_number)}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Pencipta / Inventor:</span>
                                <strong class="text-slate-200">${escapeHtml(d.inventors.join(', '))}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Nomor Pencatatan / Registrasi:</span>
                                <strong class="text-emerald-400 font-mono text-sm">${escapeHtml(d.registration_number)}</strong>
                            </div>
                        </div>

                        ${d.verification_note ? `
                            <div class="text-[11px] bg-blue-950/60 p-2.5 rounded-lg border border-blue-900 text-blue-200">
                                <strong>Catatan Verifikator LPPM:</strong> ${escapeHtml(d.verification_note)}
                            </div>
                        ` : ''}

                        ${stepHtml}

                        <div class="pt-1 flex items-center justify-between text-[11px] text-slate-400">
                            <span>Pemegang Hak: <strong class="text-slate-300">${escapeHtml(d.rights_holder)}</strong></span>
                            <button type="button" onclick="openModal('detail-tracking')" class="text-gold-400 hover:text-gold-300 font-semibold underline flex items-center gap-1 cursor-pointer">
                                Rincian Pelacakan &rarr;
                            </button>
                        </div>
                    </div>
                `;

                refreshIcons();
                showToast('Status permohonan #' + d.tracking_code + ' berhasil dimuat!');
            } catch (err) {
                console.error(err);
                resultEl.innerHTML = `
                    <div class="text-rose-400 text-sm py-1">
                        Gagal menghubungi server pelacakan. Silakan coba kembali sesaat lagi.
                    </div>
                `;
                showToast('Terjadi kendala saat melacak status.');
            }
        }

        function downloadFile(fileName) {
            showToast(`Mengunduh berkas: ${fileName}...`);
        }

        function openModal(type) {
            const modal = document.getElementById('app-modal');
            const content = document.getElementById('modal-content');
            lastFocusedElement = document.activeElement;

            if (type === 'pengajuan') {
                content.innerHTML = `
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-navy-900 text-gold-500">
                                <i data-lucide="file-plus" class="w-6 h-6" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 class="font-heading font-bold text-xl text-navy-900">Formulir Pengajuan HKI</h3>
                                <p class="text-sm text-slate-500">Silakan lengkapi data usulan awal Anda.</p>
                            </div>
                        </div>

                        @auth
                        <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-sm text-blue-900 flex items-center justify-between gap-2">
                            <span>Anda telah masuk sebagai <strong>{{ auth()->user()->name }}</strong>.</span>
                            <a href="{{ in_array(auth()->user()->role, ['dosen', 'admin_lppm']) ? route('dosen.ipr.create') : route('dashboard') }}" class="font-bold underline text-blue-800 shrink-0">Buka Dashboard &rarr;</a>
                        </div>
                        @else
                        <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-900 flex items-center justify-between gap-2">
                            <span>Dosen / Civitas?</span>
                            <a href="{{ route('login') }}" class="font-bold underline text-amber-900 shrink-0">Masuk untuk riwayat otomatis &rarr;</a>
                        </div>
                        @endauth

                        <form id="form-pengajuan-hki" onsubmit="handleFormSubmit(event)" class="space-y-3 pt-1">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div>
                                <label for="modal-nama" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap &amp; Gelar</label>
                                <input id="modal-nama" type="text" name="nama" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-navy-900" placeholder="Cth: Dr. Budi Santoso, M.Kom" value="{{ auth()->check() ? auth()->user()->name : '' }}">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="modal-email" class="block text-sm font-semibold text-slate-700 mb-1">Email / Kontak</label>
                                    <input id="modal-email" type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-navy-900" placeholder="email@kampus.ac.id" value="{{ auth()->check() ? auth()->user()->email : '' }}">
                                </div>
                                <div>
                                    <label for="modal-phone" class="block text-sm font-semibold text-slate-700 mb-1">No. WhatsApp</label>
                                    <input id="modal-phone" type="tel" name="phone" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-navy-900" placeholder="081234567890" value="{{ auth()->check() ? auth()->user()->phone ?? '' : '' }}">
                                </div>
                            </div>
                            <div>
                                <label for="modal-ipr-type" class="block text-sm font-semibold text-slate-700 mb-1">Kategori Layanan</label>
                                <select id="modal-ipr-type" name="ipr_type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-navy-900 bg-white">
                                    <option value="hak_cipta">Hak Cipta (Buku, Penelitian, Program Komputer)</option>
                                    <option value="paten">Paten Biasa</option>
                                    <option value="paten_sederhana">Paten Sederhana</option>
                                    <option value="merek">Merek Dagang &amp; Jasa</option>
                                    <option value="desain_industri">Desain Industri</option>
                                </select>
                            </div>
                            <div>
                                <label for="modal-title" class="block text-sm font-semibold text-slate-700 mb-1">Judul Ciptaan / Inovasi</label>
                                <input id="modal-title" type="text" name="title" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-navy-900" placeholder="Tuliskan judul lengkap karya...">
                            </div>
                            <div>
                                <label for="modal-notes" class="block text-sm font-semibold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                                <textarea id="modal-notes" name="notes" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-navy-900" placeholder="Deskripsi ringkas karya atau catatan untuk tim ahli LPPM..."></textarea>
                            </div>
                            <div id="modal-submit-error" class="text-sm text-rose-600 hidden bg-rose-50 p-2.5 rounded-xl border border-rose-200"></div>
                            <button type="submit" id="btn-submit-pengajuan" class="w-full py-3 rounded-xl bg-navy-900 text-white font-bold text-sm shadow-lg hover:bg-navy-800 transition-colors mt-2 flex items-center justify-center gap-2 cursor-pointer">
                                <span>Kirim Permohonan Usulan</span>
                            </button>
                        </form>
                    </div>
                `;
            } else if (type === 'hak-cipta') {
                content.innerHTML = `
                    <div class="space-y-4">
                        <div class="p-3 rounded-xl bg-blue-50 text-blue-600 w-fit">
                            <i data-lucide="book-open" class="w-6 h-6" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-navy-900">Panduan &amp; Syarat Hak Cipta</h3>
                        <p class="text-sm text-slate-500">Berlaku untuk buku, karya ilmiah, modul, karya seni, lagu, film, dan program komputer.</p>
                        <ul class="text-sm text-slate-600 space-y-2 list-disc pl-5">
                            <li>Scan KTP Asli Pencipta / Pemegang Hak Cipta.</li>
                            <li>Surat Pernyataan Keaslian Karya (bermaterai 10.000).</li>
                            <li>File Karya / Ciptaan (PDF, DOCX, MP3, MP4, atau Source Code).</li>
                            <li>Abstrak atau deskripsi singkat karya ciptaan.</li>
                        </ul>
                        <div class="pt-3 flex gap-2">
                            <button type="button" onclick="closeModal()" class="w-1/2 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm cursor-pointer">Tutup</button>
                            <button type="button" onclick="openModal('pengajuan')" class="w-1/2 py-2.5 rounded-xl bg-navy-900 text-white font-semibold text-sm cursor-pointer">Ajukan Sekarang</button>
                        </div>
                    </div>
                `;
            } else if (type === 'paten') {
                content.innerHTML = `
                    <div class="space-y-4">
                        <div class="p-3 rounded-xl bg-amber-50 text-amber-600 w-fit">
                            <i data-lucide="cpu" class="w-6 h-6" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-navy-900">Panduan &amp; Syarat Paten</h3>
                        <p class="text-sm text-slate-500">Berlaku untuk invensi teknologi, alat tepat guna, formula, dan pembaharuan proses.</p>
                        <ul class="text-sm text-slate-600 space-y-2 list-disc pl-5">
                            <li>Deskripsi Invensi / Spesifikasi Teknis Paten (Latar belakang, klaim, uraian ringkas).</li>
                            <li>Gambar teknik atau skema alat/proses (format jelas).</li>
                            <li>Surat Pernyataan Kepemilikan Invensi oleh Inventor.</li>
                            <li>Surat Pengalihan Hak (jika pemegang paten adalah institusi/kampus).</li>
                        </ul>
                        <div class="pt-3 flex gap-2">
                            <button type="button" onclick="closeModal()" class="w-1/2 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm cursor-pointer">Tutup</button>
                            <button type="button" onclick="openModal('pengajuan')" class="w-1/2 py-2.5 rounded-xl bg-navy-900 text-white font-semibold text-sm cursor-pointer">Ajukan Sekarang</button>
                        </div>
                    </div>
                `;
            } else if (type === 'merek') {
                content.innerHTML = `
                    <div class="space-y-4">
                        <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600 w-fit">
                            <i data-lucide="tag" class="w-6 h-6" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-navy-900">Panduan &amp; Syarat Merek Dagang</h3>
                        <p class="text-sm text-slate-500">Melindungi nama usaha, logo brand produk kuliner, jasa, atau karya startup.</p>
                        <ul class="text-sm text-slate-600 space-y-2 list-disc pl-5">
                            <li>Label / Etiket Logo Merek dengan resolusi tinggi (format JPG/PNG).</li>
                            <li>Kelas Merek / Klasifikasi jenis barang atau jasa yang diperdagangkan.</li>
                            <li>Identitas pemohon (KTP / Surat Keputusan Pendirian Unit Usaha).</li>
                            <li>Surat Pernyataan Pemilik Merek tidak meniru merek lain.</li>
                        </ul>
                        <div class="pt-3 flex gap-2">
                            <button type="button" onclick="closeModal()" class="w-1/2 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm cursor-pointer">Tutup</button>
                            <button type="button" onclick="openModal('pengajuan')" class="w-1/2 py-2.5 rounded-xl bg-navy-900 text-white font-semibold text-sm cursor-pointer">Ajukan Sekarang</button>
                        </div>
                    </div>
                `;
            } else if (type === 'desain') {
                content.innerHTML = `
                    <div class="space-y-4">
                        <div class="p-3 rounded-xl bg-purple-50 text-purple-600 w-fit">
                            <i data-lucide="layout" class="w-6 h-6" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-navy-900">Panduan &amp; Syarat Desain Industri</h3>
                        <p class="text-sm text-slate-500">Melindungi bentuk 3 dimensi, konfigurasi, estetika produk fisik.</p>
                        <ul class="text-sm text-slate-600 space-y-2 list-disc pl-5">
                            <li>Gambar atau foto produk dari berbagai sudut pandang (perspektif, tampak atas, bawah, depan, samping).</li>
                            <li>Uraian dan klaim kebaruan desain industri.</li>
                            <li>Surat Pernyataan kepemilikan desain industri.</li>
                        </ul>
                        <div class="pt-3 flex gap-2">
                            <button type="button" onclick="closeModal()" class="w-1/2 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm cursor-pointer">Tutup</button>
                            <button type="button" onclick="openModal('pengajuan')" class="w-1/2 py-2.5 rounded-xl bg-navy-900 text-white font-semibold text-sm cursor-pointer">Ajukan Sekarang</button>
                        </div>
                    </div>
                `;
            } else if (type === 'detail-tracking' && window.currentTrackedData) {
                const d = window.currentTrackedData;
                content.innerHTML = `
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-navy-900 text-gold-500">
                                <i data-lucide="shield-check" class="w-6 h-6" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 class="font-heading font-bold text-xl text-navy-900">Rincian Pelacakan Permohonan</h3>
                                <p class="text-sm text-slate-500">Status resmi pendaftaran HKI di Sentra KI LPPM</p>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3 text-sm">
                            <div>
                                <span class="text-slate-500 block">Judul Ciptaan / Inovasi:</span>
                                <h4 class="font-bold text-sm text-navy-900 mt-0.5">${escapeHtml(d.title)}</h4>
                            </div>
                            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-200">
                                <div>
                                    <span class="text-slate-500 block">Kategori HKI:</span>
                                    <strong class="text-slate-800">${escapeHtml(d.ipr_type_label)}</strong>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Sub Jenis:</span>
                                    <strong class="text-slate-800">${escapeHtml(d.sub_type)}</strong>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Nomor Permohonan:</span>
                                    <strong class="font-mono text-navy-900 text-sm">${escapeHtml(d.application_number)}</strong>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Tanggal Permohonan:</span>
                                    <strong class="text-slate-800">${escapeHtml(d.application_date)}</strong>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Nomor Pencatatan / Registrasi:</span>
                                    <strong class="font-mono text-emerald-700 text-sm">${escapeHtml(d.registration_number)}</strong>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Tanggal Terbit (Granted):</span>
                                    <strong class="text-slate-800">${escapeHtml(d.grant_date)}</strong>
                                </div>
                            </div>
                            <div class="pt-2 border-t border-slate-200">
                                <span class="text-slate-500 block">Pencipta / Inventor:</span>
                                <strong class="text-slate-800">${escapeHtml(d.inventors.join(', '))}</strong>
                            </div>
                            <div class="pt-2 border-t border-slate-200">
                                <span class="text-slate-500 block">Pemegang Hak:</span>
                                <strong class="text-slate-800">${escapeHtml(d.rights_holder)}</strong>
                            </div>
                            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-200">
                                <div>
                                    <span class="text-slate-500 block">Status Verifikasi Internal:</span>
                                    <span class="font-semibold text-blue-700">${escapeHtml(d.verification_status_label)}</span>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Status Resmi DJKI:</span>
                                    <span class="font-semibold text-emerald-700">${escapeHtml(d.djki_status_label)}</span>
                                </div>
                            </div>
                            ${d.verification_note ? `
                                <div class="pt-2 border-t border-slate-200">
                                    <span class="text-slate-500 block">Catatan Verifikator LPPM:</span>
                                    <p class="text-slate-700 italic mt-0.5 bg-white p-2 rounded-lg border border-slate-200">${escapeHtml(d.verification_note)}</p>
                                </div>
                            ` : ''}
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="button" onclick="closeModal()" class="w-full py-2.5 rounded-xl bg-navy-900 text-white font-semibold text-sm hover:bg-navy-800 transition cursor-pointer">Tutup Detail</button>
                        </div>
                    </div>
                `;
            }

            modal.classList.remove('hidden');
            refreshIcons();
            modal.focus();
        }

        function closeModal() {
            const modal = document.getElementById('app-modal');
            modal.classList.add('hidden');
            if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            }
        }

        window.addEventListener('click', (e) => {
            const modal = document.getElementById('app-modal');
            if (e.target === modal) {
                closeModal();
            }
        });

        window.addEventListener('keydown', (e) => {
            const modal = document.getElementById('app-modal');
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        async function handleFormSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const btnSubmit = document.getElementById('btn-submit-pengajuan');
            const errEl = document.getElementById('modal-submit-error');
            const content = document.getElementById('modal-content');

            if (errEl) errEl.classList.add('hidden');

            const originalBtnText = btnSubmit ? btnSubmit.innerHTML : 'Kirim Permohonan Usulan';
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = `
                    <svg class="animate-spin h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Mengirim Permohonan...</span>
                `;
            }

            const formData = new FormData(form);

            try {
                const response = await fetch("{{ route('permohonan.ajukan') }}", {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const json = await response.json();

                if (!response.ok || !json.success) {
                    if (btnSubmit) {
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = originalBtnText;
                    }
                    if (errEl) {
                        errEl.classList.remove('hidden');
                        let errorMsg = json.message || 'Terjadi kesalahan saat memproses permohonan.';
                        if (json.errors) {
                            const firstErrKey = Object.keys(json.errors)[0];
                            errorMsg = json.errors[firstErrKey][0];
                        }
                        errEl.innerText = errorMsg;
                    }
                    showToast('Gagal mengajukan permohonan. Periksa kembali isian form.');
                    return;
                }

                const appNumber = json.data.application_number;
                const title = json.data.title;

                content.innerHTML = `
                    <div class="space-y-5 text-center py-2">
                        <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-inner">
                            <i data-lucide="check-circle" class="w-10 h-10" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-2xl text-navy-900">Permohonan Berhasil Dikirim!</h3>
                            <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">Usulan Anda telah tercatat dan masuk ke antrean verifikasi tim LPPM.</p>
                        </div>

                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 text-left space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Nomor Permohonan / Tiket:</span>
                                <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">Tercatat</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 bg-white p-3 rounded-xl border border-slate-200">
                                <strong class="font-mono text-base text-navy-900 font-bold" id="copy-target-code">${escapeHtml(appNumber)}</strong>
                                <button type="button" onclick="copyTrackingCode('${escapeHtml(appNumber)}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-navy-900 text-gold-400 hover:text-white text-sm font-semibold transition cursor-pointer">
                                    <i data-lucide="copy" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                    <span>Salin</span>
                                </button>
                            </div>
                            <div class="pt-1 text-slate-600">
                                <strong>Judul Karya:</strong> ${escapeHtml(title)}
                            </div>
                        </div>

                        <div class="space-y-2 pt-2">
                            <button type="button" onclick="trackNewlySubmittedCode('${escapeHtml(appNumber)}')" class="w-full py-3 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 font-bold text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                                <i data-lucide="search" class="w-4 h-4" aria-hidden="true"></i>
                                <span>Lacak Permohonan Ini Sekarang</span>
                            </button>
                            <button type="button" onclick="closeModal()" class="w-full py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-100 transition cursor-pointer">
                                Selesai &amp; Tutup
                            </button>
                        </div>
                    </div>
                `;

                refreshIcons();
                showToast('Permohonan HKI #' + appNumber + ' berhasil terdaftar!');
            } catch (err) {
                console.error(err);
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = originalBtnText;
                }
                if (errEl) {
                    errEl.classList.remove('hidden');
                    errEl.innerText = 'Terjadi gangguan jaringan saat mengirim usulan. Silakan coba lagi.';
                }
                showToast('Gagal terhubung ke server.');
            }
        }

        function copyTrackingCode(code) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(code).then(() => {
                    showToast('Nomor permohonan #' + code + ' disalin ke clipboard!');
                }).catch(() => {
                    showToast('Nomor: ' + code);
                });
            } else {
                showToast('Nomor: ' + code);
            }
        }

        function trackNewlySubmittedCode(code) {
            closeModal();
            const codeInput = document.getElementById('search-code');
            if (codeInput) {
                codeInput.value = code;
                window.location.href = '#beranda';
                setTimeout(() => {
                    checkStatus();
                }, 300);
            }
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            const msgEl = document.getElementById('toast-message');
            msgEl.innerText = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3500);
        }
    </script>
