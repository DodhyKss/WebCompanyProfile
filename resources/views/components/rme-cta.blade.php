<section id="nusamedika" class="py-24 relative overflow-hidden" style="background: linear-gradient(135deg, #042f2e 0%, #0d9488 100%);">
    <div class="absolute inset-0 opacity-10" style="background-image: url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1920&q=80'); background-size: cover; background-position: center;"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 items-center">

            <div class="lg:col-span-3" data-aos="fade-right">
                <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur text-white px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    <i class="fas fa-file-medical"></i> Aplikasi Kesehatan Open Source
                </span>
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-6 leading-tight">
                    SIMRS NusaMedika — <span class="text-emerald-300">Open Source</span> untuk Rumah Sakit
                </h2>
                <p class="text-lg text-teal-50/90 mb-6 leading-relaxed">
                    Rekam Medis Elektronik open source yang dikembangkan oleh <strong class="text-white">MediTech</strong>. Gratis digunakan,
                    bebas dikustomisasi, dan sesuai regulasi Kemenkes. Dokumentasi lengkap tersedia untuk membantu implementasi di rumah sakit Anda.
                </p>

                <div class="flex flex-wrap gap-4 mb-8">
                    <a href="https://firebrick-dunlin-257182.hostingersite.com/" target="_blank" class="inline-flex items-center gap-2 bg-white text-teal-800 px-6 py-3 rounded-full font-bold shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                        <i class="fas fa-play"></i> Coba Demo
                    </a>
                    <a href="{{ route('docs.index') }}" class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/30 text-white px-6 py-3 rounded-full font-bold hover:bg-white/20 transition-colors duration-300">
                        <i class="fas fa-book-open"></i> Baca Dokumentasi
                    </a>
                    <a href="https://github.com/DodhyKss/NusaMedika" target="_blank" class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/30 text-white px-6 py-3 rounded-full font-bold hover:bg-white/20 transition-colors duration-300">
                        <i class="fab fa-github"></i> Lihat di GitHub
                    </a>
                    <a href="{{ route('home') }}#contact" class="inline-flex items-center gap-2 text-white font-bold hover:text-emerald-200 transition-colors px-2 py-3">
                        Hubungi Kami <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @php
                        $rmeStats = [
                            ['value' => 'Gratis', 'label' => 'Lisensi Open Source'],
                            ['value' => '15+', 'label' => 'Modul Lengkap'],
                            ['value' => '50+', 'label' => 'RS Menggunakan'],
                            ['value' => '100%', 'label' => 'Data Milik RS'],
                        ];
                    @endphp
                    @foreach($rmeStats as $stat)
                        <div class="bg-white/10 backdrop-blur rounded-xl p-4 text-center border border-white/10">
                            <div class="text-2xl font-bold text-white">{{ $stat['value'] }}</div>
                            <div class="text-xs text-teal-100/80 mt-1">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2" data-aos="fade-left">
                <div class="bg-white rounded-3xl shadow-2xl p-8 relative">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary to-secondary text-white flex items-center justify-center font-bold text-lg shadow-lg">N</div>
                        <div>
                            <div class="font-bold text-gray-900 text-lg">NusaMedika</div>
                            <div class="text-xs text-gray-500">SIMRS Open Source &bull; v1.0</div>
                        </div>
                        <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full"><i class="fas fa-circle mr-1"></i>Open Source</span>
                    </div>

                    <div class="space-y-3 mb-6">
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl px-4 py-3">
                            <span class="text-sm text-gray-600 font-medium">Modul Pendaftaran</span>
                            <i class="fas fa-check-circle text-primary"></i>
                        </div>
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl px-4 py-3">
                            <span class="text-sm text-gray-600 font-medium">Rekam Medis (SOAP)</span>
                            <i class="fas fa-check-circle text-primary"></i>
                        </div>
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl px-4 py-3">
                            <span class="text-sm text-gray-600 font-medium">Resep & Farmasi</span>
                            <i class="fas fa-check-circle text-primary"></i>
                        </div>
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl px-4 py-3">
                            <span class="text-sm text-gray-600 font-medium">Antrian & Billing</span>
                            <i class="fas fa-check-circle text-primary"></i>
                        </div>
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl px-4 py-3">
                            <span class="text-sm text-gray-600 font-medium">Laporan & Integrasi BPJS</span>
                            <i class="fas fa-check-circle text-primary"></i>
                        </div>
                    </div>

                    <div class="bg-gray-900 text-gray-200 rounded-xl p-4 font-mono text-xs">
                        <div class="flex gap-2 mb-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-green-400"></span>
                        </div>
                        <span class="text-emerald-400">$</span> git clone https://github.com/DodhyKss/NusaMedika<br>
                        <span class="text-emerald-400">$</span> docker compose up -d --build<br>
                        <span class="text-emerald-400">$</span> php artisan migrate --seed
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
