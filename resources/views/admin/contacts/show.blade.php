@extends('layouts.admin')
@section('title','Detail Pesanan')
@section('page-title','Detail Pesanan Pelanggan')

@section('admin-content')
@php
    $rawDigits = preg_replace('/[^0-9]/', '', (string) ($contact->phone ?? ''));
    $hasValidPhone = strlen($rawDigits) >= 8;
    $waTargetPhone = $hasValidPhone
        ? (str_starts_with($rawDigits, '0') ? '62' . substr($rawDigits, 1) : $rawDigits)
        : '';
    $meta = is_array($contact->attribution_meta) ? $contact->attribution_meta : [];
    $hasDiagnosticOrAttribution = !empty($contact->diagnostic_ref)
        || !empty($contact->utm_source)
        || !empty($contact->utm_medium)
        || !empty($contact->utm_campaign)
        || !empty($contact->gclid)
        || !empty($meta);
@endphp
<div class="max-w-5xl mx-auto pb-12">
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('admin.contacts.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Daftar Pesanan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Customer Info Column (8 Cols) --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
                <h3 class="font-extrabold text-slate-900 text-base mb-6 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Informasi Detail Pelanggan
                </h3>

                @php
                $info = [
                    'Nama Lengkap' => $contact->name,
                    'Nomor Telepon/WA' => $hasValidPhone ? $contact->phone : 'Belum ada no. WA',
                    'Alamat Email' => $contact->email ?? '-',
                    'Jenis Kendala' => $contact->service_type ?? '-',
                    'Lokasi / Area' => $contact->area ?? '-',
                    'Sumber Formulir' => $contact->source ?? 'Landing Page Website',
                    'Waktu Pengajuan' => $contact->created_at->format('d F Y, H:i') . ' WIB',
                ];
                @endphp

                <div class="divide-y divide-slate-100 mb-6">
                    @foreach($info as $k => $v)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-3">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ $k }}</span>
                        <span class="text-sm font-extrabold text-slate-900 mt-1 sm:mt-0">{{ $v }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="mb-6">
                    <strong class="text-xs font-extrabold uppercase tracking-wider text-slate-700 block mb-2">Pesan Kendala Pelanggan:</strong>
                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 text-sm text-slate-800 leading-relaxed">
                        {{ $contact->message ?? 'Tidak ada pesan khusus.' }}
                    </div>
                </div>

                @if($contact->admin_notes)
                <div>
                    <strong class="text-xs font-extrabold uppercase tracking-wider text-emerald-700 block mb-2">Catatan Internal Admin:</strong>
                    <div class="bg-emerald-50 p-4 rounded-2xl border border-emerald-200/80 text-sm text-emerald-900 leading-relaxed">
                        {{ $contact->admin_notes }}
                    </div>
                </div>
                @endif
            </div>

            {{-- Info Diagnosa & Atribusi Marketing (Bila Tersedia) --}}
            @if($hasDiagnosticOrAttribution)
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
                <h3 class="font-extrabold text-slate-900 text-base mb-5 border-b border-slate-100 pb-3">
                    Info Diagnosa &amp; Atribusi Marketing
                </h3>

                @php
                $utmSummary = collect([
                    $contact->utm_source ? 'source=' . $contact->utm_source : null,
                    $contact->utm_medium ? 'medium=' . $contact->utm_medium : null,
                    $contact->utm_campaign ? 'campaign=' . $contact->utm_campaign : null,
                    $contact->utm_term ? 'term=' . $contact->utm_term : null,
                    $contact->gclid ? 'gclid=' . $contact->gclid : null,
                ])->filter()->implode(' | ');

                $diagRows = [
                    'Kode Referensi Diagnosa' => $contact->diagnostic_ref ?? '-',
                    'Asal UTM / GCLID' => $utmSummary ?: '-',
                    'Landing Page' => $contact->landing_page ?? '-',
                    'Lokasi (Kota / Kecamatan)' => $contact->area ?? ($meta['city_name'] ?? '-'),
                    'Jenis Properti' => $meta['property_type'] ?? '-',
                    'Tingkat Gejala / Skor' => trim(($meta['severity'] ?? '-') . (isset($meta['severity_score']) ? ' (Skor ' . $meta['severity_score'] . '/12)' : '')),
                    'Riwayat Soda Api' => array_key_exists('used_soda_api', $meta) ? ($meta['used_soda_api'] ? 'Ya (Berisiko PVC)' : 'Tidak') : '-',
                    'Indikasi Septic Tank Penuh' => array_key_exists('is_septic_warning', $meta) ? ($meta['is_septic_warning'] ? 'Ya (Bukan Sedot WC)' : 'Tidak') : '-',
                ];
                @endphp

                <div class="divide-y divide-slate-100">
                    @foreach($diagRows as $label => $val)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between py-2.5 gap-2">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">{{ $label }}</span>
                        <span class="text-xs font-bold text-slate-900 break-all">{{ $val }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Status Update Column (4 Cols) --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
                <h3 class="font-extrabold text-slate-900 text-base mb-5 border-b border-slate-100 pb-3">Update Status Pesanan</h3>
                
                <form action="{{ route('admin.contacts.update',$contact) }}" method="POST" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label for="status" class="text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2 block">Status Pengerjaan</label>
                        <select id="status" name="status" class="w-full bg-slate-50/50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 rounded-xl px-4 py-2.5 text-xs font-extrabold text-slate-800">
                            <option value="new" {{ $contact->status==='new'?'selected':'' }}>Pesanan Baru</option>
                            <option value="in_progress" {{ $contact->status==='in_progress'?'selected':'' }}>Sedang Diproses Teknisi</option>
                            <option value="completed" {{ $contact->status==='completed'?'selected':'' }}>Selesai Dikerjakan</option>
                            <option value="cancelled" {{ $contact->status==='cancelled'?'selected':'' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div>
                        <label for="invoice_amount" class="text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2 block">Nominal Invoice (Rp)</label>
                        <input type="number" id="invoice_amount" name="invoice_amount" value="{{ $contact->invoice_amount }}" placeholder="0" min="0"
                               class="w-full bg-slate-50/50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 rounded-xl px-4 py-2.5 text-sm font-extrabold text-slate-900">
                    </div>

                    <div>
                        <label for="admin_notes" class="text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2 block">Catatan Admin</label>
                        <textarea id="admin_notes" name="admin_notes" rows="3" placeholder="Catatan internal tim teknisi..."
                                  class="w-full bg-slate-50/50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 rounded-xl p-3 text-xs text-slate-800">{{ $contact->admin_notes }}</textarea>
                    </div>

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs py-3 px-6 rounded-xl shadow-md transition-all">
                        Simpan Perubahan Status
                    </button>
                </form>
            </div>

            @if($hasValidPhone)
                <a href="https://wa.me/{{ $waTargetPhone }}?text={{ urlencode('Halo ' . $contact->name . ', saya CS Rootera Plumbing merespon pesanan Anda.') }}" 
                   target="_blank" rel="noopener noreferrer"
                   class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs py-3.5 px-6 rounded-2xl shadow-md flex items-center justify-center gap-2 transition-all">
                    Respon Pelanggan via WhatsApp
                </a>
            @else
                <div class="w-full bg-slate-100 border border-slate-200 text-slate-500 font-semibold text-xs py-3.5 px-6 rounded-2xl text-center">
                    Belum ada no. WA tersimpan pada lead ini
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
