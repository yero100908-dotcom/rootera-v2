@extends('layouts.app')

@section('meta_title', $seo['title'] ?? 'Layanan Plumbing B2B, Komersial & Maintenance Gedung | Rootera Plumbing')
@section('meta_description', $seo['description'] ?? 'Divisi komersial dan B2B PT Jawa Jaya Group (Rootera Plumbing) spesialis pembersihan saluran pipa, grease trap, dan gutter tanpa bongkar dengan faktur pajak PPN 11%.')

@section('content')
{{-- 1. HERO SECTION --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Divisi Commercial &amp; B2B Corporate &mdash; PT Jawa Jaya Group (PT J&amp;J Group)
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold leading-[1.15] tracking-tight text-[#0F172A] mb-4">
                Layanan Plumbing B2B, Komersial &amp; Maintenance Gedung
            </h1>
            <p class="text-sm sm:text-base lg:text-lg text-[#475569] leading-relaxed mb-8">
                Spesialis penanganan saluran pipa mampet, pembersihan grease trap, vertical riser stack, gutter dapur, dan hydro-jetting 300 Bar untuk 8 sektor bisnis (bukan sedot WC). Dilengkapi legalitas PT/CV resmi, Faktur Pajak PPN 11%, dan tim siaga di Jabodetabek, Semarang, Lampung, Palembang Raya, serta operasional proyek PT Jawa Jaya Group di seluruh Pulau Jawa.
            </p>

            <div class="flex flex-wrap gap-3">
                <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera B2B Sales (PT Jawa Jaya Group), kami ingin mengajukan penawaran / konsultasi maintenance plumbing gedung.') }}"
                   target="_blank" rel="noopener"
                   class="bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm px-6 py-3.5 rounded-lg inline-flex items-center justify-center transition-colors min-h-[44px]">
                    Konsultasi B2B Sales (WA 24 Jam)
                </a>
                <a href="#b2b-sectors"
                   class="bg-[#F8FAFC] hover:bg-slate-100 border border-[#E2E8F0] text-[#0F172A] font-semibold text-sm px-6 py-3.5 rounded-lg inline-flex items-center justify-center transition-colors min-h-[44px]">
                    Lihat 8 Sektor Industri &darr;
                </a>
                <a href="{{ route('b2b.faktur-pajak') }}"
                   class="bg-[#FFFFFF] hover:bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] font-semibold text-sm px-5 py-3.5 rounded-lg inline-flex items-center justify-center transition-colors min-h-[44px]">
                    Portal Faktur Pajak PPN
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 2. 8 SEKTOR INDUSTRI B2B --}}
<section id="b2b-sectors" class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Cakupan Sektor Industri</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                Spesialisasi Solusi Plumbing Komersial &amp; Instansi
            </h2>
            <p class="text-sm text-[#475569] mt-2">
                Setiap sektor industri memiliki tantangan saluran pembuangan yang berbeda. Pilih sektor usaha Anda untuk rincian SOP dan opsi kontrak SLA:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($sectors as $sec)
            <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] hover:border-[#059669] p-6 flex flex-col justify-between transition-colors">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">B2B Sector</span>
                        <span class="bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] text-[11px] font-semibold px-2.5 py-1 rounded">
                            SLA: {{ $sec->sla_guarantee ?? 'Siaga 24 Jam' }}
                        </span>
                    </div>

                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A] mb-2 leading-snug">
                        <a href="{{ route('b2b.sector', $sec->slug) }}" class="hover:text-[#059669] transition-colors">
                            {{ $sec->sector_name }}
                        </a>
                    </h3>
                    <p class="text-xs sm:text-sm text-[#475569] leading-relaxed mb-4">
                        {{ $sec->short_description }}
                    </p>

                    @if(!empty($sec->pain_points))
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg p-3.5 mb-5">
                        <div class="text-[11px] font-bold text-[#0F172A] uppercase tracking-wider mb-1.5">Tantangan Lapangan:</div>
                        <ul class="space-y-1 text-xs text-[#475569] list-disc pl-4">
                            @foreach(array_slice($sec->pain_points, 0, 2) as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>

                <div class="flex gap-2.5 pt-4 border-t border-[#E2E8F0]">
                    <a href="{{ route('b2b.sector', $sec->slug) }}" class="flex-1 text-center bg-[#0F172A] hover:bg-slate-800 text-white font-semibold text-xs sm:text-sm py-2.5 px-3 rounded-lg transition-colors min-h-[42px] flex items-center justify-center">
                        Detail Sektor &rarr;
                    </a>
                    <a href="{{ route('b2b.contract', $sec->slug) }}" class="flex-1 text-center bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs sm:text-sm py-2.5 px-3 rounded-lg transition-colors min-h-[42px] flex items-center justify-center">
                        Kontrak B2B
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. DOKUMENTASI PROYEK KOMERSIAL --}}
<section class="py-12 sm:py-16 bg-[#FFFFFF] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Dokumentasi Lapangan &amp; K3</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight mt-1">
                Dokumentasi Proyek Komersial &amp; Instansi
            </h2>
            <p class="text-sm text-[#475569] mt-2">
                Pengerjaan tim teknisi Rootera Plumbing berstandar APD K3 di pabrik makanan, fasilitas transportasi, gedung BUMN, hingga restoran.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- B2B 1: Sushi Tei --}}
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="aspect-video bg-black border-b border-[#E2E8F0] overflow-hidden">
                        <video class="w-full h-full object-cover" controls preload="metadata" poster="{{ asset('images/dokumentasi/thumb-video-pelancaran-gutter-lemak-sushi-tei.webp') }}">
                            <source src="{{ asset('videos/dokumentasi/video-pelancaran-gutter-lemak-sushi-tei.mp4') }}" type="video/mp4">
                            Browser Anda tidak mendukung pemutaran video.
                        </video>
                    </div>
                    <div class="p-5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#059669]">Restoran Sushi Tei</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-2">
                            Pelancaran Gutter Lemak Restoran Sushi Tei
                        </h3>
                        <p class="text-xs text-[#475569] leading-relaxed">
                            Penanganan pembekuan minyak dan kerak lemak pada gutter pembuangan dapur utama outlet restoran tanpa bongkar lantai.
                        </p>
                    </div>
                </div>
                <div class="px-5 py-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#0F172A] bg-[#FFFFFF]">
                    Mesin Spiral Rotary Ridgid
                </div>
            </div>

            {{-- B2B 2: Stasiun Tugu Yogyakarta --}}
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="aspect-video bg-black border-b border-[#E2E8F0] overflow-hidden">
                        <video class="w-full h-full object-cover" controls preload="metadata" poster="{{ asset('images/dokumentasi/thumb-video-pelancaran-saluran-stasiun-tugu-yogyakarta.webp') }}">
                            <source src="{{ asset('videos/dokumentasi/video-pelancaran-saluran-stasiun-tugu-yogyakarta.mp4') }}" type="video/mp4">
                            Browser Anda tidak mendukung pemutaran video.
                        </video>
                    </div>
                    <div class="p-5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#059669]">Stasiun Tugu Yogyakarta</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-2">
                            Pelancaran Drainase Stasiun Tugu Yogyakarta
                        </h3>
                        <p class="text-xs text-[#475569] leading-relaxed">
                            Penanganan saluran mampet peron penumpang fasilitas publik Stasiun Tugu Yogyakarta dengan respon cepat.
                        </p>
                    </div>
                </div>
                <div class="px-5 py-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#0F172A] bg-[#FFFFFF]">
                    Mesin Ridgid Heavy Duty Industrial
                </div>
            </div>

            {{-- B2B 3: Mall Banjarmasin --}}
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="aspect-video bg-slate-100 border-b border-[#E2E8F0] overflow-hidden">
                        <img src="{{ asset('images/dokumentasi/pelancaran-saluran-mampet-mall-banjarmasin-1.webp') }}" alt="Proyek Pelancaran Saluran Mall Banjarmasin" width="600" height="340" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#059669]">Mall Banjarmasin</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-2">
                            Proyek Drainase Mall Banjarmasin
                        </h3>
                        <p class="text-xs text-[#475569] leading-relaxed">
                            Penugasan proyek komersial pusat perbelanjaan berskala besar untuk pembersihan jalur drainase utama.
                        </p>
                    </div>
                </div>
                <div class="px-5 py-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#0F172A] bg-[#FFFFFF]">
                    Ridgid Rotary &amp; Cable Auger Heavy
                </div>
            </div>

            {{-- B2B 4: Pabrik Makanan APD --}}
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="aspect-video bg-slate-100 border-b border-[#E2E8F0] overflow-hidden">
                        <img src="{{ asset('images/dokumentasi/teknisi-apd-lengkap-sink-pabrik-makanan.webp') }}" alt="Teknisi APD K3 Lengkap Rootera Penanganan Sink Pabrik Makanan" width="600" height="340" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#059669]">Pabrik Makanan Industri</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-2">
                            Penanganan Saluran Sink Pabrik Makanan
                        </h3>
                        <p class="text-xs text-[#475569] leading-relaxed">
                            Penerapan APD K3 steril memenuhi standar food-safety saat membersihkan saluran sink dapur produksi pabrik.
                        </p>
                    </div>
                </div>
                <div class="px-5 py-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#0F172A] bg-[#FFFFFF]">
                    Spiral Steel Cable &amp; APD Steril
                </div>
            </div>

            {{-- B2B 5: Kloset Pabrik Jabar --}}
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="aspect-video bg-slate-100 border-b border-[#E2E8F0] overflow-hidden">
                        <img src="{{ asset('images/dokumentasi/pelancaran-kloset-mampet-pabrik-industri.webp') }}" alt="Pelancaran Kloset Pabrik Industri" width="600" height="340" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#059669]">Pabrik Jawa Barat</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-2">
                            Pelancaran Kloset Toilet Pabrik Jabar
                        </h3>
                        <p class="text-xs text-[#475569] leading-relaxed">
                            Penanganan kloset fasilitas karyawan pabrik industri yang tersumbat padat tanpa merusak sanitari porcelain.
                        </p>
                    </div>
                </div>
                <div class="px-5 py-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#0F172A] bg-[#FFFFFF]">
                    Mesin Ridgid Spiral K-50
                </div>
            </div>

            {{-- B2B 6: Pertamina Sunter --}}
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="aspect-video bg-slate-100 border-b border-[#E2E8F0] overflow-hidden">
                        <img src="{{ asset('images/dokumentasi/pelancar-saluran-pertamina-sunter-jakarta.webp') }}" alt="Pengerjaan Saluran Floor Drain Pertamina Sunter Jakarta" width="600" height="340" class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </div>
                    <div class="p-5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#059669]">Pertamina Sunter Jakarta</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-1 mb-2">
                            Pekerjaan Floor Drain Gedung Pertamina Sunter
                        </h3>
                        <p class="text-xs text-[#475569] leading-relaxed">
                            Inspeksi kamera CCTV dan pelancaran pipa floor drain di kompleks kantor Pertamina Sunter secara rapi.
                        </p>
                    </div>
                </div>
                <div class="px-5 py-3 border-t border-[#E2E8F0] text-xs font-semibold text-[#0F172A] bg-[#FFFFFF]">
                    Kamera CCTV Pipa HD &amp; Ridgid Rotary
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. STANDAR LAYANAN KORPORAT --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Standar Layanan Perusahaan</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">
                Keunggulan Kemitraan Rootera Plumbing (PT Jawa Jaya Group)
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-[#FFFFFF] rounded-xl p-6 border border-[#E2E8F0]">
                <span class="text-xs font-bold text-[#059669]">01 / LEGALITAS B2B</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-2 mb-2">Legalitas PT/CV &amp; Faktur Pajak</h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">Dokumen resmi NIB, NPWP, PKP, serta penerbitan Invoice B2B dan e-Faktur PPN 11% PT Jawa Jaya Group.</p>
            </div>
            <div class="bg-[#FFFFFF] rounded-xl p-6 border border-[#E2E8F0]">
                <span class="text-xs font-bold text-[#059669]">02 / RESPON SLA</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-2 mb-2">SLA Emergency Response</h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">Siaga 24 jam termasuk pengerjaan shift malam di luar jam buka outlet restoran atau gedung kantor.</p>
            </div>
            <div class="bg-[#FFFFFF] rounded-xl p-6 border border-[#E2E8F0]">
                <span class="text-xs font-bold text-[#059669]">03 / ALAT INDUSTRI</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-2 mb-2">Hydro-Jetting 300 Bar</h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">Pembersihan kerak minyak dan sedimentasi pipa besar menggunakan tekanan tinggi tanpa pembongkaran lantai.</p>
            </div>
            <div class="bg-[#FFFFFF] rounded-xl p-6 border border-[#E2E8F0]">
                <span class="text-xs font-bold text-[#059669]">04 / K3 &amp; GARANSI</span>
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold text-[#0F172A] mt-2 mb-2">Garansi Pelancaran &amp; K3</h3>
                <p class="text-xs sm:text-sm text-[#475569] leading-relaxed">Teknisi ber-APD K3 lengkap serta garansi resmi 30 hari untuk pekerjaan pelancaran saluran (non-diagnostik).</p>
            </div>
        </div>
    </div>
</section>

{{-- 5. B2B CTA BANNER --}}
<section class="bg-[#0F172A] text-white py-14 px-4 text-center">
    <div class="max-w-3xl mx-auto">
        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold mb-3">
            Butuh Penawaran Harga atau Kontrak Routine B2B?
        </h2>
        <p class="text-sm sm:text-base text-slate-300 mb-6 leading-relaxed">
            Tim Sales B2B Corporate Rootera Plumbing (PT Jawa Jaya Group) siap memberikan konsultasi, kunjungan survey lokasi, dan draft Perjanjian Kerja Sama (PKS).
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-3">
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Sales B2B Rootera (PT Jawa Jaya Group), kami ingin meminta draft penawaran kontrak maintenance plumbing perusahaan.') }}"
               target="_blank" rel="noopener"
               class="bg-[#059669] hover:bg-[#047857] text-white text-sm font-semibold px-7 py-3.5 rounded-lg inline-flex items-center justify-center transition-colors min-h-[44px]">
                Hubungi Corporate Sales B2B (WA 24 Jam)
            </a>
            <a href="{{ route('b2b.licensing') }}"
               class="bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold px-7 py-3.5 rounded-lg border border-slate-700 inline-flex items-center justify-center transition-colors min-h-[44px]">
                Paket Licensing &amp; Maintenance
            </a>
        </div>
    </div>
</section>
@endsection
