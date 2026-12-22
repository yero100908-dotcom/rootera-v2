@extends('layouts.app')

@section('meta_title', $seo['title'] ?? 'Pengajuan Kontrak Maintenance Plumbing B2B | Rootera Plumbing')
@section('meta_description', $seo['description'] ?? 'Formulir pengajuan Perjanjian Kerja Sama (PKS) dan kontrak maintenance saluran pipa berkala untuk properti bisnis di bawah PT Jawa Jaya Group.')

@section('content')
{{-- 1. HERO HEADER --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-12 sm:pt-14 sm:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-3">
                Perjanjian Kerja Sama (PKS) &amp; Corporate Retainer &mdash; PT Jawa Jaya Group
            </p>
            <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] leading-[1.15] tracking-tight mb-4">
                Pengajuan Kontrak Maintenance Plumbing {{ $sector->sector_name }}
            </h1>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                Dapatkan jadwal preventive maintenance saluran pipa dan grease trap tanpa bongkar keramik, SLA tanggap darurat 24 jam, serta Faktur Pajak Resmi PPN 11% dari PT Jawa Jaya Group (J&amp;J Group).
            </p>
        </div>
    </div>
</section>

{{-- 2. MAIN FORM & BENEFITS GRID --}}
<section class="py-12 sm:py-16 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

            {{-- Form Column --}}
            <div class="lg:col-span-7 bg-[#FFFFFF] rounded-xl p-6 sm:p-8 border border-[#E2E8F0]">
                <div class="mb-6 pb-4 border-b border-[#E2E8F0]">
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">Formulir Penawaran Kontrak B2B</h2>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1">Lengkapi data berikut untuk pencatatan sistem dan penjadwalan survey lokasi.</p>
                </div>

                <form id="b2bContractForm" onsubmit="handleB2bSubmit(event)" class="space-y-4">
                    @csrf
                    <input type="hidden" id="b2b_sector_name" value="{{ $sector->sector_name }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="company_name" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1.5">Nama Perusahaan / Instansi <span class="text-red-500">*</span></label>
                            <input type="text" id="company_name" required placeholder="PT / CV / Nama Usaha" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm text-[#0F172A] bg-[#F8FAFC] min-h-[44px]">
                        </div>
                        <div>
                            <label for="property_category" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1.5">Sektor / Jenis Properti <span class="text-red-500">*</span></label>
                            <select id="property_category" required class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm text-[#0F172A] bg-[#F8FAFC] min-h-[44px]">
                                <option value="{{ $sector->sector_name }}" selected>{{ $sector->sector_name }}</option>
                                <option value="Restoran / Cafe / Cloud Kitchen">Restoran / Cafe / Cloud Kitchen</option>
                                <option value="Hotel / Apartemen / Kos Eksklusif">Hotel / Apartemen / Kos Eksklusif</option>
                                <option value="Rumah Sakit / Klinik Medis">Rumah Sakit / Klinik Medis</option>
                                <option value="Pabrik / Manufaktur / Pergudangan">Pabrik / Manufaktur / Pergudangan</option>
                                <option value="Gedung Perkantoran / Coworking">Gedung Perkantoran / Coworking</option>
                                <option value="Instansi Pemerintah / Kampus">Instansi Pemerintah / Kampus</option>
                                <option value="Mall / Shopping Center / Food Court">Mall / Shopping Center / Food Court</option>
                                <option value="Kawasan Ruko / Kompleks Bisnis">Kawasan Ruko / Kompleks Bisnis</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="pic_name" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1.5">Nama PIC / Jabatan <span class="text-red-500">*</span></label>
                            <input type="text" id="pic_name" required placeholder="Nama Penanggung Jawab / GA / Purchasing" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm text-[#0F172A] bg-[#F8FAFC] min-h-[44px]">
                        </div>
                        <div>
                            <label for="pic_phone" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1.5">Nomor WhatsApp PIC <span class="text-red-500">*</span></label>
                            <input type="tel" id="pic_phone" required placeholder="081234567890" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm text-[#0F172A] bg-[#F8FAFC] min-h-[44px]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="outlets_count" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1.5">Estimasi Titik Saluran / Panjang Pipa <span class="text-red-500">*</span></label>
                            <select id="outlets_count" required class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm text-[#0F172A] bg-[#F8FAFC] min-h-[44px]">
                                <option value="1 - 5 Titik Saluran">1 - 5 Titik Saluran</option>
                                <option value="6 - 15 Titik Saluran">6 - 15 Titik Saluran</option>
                                <option value="16 - 50 Titik Saluran">16 - 50 Titik Saluran</option>
                                <option value="50+ Titik (Kawasan / Gedung Jumbo)">50+ Titik (Kawasan / Gedung Jumbo)</option>
                            </select>
                        </div>
                        <div>
                            <label for="contract_package" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1.5">Pilihan Skema Maintenance <span class="text-red-500">*</span></label>
                            <select id="contract_package" required class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm text-[#0F172A] bg-[#F8FAFC] min-h-[44px]">
                                <option value="Kontrak Routine Bulanan (Monthly SLA)">Kontrak Routine Bulanan (Monthly SLA)</option>
                                <option value="Kontrak Per Tiga Bulan (Quarterly Deep Flushing)">Kontrak Per Tiga Bulan (Quarterly Deep Flushing)</option>
                                <option value="Kontrak Tahunan (Annual Corporate SLA Retainer)">Kontrak Tahunan (Annual Corporate SLA Retainer)</option>
                                <option value="Insidental Emergency Call (Panggilan Sewaktu-waktu)">Insidental Emergency Call (Panggilan Sewaktu-waktu)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="building_address" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1.5">Alamat Lengkap Operasional Gedung <span class="text-red-500">*</span></label>
                        <input type="text" id="building_address" required placeholder="Kota & Alamat Lengkap Lokasi Properti" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm text-[#0F172A] bg-[#F8FAFC] min-h-[44px]">
                    </div>

                    <div>
                        <label for="additional_notes" class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-1.5">Catatan Keluhan &amp; Spesifikasi Tambahan</label>
                        <textarea id="additional_notes" rows="3" placeholder="Jelaskan kondisi jalur pipa, grease trap, atau jadwal survey yang diinginkan..." class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] text-sm text-[#0F172A] bg-[#F8FAFC]"></textarea>
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="w-full bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm py-3.5 px-6 rounded-lg transition-colors flex items-center justify-center min-h-[44px]">
                            <span>Kirim Penawaran via WhatsApp Dispatcher</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Summary Column --}}
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-[#0F172A] rounded-xl p-6 sm:p-8 text-white">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-2">Legalitas Kemitraan</p>
                    <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl font-bold text-white mb-2">
                        Jaminan Kemitraan Resmi PT Jawa Jaya Group
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-6">
                        Pengadaan jasa pembersihan saluran pipa dan perawatan gutter dengan legalitas badan hukum resmi PT Jawa Jaya Group (PT J&amp;J Group).
                    </p>

                    <div class="space-y-3.5 border-t border-slate-800 pt-5 text-xs sm:text-sm">
                        <div>
                            <strong class="text-white block">Faktur Pajak PPN 11% Resmi</strong>
                            <p class="text-slate-300 text-xs mt-0.5">Penerbitan Invoice B2B, e-Faktur PPN, dan dokumen BAST lengkap.</p>
                        </div>
                        <div>
                            <strong class="text-white block">SLA Prioritas Response 24 Jam</strong>
                            <p class="text-slate-300 text-xs mt-0.5">Tim teknisi siap datang termasuk shift malam agar tidak mengganggu jam operasional.</p>
                        </div>
                        <div>
                            <strong class="text-white block">Standar K3 &amp; Bebas Bahan Kimia</strong>
                            <p class="text-slate-300 text-xs mt-0.5">Metode rotasi spiral RIDGID dan hydro-jetting presisi tanpa merusak pipa gedung.</p>
                        </div>
                        <div>
                            <strong class="text-white block">Survey Lokasi &amp; Audit Jalur Pipa</strong>
                            <p class="text-slate-300 text-xs mt-0.5">Pemetaan titik rawan sumbatan sebelum kontrak berkala disepakati.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-[#FFFFFF] rounded-xl p-6 border border-[#E2E8F0]">
                    <div class="text-[#475569] text-xs uppercase font-bold tracking-wider mb-1">Corporate Account Manager</div>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A] mb-3">Butuh Konsultasi Langsung?</h3>
                    <a href="https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text={{ urlencode('Halo Rootera Corporate Manager, kami dari perusahaan mau konsultasi kontrak maintenance plumbing ' . $sector->sector_name) }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center bg-[#0F172A] hover:bg-[#059669] text-white text-xs sm:text-sm font-semibold py-3 px-5 rounded-lg transition-colors w-full min-h-[44px]">
                        <span>Hubungi B2B Account Manager (24 Jam)</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
async function handleB2bSubmit(e) {
    e.preventDefault();

    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';

    const company = document.getElementById('company_name').value.trim();
    const category = document.getElementById('property_category').value.trim();
    const pic = document.getElementById('pic_name').value.trim();
    const rawPhone = document.getElementById('pic_phone').value.trim();
    const cleanPhone = rawPhone.replace(/[\s\-().]/g, '');
    const outlets = document.getElementById('outlets_count').value.trim();
    const pkg = document.getElementById('contract_package').value.trim();
    const address = document.getElementById('building_address').value.trim();
    const notes = document.getElementById('additional_notes').value.trim();
    const csrfInput = form.querySelector('input[name="_token"]');

    const message = `*PENGAJUAN KONTRAK MAINTENANCE B2B ROOTERA*\n\n` +
                    `• *Perusahaan/Instansi*: ${company}\n` +
                    `• *Sektor/Properti*: ${category}\n` +
                    `• *PIC/Jabatan*: ${pic}\n` +
                    `• *No. WA PIC*: ${rawPhone}\n` +
                    `• *Jumlah Titik*: ${outlets}\n` +
                    `• *Pilihan Skema*: ${pkg}\n` +
                    `• *Alamat Gedung*: ${address}\n` +
                    (notes ? `• *Catatan Spesifikasi*: ${notes}\n\n` : `\n`) +
                    `Mohon dapat dikirimkan Surat Penawaran Resmi & Jadwal Survey Lokasi. Terima kasih.`;

    const waUrl = `https://wa.me/{{ config('rootera.whatsapp_number', '6281385404000') }}?text=${encodeURIComponent(message)}`;
    const waWindow = window.open('about:blank', '_blank');

    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>Menyimpan &amp; Membuka WhatsApp...</span>';
    }

    try {
        await fetch('{{ route("kontak.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfInput ? csrfInput.value : ''
            },
            body: JSON.stringify({
                name: `${pic} (${company})`.slice(0, 100),
                phone: cleanPhone,
                service_type: `B2B: ${category}`.slice(0, 100),
                area: address.slice(0, 100),
                message: `Skema: ${pkg} | Titik: ${outlets}` + (notes ? ` | Catatan: ${notes}` : ''),
                source: 'b2b_contract_form'
            })
        });
    } catch (_) {
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        }
    }

    if (waWindow) {
        waWindow.location.href = waUrl;
    } else {
        window.location.href = waUrl;
    }
}
</script>
@endpush
@endsection
