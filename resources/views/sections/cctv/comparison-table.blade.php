{{-- SECTION: TABEL KOMPARASI METODE BONGKAR ACAK VS ROOTERA CCTV INSPECTION --}}
<div class="my-6" x-data="{ tab: 'rootera' }">
    <div class="mb-6">
        <p class="text-xs font-bold uppercase tracking-wider text-[#059669]">Perbandingan Efisiensi</p>
        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A] mt-1 tracking-tight">
            Diagnostik Kamera CCTV vs Bongkar Lantai Acak
        </h2>
        <p class="text-xs sm:text-sm text-[#475569] mt-1">
            Bandingkan risiko dan biaya antara pembongkaran manual tanpa pemetaan dengan inspeksi visual CCTV Rootera:
        </p>
    </div>

    {{-- Mobile Segmented Control --}}
    <div class="md:hidden flex bg-[#F8FAFC] p-1 rounded-xl mb-4 border border-[#E2E8F0]">
        <button type="button" @click="tab = 'rootera'" :class="tab === 'rootera' ? 'bg-[#059669] text-white' : 'text-[#475569]'" class="flex-1 py-2.5 px-3 rounded-lg font-semibold text-xs transition-colors min-h-[40px]">
            Rootera CCTV
        </button>
        <button type="button" @click="tab = 'traditional'" :class="tab === 'traditional' ? 'bg-[#0F172A] text-white' : 'text-[#475569]'" class="flex-1 py-2.5 px-3 rounded-lg font-semibold text-xs transition-colors min-h-[40px]">
            Bongkar Acak
        </button>
    </div>

    {{-- Mobile Tab Cards --}}
    <div class="md:hidden">
        <div x-show="tab === 'rootera'" class="bg-[#F8FAFC] border border-[#059669] rounded-xl p-5 space-y-3">
            <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
                <span class="text-sm font-bold text-[#0F172A]">Rootera CCTV Inspection</span>
                <span class="text-[11px] font-semibold bg-emerald-50 text-[#059669] border border-emerald-200 px-2.5 py-0.5 rounded">Rekomendasi</span>
            </div>
            <div class="space-y-2.5 text-xs">
                <div class="p-3 rounded-lg bg-[#FFFFFF] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Akurasi Titik Lokasi</span>
                    <strong class="text-[#059669]">Presisi Tinggi (Lensa HD + Sonde 512Hz)</strong>
                </div>
                <div class="p-3 rounded-lg bg-[#FFFFFF] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Dampak Pada Ubin/Keramik</span>
                    <strong class="text-[#059669]">Utuh Tanpa Pembongkaran Acak</strong>
                </div>
                <div class="p-3 rounded-lg bg-[#FFFFFF] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Biaya Restorasi Bangunan</span>
                    <strong class="text-[#059669]">Rp 0 Pekerjaan Sipil Tambahan</strong>
                </div>
                <div class="p-3 rounded-lg bg-[#FFFFFF] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Bukti Transparansi</span>
                    <strong class="text-[#059669]">File Rekaman Video HD MP4</strong>
                </div>
                <div class="p-3 rounded-lg bg-[#FFFFFF] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Estimasi Waktu</span>
                    <strong class="text-[#059669]">Selesai dalam +/- 1 Jam</strong>
                </div>
            </div>
        </div>

        <div x-show="tab === 'traditional'" class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 space-y-3">
            <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
                <span class="text-sm font-bold text-[#0F172A]">Pembongkaran Acak</span>
                <span class="text-[11px] font-semibold bg-slate-100 text-[#475569] px-2.5 py-0.5 rounded">Risiko Tinggi</span>
            </div>
            <div class="space-y-2.5 text-xs">
                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Akurasi Titik Lokasi</span>
                    <strong class="text-[#0F172A]">Mengandalkan perkiraan manual</strong>
                </div>
                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Dampak Pada Ubin/Keramik</span>
                    <strong class="text-[#0F172A]">Membobol keramik di beberapa titik</strong>
                </div>
                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Biaya Restorasi Bangunan</span>
                    <strong class="text-[#0F172A]">Tinggi (ubin baru, semen, tukang)</strong>
                </div>
                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Bukti Transparansi</span>
                    <strong class="text-[#0F172A]">Tidak ada rekaman visual</strong>
                </div>
                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-[#475569] block text-[10px] font-bold uppercase">Estimasi Waktu</span>
                    <strong class="text-[#0F172A]">Berhari-hari akibat bongkar pasang</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Desktop Table --}}
    <div class="hidden md:block overflow-hidden border border-[#E2E8F0] rounded-xl bg-[#FFFFFF]">
        <table class="w-full text-left text-xs sm:text-sm border-collapse">
            <thead>
                <tr class="bg-[#0F172A] text-white">
                    <th class="py-4 px-5 font-bold w-1/4">Parameter Diagnostik</th>
                    <th class="py-4 px-5 font-bold w-3/8 bg-slate-800 text-slate-200 border-l border-slate-700">
                        Metode Pembongkaran Acak (Tradisional)
                    </th>
                    <th class="py-4 px-5 font-bold w-3/8 bg-[#059669] text-white border-l border-slate-700">
                        Metode Rootera CCTV Inspection
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                <tr>
                    <td class="py-4 px-5 font-bold text-[#0F172A]">Akurasi Penentuan Titik</td>
                    <td class="py-4 px-5 text-[#475569] border-l border-[#E2E8F0]">
                        Mengandalkan perkiraan dan tebakan di lapangan
                    </td>
                    <td class="py-4 px-5 font-semibold text-[#0F172A] bg-emerald-50/40 border-l border-[#E2E8F0]">
                        Presisi Tinggi (Visual HD 1080p + Sinyal 512Hz Sonde Locator)
                    </td>
                </tr>
                <tr>
                    <td class="py-4 px-5 font-bold text-[#0F172A]">Dampak Pada Keramik &amp; Lantai</td>
                    <td class="py-4 px-5 text-[#475569] border-l border-[#E2E8F0]">
                        Membobol ubin atau cor semen di beberapa titik acak
                    </td>
                    <td class="py-4 px-5 font-semibold text-[#0F172A] bg-emerald-50/40 border-l border-[#E2E8F0]">
                        100% Utuh tanpa pembongkaran acak
                    </td>
                </tr>
                <tr>
                    <td class="py-4 px-5 font-bold text-[#0F172A]">Biaya Restorasi Bangunan</td>
                    <td class="py-4 px-5 text-[#475569] border-l border-[#E2E8F0]">
                        Membebani biaya tukang sipil, penggantian keramik, dan semen
                    </td>
                    <td class="py-4 px-5 font-semibold text-[#0F172A] bg-emerald-50/40 border-l border-[#E2E8F0]">
                        Rp 0 pekerjaan sipil untuk pelacakan titik
                    </td>
                </tr>
                <tr>
                    <td class="py-4 px-5 font-bold text-[#0F172A]">Bukti Transparansi Problem</td>
                    <td class="py-4 px-5 text-[#475569] border-l border-[#E2E8F0]">
                        Hanya perkiraan lisan tanpa dokumentasi
                    </td>
                    <td class="py-4 px-5 font-semibold text-[#0F172A] bg-emerald-50/40 border-l border-[#E2E8F0]">
                        File Rekaman Video HD MP4 &amp; Live Monitor di lokasi
                    </td>
                </tr>
                <tr>
                    <td class="py-4 px-5 font-bold text-[#0F172A]">Waktu Pengerjaan</td>
                    <td class="py-4 px-5 text-[#475569] border-l border-[#E2E8F0]">
                        Lama karena melibatkan pekerjaan bobok lantai
                    </td>
                    <td class="py-4 px-5 font-semibold text-[#0F172A] bg-emerald-50/40 border-l border-[#E2E8F0]">
                        Singkat dan terukur (inspeksi selesai dalam +/- 1 jam)
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
