@extends('layouts.app')

@section('meta_title', 'Layanan Pipa Mampet dengan Faktur Pajak PPN 11% | Rootera B2B')
@section('meta_description', 'Jasa pelancaran pipa mampet berbadan hukum resmi PT Jawa Jaya Group dengan e-Faktur Pajak PPN 11% untuk kebutuhan korporat, resto, hotel, dan properti.')
@section('meta_keywords', 'jasa pipa mampet faktur pajak, plumbing berbadan hukum, invoice pipa b2b, sertifikat faktur ppn sanitasi')
@section('canonical', url('/layanan-b2b/faktur-pajak'))

@section('schema-markup')
<?php
$schemaData = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'ContactPage',
            '@id' => url('/layanan-b2b/faktur-pajak') . '#contactpage',
            'url' => url('/layanan-b2b/faktur-pajak'),
            'name' => 'Layanan Pipa Mampet dengan Faktur Pajak PPN 11% | Rootera B2B',
            'description' => 'Jasa pelancaran pipa mampet berbadan hukum resmi PT Jawa Jaya Group dengan e-Faktur Pajak PPN 11%.',
            'breadcrumb' => [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Layanan B2B', 'item' => url('/layanan-b2b-komersial')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Permintaan Faktur Pajak', 'item' => url('/layanan-b2b/faktur-pajak')],
                ],
            ],
        ],
        [
            '@type' => 'FinancialService',
            '@id' => url('/layanan-b2b/faktur-pajak') . '#financialService',
            'name' => 'Layanan e-Faktur Pajak PPN 11% Rootera Plumbing (PT Jawa Jaya Group)',
            'description' => 'Layanan administrasi perpajakan PPN dan e-Faktur resmi PT Jawa Jaya Group untuk klien korporasi.',
            'provider' => [
                '@type' => 'Organization',
                'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
                'url' => url('/'),
            ],
        ],
    ],
];
?>
<script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
{{-- 1. HERO HEADER --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#475569] mb-5 font-medium" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#059669] transition-colors">Beranda</a>
            <span class="text-[#94A3B8]">/</span>
            <a href="{{ route('b2b.index') }}" class="hover:text-[#059669] transition-colors">Layanan B2B</a>
            <span class="text-[#94A3B8]">/</span>
            <span class="text-[#0F172A] font-semibold">Permintaan Faktur Pajak</span>
        </nav>

        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Portal Finance &amp; e-Faktur B2B &mdash; PT Jawa Jaya Group
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-[#0F172A] leading-[1.15] mb-4">
                Permintaan Faktur Pajak PPN 11% &amp; e-Faktur
            </h1>
            <p class="text-[#475569] text-sm sm:text-base leading-relaxed">
                Layanan pengajuan dokumen perpajakan resmi untuk klien korporasi, restoran, hotel, mall, dan pabrik di bawah naungan resmi <strong>PT Jawa Jaya Group (PT J&amp;J Group)</strong>.
            </p>
        </div>
    </div>
</section>

<section class="py-12 sm:py-16 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl text-sm font-semibold">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            {{-- Left Column --}}
            <div class="lg:col-span-5 space-y-5">
                <div>
                    <p class="text-[#059669] font-bold text-xs tracking-wider uppercase">Persyaratan Administrasi</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-bold text-[#0F172A] mt-1 mb-3">
                        Checklist Data Dokumen Faktur Pajak
                    </h2>
                    <p class="text-[#475569] text-xs sm:text-sm leading-relaxed">
                        Untuk memproses penerbitan e-Faktur PPN 11% sesuai ketentuan Direktorat Jenderal Pajak (DJP), lengkapi data perusahaan berikut:
                    </p>
                </div>

                <div class="space-y-3">
                    <div class="p-4 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                        <h3 class="font-bold text-[#0F172A] text-sm">Nama Resmi Perusahaan (Sesuai SPPKP)</h3>
                        <p class="text-xs text-[#475569] mt-0.5">Nama badan usaha PT, CV, atau Yayasan yang terdaftar pada dokumen pajak.</p>
                    </div>
                    <div class="p-4 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                        <h3 class="font-bold text-[#0F172A] text-sm">Nomor NPWP 15/16 Digit</h3>
                        <p class="text-xs text-[#475569] mt-0.5">Nomor Induk Wajib Pajak entitas perusahaan yang masih aktif.</p>
                    </div>
                    <div class="p-4 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                        <h3 class="font-bold text-[#0F172A] text-sm">Alamat Domisili Pajak (KOP Perusahaan)</h3>
                        <p class="text-xs text-[#475569] mt-0.5">Alamat lengkap terdaftar pada SKT atau SPPKP perusahaan Anda.</p>
                    </div>
                    <div class="p-4 bg-[#FFFFFF] rounded-xl border border-[#E2E8F0]">
                        <h3 class="font-bold text-[#0F172A] text-sm">Email Tim Finance &amp; Kontak WhatsApp</h3>
                        <p class="text-xs text-[#475569] mt-0.5">Alamat email tujuan untuk pengiriman berkas PDF e-Faktur dan lampiran BAST.</p>
                    </div>
                </div>

                <div class="p-5 bg-[#FFFFFF] rounded-xl border border-[#059669] text-xs text-[#0F172A] space-y-1.5">
                    <div class="font-bold text-sm text-[#059669]">SLA Pengiriman e-Faktur</div>
                    <p class="leading-relaxed text-[#475569]">
                        e-Faktur PPN diproses tim Accounting PT Jawa Jaya Group dalam <strong>1x24 jam kerja</strong> setelah pelunasan invoice pekerjaan selesai diterima.
                    </p>
                </div>
            </div>

            {{-- Right Column: Form --}}
            <div class="lg:col-span-7">
                <div class="bg-[#FFFFFF] p-6 sm:p-8 rounded-xl border border-[#E2E8F0]">
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl font-bold text-[#0F172A] mb-1">
                        Formulir Pengajuan Faktur Pajak
                    </h2>
                    <p class="text-xs sm:text-sm text-[#475569] mb-6">Isi rincian berikut untuk pengiriman dokumen e-Faktur ke tim finance Anda.</p>

                    <form action="{{ route('b2b.faktur-pajak.submit') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="company_name" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1">Nama Perusahaan (Sesuai NPWP) *</label>
                            <input type="text" id="company_name" name="company_name" required placeholder="PT. Contoh Maju Bersama"
                                   class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm min-h-[44px]">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="npwp_number" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1">Nomor NPWP *</label>
                                <input type="text" id="npwp_number" name="npwp_number" required placeholder="01.234.567.8-901.000"
                                       class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm min-h-[44px]">
                            </div>
                            <div>
                                <label for="invoice_no" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1">No. Order / Invoice (Opsional)</label>
                                <input type="text" id="invoice_no" name="invoice_no" placeholder="INV-ROOT-2026-XXXX"
                                       class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm min-h-[44px]">
                            </div>
                        </div>

                        <div>
                            <label for="tax_address" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1">Alamat Domisili Pajak *</label>
                            <textarea id="tax_address" name="tax_address" required rows="3" placeholder="Jl. Sudirman No. 12, Jakarta Pusat"
                                      class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm"></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="finance_email" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1">Email Tim Finance *</label>
                                <input type="email" id="finance_email" name="finance_email" required placeholder="finance@perusahaan.com"
                                       class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm min-h-[44px]">
                            </div>
                            <div>
                                <label for="phone" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1">No. Telp / WhatsApp *</label>
                                <input type="text" id="phone" name="phone" required placeholder="081234567890"
                                       class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm min-h-[44px]">
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-3.5 px-6 bg-[#059669] hover:bg-[#047857] text-white font-semibold rounded-lg transition-colors text-sm min-h-[44px]">
                                Kirim Permintaan Faktur Pajak
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Direct Finance Contact Banner --}}
<section class="py-12 bg-[#0F172A] text-white text-center">
    <div class="max-w-3xl mx-auto px-4">
        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-bold mb-3">
            Butuh Bantuan Langsung dari Tim Finance Rootera?
        </h2>
        <p class="text-slate-300 mb-6 text-sm sm:text-base">
            Hubungi tim accounting PT Jawa Jaya Group melalui email resmi atau WhatsApp hotline B2B.
        </p>
        <div class="flex flex-wrap justify-center gap-3 text-sm font-semibold">
            <a href="mailto:info@rooteraplumbing.id" class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white rounded-lg border border-slate-700 transition-colors">
                Email: info@rooteraplumbing.id
            </a>
            <a href="https://wa.me/6281385404000?text={{ urlencode('Halo Tim Finance Rootera (PT Jawa Jaya Group), saya ingin menanyakan Faktur Pajak PPN') }}"
               target="_blank" rel="noopener"
               class="px-6 py-3 bg-[#059669] hover:bg-[#047857] text-white rounded-lg transition-colors">
                WhatsApp Finance Hotline 24 Jam
            </a>
        </div>
    </div>
</section>
@endsection
