@extends('layouts.app')

@section('meta_title', 'Syarat & Ketentuan Layanan | Rootera Plumbing (PT Jawa Jaya Group)')
@section('meta_description', 'Syarat dan ketentuan operasional layanan pelancaran saluran pipa & drainase mampet tanpa bongkar Rootera Plumbing di bawah PT Jawa Jaya Group.')
@section('meta_keywords', 'syarat ketentuan rootera plumbing, terms of service pelancaran pipa, garansi tuntas 30 hari, regulasi jasa pipa mampet')
@section('canonical', url('/terms-of-service'))

@section('schema-markup')
@php
$schemaData = [
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => 'Syarat & Ketentuan Layanan | Rootera Plumbing (PT Jawa Jaya Group)',
    'description' => 'Syarat dan ketentuan operasional layanan pelancaran saluran pipa & drainase mampet tanpa bongkar Rootera Plumbing di bawah PT Jawa Jaya Group.',
    'url' => url('/terms-of-service'),
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
        'logo' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp')
    ],
    'breadcrumb' => [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Terms of Service', 'item' => url('/terms-of-service')]
        ]
    ]
];
@endphp
<script type="application/ld+json">
{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
<div class="bg-slate-50 text-slate-900 py-12 sm:py-14 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex justify-center items-center gap-2 text-xs sm:text-sm text-slate-500 mb-5 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-emerald-700 transition-colors">Beranda</a>
            <span class="text-slate-400">/</span>
            <span class="text-emerald-700 font-semibold">Terms of Service</span>
        </nav>

        <div class="text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 mb-4">
                Regulasi &amp; Syarat Operasional
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">
                Terms of Service <span class="text-emerald-700">(Ketentuan Layanan)</span>
            </h1>
            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                Syarat dan ketentuan operasional pengerjaan jasa pelancaran pipa &amp; drainase mampet Rootera Plumbing (PT Jawa Jaya Group).
            </p>
        </div>
    </div>
</div>

<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 text-slate-700 text-sm leading-relaxed">

        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200">
            <p class="font-medium text-slate-800">
                Selamat datang di situs resmi <strong>Rootera Plumbing</strong> (divisi teknikal sanitasi &amp; perpipaan di bawah naungan <strong>PT Jawa Jaya Group / J&amp;J Group</strong>). Dengan mengakses, memesan, atau menggunakan layanan kami, Anda dianggap telah membaca, memahami, dan menyetujui seluruh Ketentuan Layanan di bawah ini.
            </p>
        </div>

        <div>
            <h2 class="text-xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">1. Cakupan Layanan &amp; Metode Pengerjaan</h2>
            <p class="mb-3">Rootera Plumbing menyediakan jasa perbaikan dan pelancaran saluran pipa serta drainase mampet (wastafel, kloset/WC, floor drain kamar mandi, got/gutter pembuangan, serta riser vertikal) menggunakan metode mekanis non-destruktif tanpa bongkar keramik/dinding — seperti mesin kabel spiral baja RIDGID dan Hydro-Jetting bertekanan tinggi. <strong>Rootera Plumbing bukan layanan sedot WC / kuras septic tank.</strong></p>
            <p>Untuk wilayah cabang aktif tertentu, tersedia pula layanan diagnostik inspeksi kamera CCTV pipa guna memetakan kondisi dan titik masalah jaringan pipa. Seluruh pengerjaan dilakukan oleh teknisi resmi dengan standar K3 dan tanpa penggunaan bahan kimia korosif soda api.</p>
        </div>

        <div>
            <h2 class="text-xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">2. Prosedur Pemesanan (Booking) &amp; Estimasi Harga</h2>
            <ul class="list-disc pl-5 space-y-2">
                <li>Pemesanan jasa dilakukan melalui Customer Service resmi via telepon atau WhatsApp ke nomor <strong>+62 813-8540-4000</strong>.</li>
                <li>Estimasi harga pengerjaan disampaikan secara transparan sebelum teknisi meluncur atau saat inspeksi awal di lokasi.</li>
                <li>Untuk layanan pelancaran saluran mampet, Rootera menerapkan skema <strong>Tuntas Baru Bayar (No Result No Pay)</strong> sesuai kesepakatan inspeksi lokasi.</li>
            </ul>
        </div>

        <div>
            <h2 class="text-xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">3. Ketentuan Pembayaran &amp; Invoice Digital</h2>
            <ul class="list-disc pl-5 space-y-2">
                <li>Pembayaran dapat dilakukan secara tunai kepada teknisi di lokasi atau transfer bank resmi atas nama PT Jawa Jaya Group yang terkonfirmasi oleh CS.</li>
                <li>Setiap transaksi yang tuntas akan diterbitkan <strong>Digital Invoice resmi Rootera</strong> yang dikirimkan ke nomor WhatsApp terdaftar.</li>
                <li>Untuk klien B2B/Korporat, permintaan Faktur Pajak PPN 11% dapat diajukan dengan melampirkan NPWP &amp; SPPKP perusahaan.</li>
            </ul>
        </div>

        <div>
            <h2 class="text-xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">4. Ketentuan Garansi Pelancaran Saluran 30 Hari</h2>
            <ul class="list-disc pl-5 space-y-2">
                <li>Pekerjaan pelancaran saluran pipa mampet dilindungi garansi resmi hingga <strong>30 hari kalender</strong> sejak tanggal pengerjaan selesai.</li>
                <li>Klaim garansi berlaku apabila saluran yang dikerjakan mengalami mampet kembali pada titik jalur pipa yang sama.</li>
                <li>Garansi tidak berlaku jika penyumbatan disebabkan oleh kerusakan fisik struktur bangunan/pipa pecah/ambles atau benda asing keras baru yang masuk pasca pengerjaan.</li>
                <li><strong>Pengecualian Inspeksi Kamera CCTV Pipa:</strong> Layanan inspeksi kamera CCTV pipa merupakan jasa diagnostik visual (penelusuran &amp; perekaman kondisi dalam pipa) sehingga tidak mencakup garansi pelancaran atau pengerjaan ulang.</li>
                <li>Klaim garansi diajukan melalui CS WhatsApp dengan menyebutkan nomor terdaftar atau invoice transaksi.</li>
            </ul>
        </div>

        <div>
            <h2 class="text-xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">5. Pembatalan Order (Cancellation Policy)</h2>
            <p>Pelanggan berhak melakukan pembatalan order pemesanan tanpa denda dengan mengonfirmasikan kepada CS minimal 1 jam sebelum jadwal armada teknisi berangkat ke lokasi.</p>
        </div>

        <div>
            <h2 class="text-xl font-extrabold text-slate-900 mb-3 font-['Plus_Jakarta_Sans',sans-serif]">6. Kontak Resmi &amp; Penanganan Keluhan</h2>
            <p class="mb-2">Jika Anda memiliki pertanyaan atau keluhan mengenai Ketentuan Layanan ini, silakan hubungi pusat bantuan kami:</p>
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs sm:text-sm space-y-1.5 font-medium text-slate-800">
                <div><strong>Rootera Plumbing (PT Jawa Jaya Group)</strong></div>
                <div>Alamat HQ: Gg. Mawar No.6B.1, RT.7/RW.1, Cijantung, Pasar Rebo, Jakarta Timur 13770</div>
                <div>WhatsApp CS 24 Jam: <a href="tel:+6281385404000" class="text-emerald-700 hover:underline">+62 813-8540-4000</a></div>
                <div>Email: <a href="mailto:info@rooteraplumbing.id" class="text-emerald-700 hover:underline">info@rooteraplumbing.id</a></div>
            </div>
        </div>

    </div>
</section>
@endsection
