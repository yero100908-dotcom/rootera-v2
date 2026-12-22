@extends('layouts.app')

@section('meta_title', $seo['title'] ?? 'Hubungi Rootera Plumbing | Layanan Pelancar Pipa Mampet 24 Jam')
@section('meta_description', $seo['description'] ?? 'Pusat bantuan dan pemesanan teknisi pelancaran saluran pipa mampet Rootera Plumbing (PT Jawa Jaya Group) 24 jam nonstop.')
@section('canonical', $seo['canonical'] ?? url('/kontak'))

@section('schema-markup')
<?php
$contactSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'ContactPage',
            '@id' => url('/kontak') . '#webpage',
            'url' => url('/kontak'),
            'name' => $seo['title'] ?? 'Hubungi Rootera Plumbing | Layanan Pelancar Pipa Mampet 24 Jam',
            'description' => $seo['description'] ?? '',
            'breadcrumb' => [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Hubungi Kami', 'item' => url('/kontak')],
                ],
            ],
        ],
        [
            '@type' => 'Plumber',
            '@id' => url('/') . '#organization',
            'name' => 'Rootera Plumbing',
            'parentOrganization' => [
                '@type' => 'Organization',
                'name' => 'PT Jawa Jaya Group',
            ],
            'url' => url('/'),
            'logo' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
            'image' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
            'telephone' => config('rootera.telephone', '+6281385404000'),
            'email' => config('rootera.email', 'info@rooteraplumbing.id'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Gg. Mawar No.6B.1, RT.7/RW.1, Cijantung, Kec. Ps. Rebo',
                'addressLocality' => 'Kota Jakarta Timur',
                'addressRegion' => 'Daerah Khusus Ibukota Jakarta',
                'postalCode' => '13770',
                'addressCountry' => 'ID',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => -6.3275278,
                'longitude' => 106.8627778,
            ],
            'areaServed' => ['Pulau Jawa', 'Jabodetabek', 'Semarang', 'Provinsi Lampung', 'Palembang'],
            'hasMap' => 'https://maps.app.goo.gl/gDmjvDa9RYJ66MvR8',
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                'opens' => '00:00',
                'closes' => '23:59',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => config('rootera.telephone', '+6281385404000'),
                'contactType' => 'customer service',
                'areaServed' => ['ID'],
                'availableLanguage' => ['Indonesian'],
            ],
            'sameAs' => [
                'https://www.youtube.com/@RooteraPlumbing',
                'https://www.instagram.com/rootera_plumbing/',
                'https://www.tiktok.com/@rooteraplumbing.id',
                'https://x.com/RooteraPlumbing',
                'https://www.linkedin.com/in/rooteraplumbing/',
                'https://id.pinterest.com/rooteraplumbing/',
                'https://www.facebook.com/people/Jasa-Saluran-Pipa-Mampet/61591857691922/',
                'https://maps.google.com/?cid=16012437648585635749',
            ],
        ],
    ],
];
?>
<script type="application/ld+json">{!! json_encode($contactSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
{{-- 1. HERO HEADER SECTION --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#475569] mb-5 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <span class="text-[#0F172A] font-semibold">Hubungi Kami</span>
        </nav>

        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Layanan Darurat &amp; Pemesanan 24 Jam &mdash; PT Jawa Jaya Group
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-[#0F172A] leading-[1.15] mb-4">
                Pusat Bantuan &amp; Layanan Darurat Pipa Mampet
            </h1>
            <p class="text-[#475569] text-sm sm:text-base leading-relaxed mb-6">
                Tim teknisi Rootera Plumbing (PT Jawa Jaya Group) siap bertugas 24 jam menangani saluran pipa mampet dan pembersihan gutter di cabang Jabodetabek, Semarang–Demak, Provinsi Lampung (15 kota/kab), Palembang Raya, serta proyek terjadwal di seluruh Pulau Jawa.
            </p>

            <div class="flex flex-wrap gap-2.5">
                <span class="inline-flex items-center bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] text-xs font-semibold px-3.5 py-2 rounded-lg">
                    Respon Admin &lt; 15 Menit
                </span>
                <span class="inline-flex items-center bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] text-xs font-semibold px-3.5 py-2 rounded-lg">
                    Siaga 24 Jam Nonstop
                </span>
                <span class="inline-flex items-center bg-[#F8FAFC] text-[#059669] border border-emerald-200 text-xs font-semibold px-3.5 py-2 rounded-lg">
                    Konsultasi &amp; Estimasi Gratis
                </span>
            </div>
        </div>
    </div>
</section>

<section class="py-12 sm:py-16 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
        <div class="mb-8 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-xs sm:text-sm font-semibold flex items-center justify-between" role="alert">
            <span>{{ session('success') }}</span>
            <span class="text-xs text-[#059669] bg-white px-2.5 py-1 rounded border border-emerald-200 font-mono">Tersimpan</span>
        </div>
        @endif

        {{-- 2. SPLIT CARD: KONTAK RESMI & FORMULIR --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-16">
            {{-- Sisi Kiri: Informasi Resmi --}}
            <div class="lg:col-span-5 bg-[#0F172A] text-white rounded-xl p-6 sm:p-8 space-y-6">
                <div>
                    <p class="text-emerald-400 font-bold text-xs uppercase tracking-wider mb-1">Informasi Resmi</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-white">Kantor Pusat &amp; Call Center</h2>
                    <p class="text-slate-300 text-xs sm:text-sm mt-1">Layanan pelanggan aktif 24 jam untuk konsultasi teknis maupun penjadwalan kedatangan teknisi.</p>
                </div>

                <div class="space-y-3">
                    <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin konsultasi penanganan pipa mampet') }}"
                       target="_blank" rel="noopener"
                       class="block p-4 bg-slate-800/80 hover:bg-slate-800 rounded-xl border border-slate-700 transition-colors">
                        <span class="text-[11px] font-bold text-slate-400 block uppercase">WhatsApp &amp; Telepon Hotline 24 Jam</span>
                        <span class="text-sm font-bold text-emerald-400 mt-0.5 block">+62 813-8540-4000</span>
                    </a>

                    <div class="p-4 bg-slate-800/80 rounded-xl border border-slate-700">
                        <span class="text-[11px] font-bold text-slate-400 block uppercase">Email Resmi</span>
                        <a href="mailto:info@rooteraplumbing.id" class="text-sm font-bold text-white hover:text-emerald-400 transition-colors mt-0.5 inline-block">info@rooteraplumbing.id</a>
                    </div>

                    <a href="https://www.instagram.com/rootera_plumbing/" target="_blank" rel="noopener noreferrer" class="block p-4 bg-slate-800/80 hover:bg-slate-800 rounded-xl border border-slate-700 transition-colors">
                        <span class="text-[11px] font-bold text-slate-400 block uppercase">Instagram Resmi</span>
                        <span class="text-sm font-bold text-white mt-0.5 block">@rootera_plumbing</span>
                    </a>

                    <div class="p-4 bg-slate-800/80 rounded-xl border border-slate-700">
                        <span class="text-[11px] font-bold text-slate-400 block uppercase">Kantor Pusat &amp; Workshop HQ</span>
                        <p class="text-xs sm:text-sm text-slate-200 leading-relaxed mt-0.5">
                            Gg. Mawar No.6B.1, RT.7/RW.1, Cijantung, Kec. Ps. Rebo, Kota Jakarta Timur, DKI Jakarta 13770
                        </p>
                    </div>

                    <div class="p-4 bg-slate-800/80 rounded-xl border border-slate-700">
                        <span class="text-[11px] font-bold text-slate-400 block uppercase">Jam Operasional Teknisi</span>
                        <span class="text-xs sm:text-sm font-bold text-emerald-400 mt-0.5 block">Buka 24 Jam Nonstop (Senin &ndash; Minggu)</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800 grid grid-cols-3 gap-2 text-center">
                    <div class="p-2.5 bg-slate-900 rounded-lg border border-slate-800">
                        <span class="block text-xs font-bold text-emerald-400">Garansi 30H</span>
                        <span class="text-[10px] text-slate-400">Pelancaran</span>
                    </div>
                    <div class="p-2.5 bg-slate-900 rounded-lg border border-slate-800">
                        <span class="block text-xs font-bold text-white">No Bongkar</span>
                        <span class="text-[10px] text-slate-400">Mesin Ridgid</span>
                    </div>
                    <div class="p-2.5 bg-slate-900 rounded-lg border border-slate-800">
                        <span class="block text-xs font-bold text-white">SOP K3</span>
                        <span class="text-[10px] text-slate-400">Teknisi Resmi</span>
                    </div>
                </div>
            </div>

            {{-- Sisi Kanan: Formulir Pemesanan --}}
            <div class="lg:col-span-7 bg-[#FFFFFF] rounded-xl p-6 sm:p-8 border border-[#E2E8F0] space-y-6">
                <div>
                    <p class="text-[#059669] font-bold text-xs uppercase tracking-wider mb-1">Formulir Pesanan</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">Kirim Pesan &amp; Jadwal Penanganan</h2>
                    <p class="text-[#475569] text-xs sm:text-sm mt-1">Isi formulir berikut, data langsung masuk ke tim dispatch Rootera Plumbing.</p>
                </div>

                <form action="{{ route('kontak.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="website_url_hp" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-1.5 block">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" required value="{{ old('name') }}" placeholder="Bapak / Ibu ..." class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] rounded-lg px-4 py-3 text-xs font-medium text-[#0F172A] min-h-[44px]">
                            @error('name')<span class="text-rose-600 text-[11px] font-semibold mt-1 block">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label for="phone" class="text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-1.5 block">
                                Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                            </label>
                            <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}" placeholder="0812-xxxx-xxxx" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] rounded-lg px-4 py-3 text-xs font-medium text-[#0F172A] min-h-[44px]">
                            @error('phone')<span class="text-rose-600 text-[11px] font-semibold mt-1 block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-1.5 block">
                            Alamat Email (Opsional)
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="email@properti.com" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] rounded-lg px-4 py-3 text-xs font-medium text-[#0F172A] min-h-[44px]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="service_type" class="text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-1.5 block">
                                Pilihan Jenis Layanan
                            </label>
                            <select id="service_type" name="service_type" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] rounded-lg px-4 py-3 text-xs font-semibold text-[#0F172A] min-h-[44px]">
                                <option value="">&mdash; Pilih Layanan &mdash;</option>
                                @if(isset($serviceCategories) && $serviceCategories->isNotEmpty())
                                    @foreach($serviceCategories as $srv)
                                        <option value="{{ $srv->name }}" {{ old('service_type') == $srv->name ? 'selected' : '' }}>{{ $srv->name }}</option>
                                    @endforeach
                                @else
                                    <option value="Pelancaran Wastafel Dapur" {{ old('service_type') == 'Pelancaran Wastafel Dapur' ? 'selected' : '' }}>Pelancaran Wastafel Dapur Mampet</option>
                                    <option value="Pelancaran Floor Drain" {{ old('service_type') == 'Pelancaran Floor Drain' ? 'selected' : '' }}>Pelancaran Floor Drain Kamar Mandi</option>
                                    <option value="Pelancaran Kloset & WC" {{ old('service_type') == 'Pelancaran Kloset & WC' ? 'selected' : '' }}>Pelancaran Kloset &amp; WC Mampet</option>
                                    <option value="Hydro Jetting Industri" {{ old('service_type') == 'Hydro Jetting Industri' ? 'selected' : '' }}>Hydro Jetting Industri &amp; Restoran</option>
                                    <option value="Inspeksi CCTV Kamera Pipa" {{ old('service_type') == 'Inspeksi CCTV Kamera Pipa' ? 'selected' : '' }}>Inspeksi CCTV Kamera Pipa</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label for="area" class="text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-1.5 block">
                                Kota / Lokasi Target
                            </label>
                            <select id="area" name="area" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] rounded-lg px-4 py-3 text-xs font-semibold text-[#0F172A] min-h-[44px]">
                                <option value="">&mdash; Pilih Kota &mdash;</option>
                                @if(isset($cities) && $cities->isNotEmpty())
                                    @foreach($cities as $city)
                                        <option value="{{ $city->name }}" {{ old('area') == $city->name ? 'selected' : '' }}>{{ $city->name }}</option>
                                    @endforeach
                                @else
                                    <option value="Jakarta" {{ old('area') == 'Jakarta' ? 'selected' : '' }}>Jakarta (Selatan/Timur/Pusat/Barat/Utara)</option>
                                    <option value="Bogor" {{ old('area') == 'Bogor' ? 'selected' : '' }}>Bogor &amp; Depok</option>
                                    <option value="Tangerang" {{ old('area') == 'Tangerang' ? 'selected' : '' }}>Tangerang &amp; BSD</option>
                                    <option value="Bekasi" {{ old('area') == 'Bekasi' ? 'selected' : '' }}>Bekasi &amp; Cikarang</option>
                                    <option value="Bandung" {{ old('area') == 'Bandung' ? 'selected' : '' }}>Bandung &amp; Cimahi</option>
                                    <option value="Semarang" {{ old('area') == 'Semarang' ? 'selected' : '' }}>Semarang &amp; Demak</option>
                                    <option value="Yogyakarta" {{ old('area') == 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta &amp; Solo</option>
                                    <option value="Surabaya" {{ old('area') == 'Surabaya' ? 'selected' : '' }}>Surabaya &amp; Jawa Timur</option>
                                    <option value="Lampung" {{ old('area') == 'Lampung' ? 'selected' : '' }}>Provinsi Lampung (15 Kota/Kab)</option>
                                    <option value="Palembang" {{ old('area') == 'Palembang' ? 'selected' : '' }}>Palembang &amp; Sumsel</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="message" class="text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-1.5 block">
                            Pesan / Deskripsi Kendala Pipa <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="message" name="message" required rows="4" placeholder="Contoh: Wastafel dapur mampet berlemak di area Cibubur, air meluap sejak kemarin." class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] rounded-lg p-3 text-xs text-[#0F172A] leading-relaxed">{{ old('message') }}</textarea>
                        @error('message')<span class="text-rose-600 text-[11px] font-semibold mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <div class="pt-2 space-y-3">
                        <button type="submit" class="w-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-semibold text-xs sm:text-sm py-3.5 px-6 rounded-lg transition-colors min-h-[44px]">
                            <span>Kirim Pesanan &amp; Jadwalkan Teknisi</span>
                        </button>

                        <div class="text-center">
                            <span class="text-[11px] text-[#475569] font-medium">&mdash; atau pesan langsung via WhatsApp &mdash;</span>
                        </div>

                        <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Rootera Plumbing, saya ingin panggil teknisi untuk penanganan pipa mampet') }}"
                           target="_blank" rel="noopener"
                           class="w-full bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs sm:text-sm py-3.5 px-6 rounded-lg transition-colors flex items-center justify-center min-h-[44px]">
                            <span>Chat Langsung via WhatsApp (+62 813-8540-4000)</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- 3. PETA WORKSHOP & JANGKAUAN CABANG --}}
        <div>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-4">
                <div>
                    <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Lokasi Kantor Pusat (HQ)</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">Peta Navigasi Workshop Rootera</h2>
                </div>

                <a href="https://maps.app.goo.gl/gDmjvDa9RYJ66MvR8" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-xs font-semibold text-[#0F172A] hover:text-[#059669] bg-[#FFFFFF] px-4 py-2.5 rounded-lg transition-colors border border-[#E2E8F0] shrink-0">
                    <span>Buka Petunjuk Google Maps (HQ Cijantung) &rarr;</span>
                </a>
            </div>

            <div class="rounded-xl border border-[#E2E8F0] overflow-hidden bg-[#FFFFFF]">
                <x-google-map-embed />
            </div>

            <div class="mt-8 p-6 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                <h3 class="font-['Plus_Jakarta_Sans',sans-serif] font-bold text-[#0F172A] text-sm mb-3">
                    Jaringan Cabang Siaga Harian &amp; Operasional PT Jawa Jaya Group:
                </h3>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Jakarta Selatan</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Jakarta Timur (HQ)</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Jakarta Barat</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Jakarta Utara</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Jakarta Pusat</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Bogor &amp; Depok</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Tangerang &amp; BSD</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Bekasi &amp; Cikarang</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Semarang &amp; Demak</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Provinsi Lampung (15 Kota/Kab)</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] rounded-lg text-xs font-medium">Palembang &amp; Sumsel</span>
                    <span class="px-3 py-1 bg-[#F8FAFC] text-[#059669] border border-emerald-200 rounded-lg text-xs font-semibold">Operasional Proyek Seluruh Pulau Jawa</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
