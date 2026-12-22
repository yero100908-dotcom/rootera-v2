@extends('layouts.app')

@section('meta_title', $seo['title'] ?? 'Alat Diagnosa Kondisi Pipa & Saluran Mampet | Rootera Plumbing')
@section('meta_description', $seo['description'] ?? 'Cek tingkat keparahan sumbatan saluran pipa air secara interaktif dan dapatkan rekomendasi penanganan tanpa bongkar dari Rootera Plumbing.')
@section('canonical', $canonical ?? url('/cek-kondisi-pipa'))

@section('schema-markup')
<?php
$webAppSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebApplication',
            '@id' => $canonical . '#webapp',
            'url' => $canonical,
            'name' => 'Alat Diagnosa Pipa & Saluran Mampet - Rootera Plumbing',
            'applicationCategory' => 'UtilitiesApplication',
            'operatingSystem' => 'All',
            'browserRequirements' => 'Requires JavaScript',
            'description' => 'Alat interaktif mandiri untuk mendiagnosa tingkat keparahan sumbatan pipa air dan saluran mampet secara gratis dan akurat.',
            'provider' => [
                '@type' => 'Plumber',
                '@id' => url('/') . '#organization',
                'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
                'url' => url('/'),
                'telephone' => config('rootera.telephone', '+6281385404000'),
                'image' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Gg. Mawar No.6B.1, RT.7/RW.1, Cijantung',
                    'addressLocality' => 'Jakarta Timur',
                    'addressRegion' => 'DKI Jakarta',
                    'postalCode' => '13770',
                    'addressCountry' => 'ID',
                ],
            ],
        ],
        [
            '@type' => 'FAQPage',
            '@id' => $canonical . '#faq',
            'mainEntity' => array_map(function ($faq) {
                return [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['answer'],
                    ],
                ];
            }, $faqs),
        ],
    ],
];
?>
<script type="application/ld+json">{!! json_encode($webAppSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
{{-- HERO SECTION & DIAGNOSTIC CONTAINER --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-14 sm:pt-12 sm:pb-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <x-breadcrumbs :items="[
                ['name' => 'Beranda', 'url' => url('/')],
                ['name' => 'Cek Kondisi Pipa', 'url' => '']
            ]" />
        </div>

        <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-2">
            Diagnosa Mandiri Pipa Mampet &mdash; Gratis &amp; Hasil Instan
        </p>

        <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] leading-[1.15] mb-3 tracking-tight">
            Alat Diagnosa Interaktif Kondisi Pipa &amp; Saluran Mampet
        </h1>
        <p class="text-[#475569] text-sm sm:text-base max-w-2xl mb-8 leading-relaxed">
            Identifikasi perkiraan sumber sumbatan, persentase penyempitan saluran, risiko kerusakan pipa PVC, serta rekomendasi metode penanganan tanpa bongkar dari <strong>Rootera Plumbing (PT Jawa Jaya Group)</strong>.
        </p>

        {{-- INTERACTIVE QUIZ WIDGET (ALPINE.JS STATE MACHINE) --}}
        <div x-data="{
            step: 1,
            selectedQ1: null,
            selectedQ2: null,
            selectedQ3: null,
            selectedQ4: null,
            selectedCity: 'Jakarta Selatan',
            activeFaqCategory: 'all',

            cities: [
                'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Pusat', 'Jakarta Utara',
                'Tangerang Kota', 'Tangsel / BSD', 'Bekasi', 'Depok', 'Bogor',
                'Semarang', 'Bandar Lampung', 'Palembang (Sumsel)', 'Pulau Jawa Lainnya (PT J&J Group)'
            ],

            get totalScore() {
                let score = 0;
                if (this.selectedQ1 === 'wastafel') score += 2;
                else if (this.selectedQ1 === 'floordrain') score += 1;
                else if (this.selectedQ1 === 'kloset') score += 3;
                else if (this.selectedQ1 === 'talang') score += 2;
                else if (this.selectedQ1 === 'greasetrap') score += 3;
                else if (this.selectedQ1 === 'got') score += 3;

                if (this.selectedQ2 === 'lambat') score += 1;
                else if (this.selectedQ2 === 'mampet') score += 2;
                else if (this.selectedQ2 === 'meluap') score += 3;

                if (this.selectedQ3 === 'gluk') score += 2;
                else if (this.selectedQ3 === 'bau') score += 2;
                else if (this.selectedQ3 === 'soda') score += 3;
                else if (this.selectedQ3 === 'standar') score += 1;

                if (this.selectedQ4 === 'baru') score += 1;
                else if (this.selectedQ4 === 'kumat') score += 2;
                else if (this.selectedQ4 === 'parah') score += 3;

                return score;
            },

            get severityCategory() {
                let s = this.totalScore;
                if (s <= 4) return 'low';
                if (s <= 8) return 'medium';
                return 'high';
            },

            get severityPercent() {
                let s = this.totalScore;
                if (s <= 4) return 35;
                if (s <= 8) return 70;
                return 95;
            },

            get selectedQ1Label() {
                let map = {
                    'wastafel': 'Wastafel Dapur (Kitchen Sink)',
                    'floordrain': 'Floor Drain Kamar Mandi',
                    'kloset': 'Kloset / WC Toilet',
                    'talang': 'Pipa Talang Air Hujan Rooftop',
                    'greasetrap': 'Grease Trap Restoran / Kafe (B2B)',
                    'got': 'Pipa Utama & Bak Kontrol Luar'
                };
                return map[this.selectedQ1] || 'Saluran Air';
            },

            get waUrl() {
                let phone = '{{ config('rootera.whatsapp_number', '6281385404000') }}';
                let area = this.selectedCity;
                let locMap = {
                    'wastafel': 'Wastafel Dapur (Kitchen Sink)',
                    'floordrain': 'Floor Drain Kamar Mandi',
                    'kloset': 'Kloset Toilet (WC)',
                    'talang': 'Pipa Talang Air Hujan',
                    'greasetrap': 'Grease Trap Restoran/Kafe (B2B)',
                    'got': 'Pipa Utama & Bak Kontrol Luar'
                };
                let symMap = { 'lambat': 'Lambat Mengalir', 'mampet': 'Mampet Total', 'meluap': 'Air Meluap Balik' };
                let durMap = { 'baru': 'Baru Hari Ini', 'kumat': '2-7 Hari', 'parah': '>1 Minggu' };
                let score = this.totalScore;

                let loc = locMap[this.selectedQ1] || 'Saluran Air';
                let sym = symMap[this.selectedQ2] || 'Mampet';
                let dur = durMap[this.selectedQ4] || 'Baru';
                let catName = this.severityCategory === 'low' ? 'RINGAN' : (this.severityCategory === 'medium' ? 'SEDANG' : 'PARAH/DARURAT');

                let text = `Halo Rootera Plumbing, saya sudah cek di Alat Diagnosa Online.\n\n- Hasil Diagnosa: ${catName} (Skor ${score}/12)\n- Titik Masalah: ${loc}\n- Gejala: ${sym}\n- Durasi: ${dur}\n- Wilayah Properti: ${area}\n\nMohon jadwal inspeksi teknisi terdekat dan estimasi biayanya?`;

                return 'https://wa.me/' + phone + '?text=' + encodeURIComponent(text);
            },

            resetQuiz() {
                this.step = 1;
                this.selectedQ1 = null;
                this.selectedQ2 = null;
                this.selectedQ3 = null;
                this.selectedQ4 = null;
                this.selectedCity = 'Jakarta Selatan';
            },

            async captureLead() {
                let locMap = {
                    'wastafel': 'Wastafel Dapur (Kitchen Sink)',
                    'floordrain': 'Floor Drain Kamar Mandi',
                    'kloset': 'Kloset Toilet (WC)',
                    'talang': 'Pipa Talang Air Hujan',
                    'greasetrap': 'Grease Trap Restoran/Kafe (B2B)',
                    'got': 'Pipa Utama & Bak Kontrol Luar'
                };
                let symMap = { 'lambat': 'Lambat Mengalir', 'mampet': 'Mampet Total', 'meluap': 'Air Meluap Balik' };
                let durMap = { 'baru': 'Baru Hari Ini', 'kumat': '2-7 Hari', 'parah': '>1 Minggu' };

                let payload = {
                    city_name: this.selectedCity,
                    pipe_location: locMap[this.selectedQ1] || 'Saluran Air',
                    flow_symptom: symMap[this.selectedQ2] || 'Mampet',
                    duration: durMap[this.selectedQ4] || 'Baru',
                    severity_score: this.totalScore,
                    severity_label: this.severityCategory === 'low' ? 'RINGAN' : (this.severityCategory === 'medium' ? 'SEDANG' : 'PARAH/DARURAT'),
                    phone: null
                };

                try {
                    await fetch('{{ route("diagnostic.capture-lead") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(payload)
                    });
                } catch (e) {
                    console.warn('Diagnostic lead capture network fallback:', e);
                }
            },

            async finishAndShowReport() {
                this.step = 6;
                await this.captureLead();
            },

            async redirectWaWithCapture(e) {
                if (e) e.preventDefault();
                await this.captureLead();
                window.open(this.waUrl, '_blank');
            }
        }" class="bg-[#F8FAFC] rounded-xl p-5 sm:p-8 text-[#0F172A] border border-[#E2E8F0]">

            {{-- FAST-TRACK EMERGENCY CALL / WA BANNER --}}
            <div class="mb-6 p-4 rounded-xl bg-[#0F172A] text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="font-bold text-xs sm:text-sm uppercase tracking-wide text-emerald-400">Saluran Meluap Darurat Sekarang?</div>
                    <div class="text-xs text-slate-300 mt-0.5">Lewati kuis diagnosa dan langsung hubungi tim siaga 24 jam.</div>
                </div>
                <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                    <a href="tel:+6281385404000" class="flex-1 sm:flex-initial px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs rounded-lg border border-slate-700 text-center transition-colors min-h-[40px] flex items-center justify-center">
                        <span>Telepon</span>
                    </a>
                    <a href="https://wa.me/6281385404000?text=Halo%20Rootera%20Plumbing%2C%20saluran%20pipa%20saya%20meluap%20darurat%2C%20butuh%20teknisi%20secepatnya." target="_blank" rel="noopener" class="flex-1 sm:flex-initial px-4 py-2.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs rounded-lg text-center transition-colors min-h-[40px] flex items-center justify-center">
                        <span>WA Darurat</span>
                    </a>
                </div>
            </div>

            {{-- Progress Bar Indicator --}}
            <div x-show="step <= 5" x-cloak class="mb-6">
                <div class="flex justify-between items-center text-xs font-bold text-[#475569] uppercase tracking-wider mb-2">
                    <span x-text="step === 5 ? 'Langkah Terakhir: Konfirmasi Lokasi' : 'Langkah ' + step + ' dari 4'">Langkah 1 dari 4</span>
                    <span x-text="Math.round((step / 5) * 100) + '% Selesai'">20% Selesai</span>
                </div>
                <div class="w-full bg-[#FFFFFF] rounded-full h-2.5 overflow-hidden border border-[#E2E8F0]">
                    <div class="bg-[#059669] h-full rounded-full transition-all duration-300" :style="'width: ' + (step * 20) + '%'"></div>
                </div>
            </div>

            {{-- STEP 1: 6 LOKASI SALURAN --}}
            <div x-show="step === 1" x-cloak>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    1. Di mana lokasi titik saluran yang bermasalah?
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Pilih lokasi spesifik saluran air residensial atau komersial B2B yang mengalami gangguan:</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-6">
                    <button type="button" @click="selectedQ1 = 'wastafel'"
                        :class="selectedQ1 === 'wastafel' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Wastafel Dapur</span>
                            <span x-show="selectedQ1 === 'wastafel'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Penumpukan minyak goreng &amp; ampas P-trap</div>
                    </button>

                    <button type="button" @click="selectedQ1 = 'floordrain'"
                        :class="selectedQ1 === 'floordrain' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Floor Drain Kamar Mandi</span>
                            <span x-show="selectedQ1 === 'floordrain'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Gumpalan serat rambut &amp; kerak sabun</div>
                    </button>

                    <button type="button" @click="selectedQ1 = 'kloset'"
                        :class="selectedQ1 === 'kloset' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Kloset Toilet (WC)</span>
                            <span x-show="selectedQ1 === 'kloset'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Air WC meluap, tisu basah, atau vent mampet</div>
                    </button>

                    <button type="button" @click="selectedQ1 = 'talang'"
                        :class="selectedQ1 === 'talang' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Talang Air Hujan Rooftop</span>
                            <span x-show="selectedQ1 === 'talang'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Tumpukan daun kering, lumut, &amp; lumpur</div>
                    </button>

                    <button type="button" @click="selectedQ1 = 'greasetrap'"
                        :class="selectedQ1 === 'greasetrap' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Grease Trap Restoran (B2B)</span>
                            <span x-show="selectedQ1 === 'greasetrap'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Lemak jenuh dapur komersial &amp; gutter</div>
                    </button>

                    <button type="button" @click="selectedQ1 = 'got'"
                        :class="selectedQ1 === 'got' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Pipa Utama &amp; Bak Kontrol</span>
                            <span x-show="selectedQ1 === 'got'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Air kotor meluap balik, sedimentasi, atau akar</div>
                    </button>
                </div>

                <div x-show="selectedQ1 !== null" x-cloak class="p-4 bg-[#FFFFFF] border-l-4 border-[#059669] border-y border-r border-[#E2E8F0] rounded-r-xl text-[#0F172A] text-xs sm:text-sm mb-6">
                    <span x-show="selectedQ1 === 'wastafel'" x-cloak><strong>Fakta Teknis:</strong> 85% sumbatan wastafel dapur berasal dari pembekuan minyak goreng dan lemak sisa makanan di leher angsa (P-trap).</span>
                    <span x-show="selectedQ1 === 'floordrain'" x-cloak><strong>Fakta Teknis:</strong> Sumbatan kamar mandi umumnya dipicu jepitan gumpalan rambut dan sisa busa sabun di saringan bawah.</span>
                    <span x-show="selectedQ1 === 'kloset'" x-cloak><strong>Fakta Teknis:</strong> Kloset meluap sering dipicu gumpalan tisu basah, benda padat, atau saluran pipa ventilasi tersumbat.</span>
                    <span x-show="selectedQ1 === 'talang'" x-cloak><strong>Fakta Teknis:</strong> Talang air hujan dan gutter sering tersumbat tumpukan daun kering, lumut atap, dan endapan lumpur hujan.</span>
                    <span x-show="selectedQ1 === 'greasetrap'" x-cloak><strong>Catatan B2B:</strong> Penumpukan lemak jenuh dapur restoran memicu bau menyengat, sekat meluap, dan gangguan operasional outlet.</span>
                    <span x-show="selectedQ1 === 'got'" x-cloak><strong>Risiko Jalur Utama:</strong> Air kotor meluap balik menandakan penyempitan terjadi di pipa utama atau bak kontrol luar.</span>
                </div>

                <div class="flex justify-end">
                    <button type="button" :disabled="selectedQ1 === null" @click="step = 2"
                        :class="selectedQ1 !== null ? 'bg-[#059669] hover:bg-[#047857] text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        class="px-6 py-3 rounded-lg font-semibold text-xs sm:text-sm transition-colors min-h-[44px]">
                        Lanjut ke Langkah 2 &rarr;
                    </button>
                </div>
            </div>

            {{-- STEP 2: KONDISI ALIRAN AIR --}}
            <div x-show="step === 2" x-cloak style="display: none;">
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    2. Bagaimana kondisi aliran air saat ini?
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Pilih tingkat hambatan air saat kran dinyalakan atau disiram:</p>

                <div class="space-y-3 mb-6">
                    <button type="button" @click="selectedQ2 = 'lambat'"
                        :class="selectedQ2 === 'lambat' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm sm:text-base flex items-center justify-between">
                            <span>Lambat Mengalir</span>
                            <span x-show="selectedQ2 === 'lambat'" x-cloak class="text-[#059669] font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-0.5">Air menggenang dulu lalu surut perlahan dalam beberapa menit</div>
                    </button>

                    <button type="button" @click="selectedQ2 = 'mampet'"
                        :class="selectedQ2 === 'mampet' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm sm:text-base flex items-center justify-between">
                            <span>Mampet Total</span>
                            <span x-show="selectedQ2 === 'mampet'" x-cloak class="text-[#059669] font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-0.5">Air menggenang penuh dan tidak turun sama sekali</div>
                    </button>

                    <button type="button" @click="selectedQ2 = 'meluap'"
                        :class="selectedQ2 === 'meluap' ? 'border-red-600 bg-red-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-red-500'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-red-950 text-sm sm:text-base flex items-center justify-between">
                            <span>Meluap Balik (Backflow)</span>
                            <span x-show="selectedQ2 === 'meluap'" x-cloak class="text-red-700 font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-red-800 mt-0.5">Saat kran lain dinyalakan, air limbah meluap keluar di floor drain atau bak kontrol</div>
                    </button>
                </div>

                <div x-show="selectedQ2 !== null" x-cloak class="p-4 bg-[#FFFFFF] border-l-4 border-[#059669] border-y border-r border-[#E2E8F0] rounded-r-xl text-[#0F172A] text-xs sm:text-sm mb-6">
                    <span x-show="selectedQ2 === 'lambat'" x-cloak><strong>Catatan Teknisi:</strong> Hambatan awal menandakan penampang pipa mulai menyempit 40–60%. Ini saat terbaik membersihkan sebelum buntu total.</span>
                    <span x-show="selectedQ2 === 'mampet'" x-cloak><strong>Catatan Teknisi:</strong> Mampet total terjadi ketika rongga pipa tertutup 100% oleh gumpalan lemak padat atau benda asing.</span>
                    <span x-show="selectedQ2 === 'meluap'" x-cloak><strong>Peringatan Aliran Balik:</strong> Penyumbatan terjadi pada pipa pembuangan utama (main-line). Hentikan aliran kran menuju saluran tersebut.</span>
                </div>

                <div class="flex justify-between items-center">
                    <button type="button" @click="step = 1" class="text-xs font-semibold text-[#475569] hover:text-[#0F172A]">&larr; Kembali</button>
                    <button type="button" :disabled="selectedQ2 === null" @click="step = 3"
                        :class="selectedQ2 !== null ? 'bg-[#059669] hover:bg-[#047857] text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        class="px-6 py-3 rounded-lg font-semibold text-xs sm:text-sm transition-colors min-h-[44px]">
                        Lanjut ke Langkah 3 &rarr;
                    </button>
                </div>
            </div>

            {{-- STEP 3: SUARA, BAU & RIWAYAT SODA API --}}
            <div x-show="step === 3" x-cloak style="display: none;">
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    3. Apakah ada suara aneh, bau, atau riwayat Soda Api?
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Pilih kondisi tambahan yang teramati pada saluran pipa Anda:</p>

                <div class="space-y-3 mb-6">
                    <button type="button" @click="selectedQ3 = 'gluk'"
                        :class="selectedQ3 === 'gluk' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm sm:text-base flex items-center justify-between">
                            <span>Suara &lsquo;Gluk-Gluk&rsquo; Bergemuruh</span>
                            <span x-show="selectedQ3 === 'gluk'" x-cloak class="text-[#059669] font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-0.5">Terdengar gelembung udara keluar saat air dibuang</div>
                    </button>

                    <button type="button" @click="selectedQ3 = 'bau'"
                        :class="selectedQ3 === 'bau' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm sm:text-base flex items-center justify-between">
                            <span>Bau Busuk / Apek Menyengat</span>
                            <span x-show="selectedQ3 === 'bau'" x-cloak class="text-[#059669] font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-0.5">Aroma gas limbah naik dari lubang saluran</div>
                    </button>

                    <button type="button" @click="selectedQ3 = 'soda'"
                        :class="selectedQ3 === 'soda' ? 'border-amber-600 bg-amber-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-amber-500'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-amber-950 text-sm sm:text-base flex items-center justify-between">
                            <span>Pernah Disiram Soda Api / Cairan Kimia</span>
                            <span x-show="selectedQ3 === 'soda'" x-cloak class="text-amber-800 font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-amber-800 mt-0.5">Sudah coba cairan kimia tetapi saluran tetap mampet atau makin lambat</div>
                    </button>

                    <button type="button" @click="selectedQ3 = 'standar'"
                        :class="selectedQ3 === 'standar' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm sm:text-base flex items-center justify-between">
                            <span>Tidak Ada Suara atau Bau Khusus</span>
                            <span x-show="selectedQ3 === 'standar'" x-cloak class="text-[#059669] font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-0.5">Sumbatan fisik biasa tanpa riwayat cairan kimia korosif</div>
                    </button>
                </div>

                <div x-show="selectedQ3 !== null" x-cloak class="p-4 bg-[#FFFFFF] border-l-4 border-[#059669] border-y border-r border-[#E2E8F0] rounded-r-xl text-[#0F172A] text-xs sm:text-sm mb-6">
                    <span x-show="selectedQ3 === 'gluk'" x-cloak><strong>Fakta Teknis:</strong> Suara bergemuruh terjadi karena kantong udara terperangkap saat air memaksa lewat celah pipa sempit.</span>
                    <span x-show="selectedQ3 === 'bau'" x-cloak><strong>Catatan Teknisi:</strong> Bau limbah naik akibat sekat perangkap air (water seal) terganggu atau gas limbah tertahan sumbatan padat.</span>
                    <span x-show="selectedQ3 === 'soda'" x-cloak><strong>Peringatan Teknis:</strong> Soda api memicu panas tinggi yang dapat melengkungkan pipa PVC dan memadatkan lemak menjadi kerak keras.</span>
                    <span x-show="selectedQ3 === 'standar'" x-cloak><strong>Catatan Teknisi:</strong> Kondisi pipa bebas reaksi kimia korosif sehingga pelancaran dengan mesin spiral berjalan optimal.</span>
                </div>

                <div class="flex justify-between items-center">
                    <button type="button" @click="step = 2" class="text-xs font-semibold text-[#475569] hover:text-[#0F172A]">&larr; Kembali</button>
                    <button type="button" :disabled="selectedQ3 === null" @click="step = 4"
                        :class="selectedQ3 !== null ? 'bg-[#059669] hover:bg-[#047857] text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        class="px-6 py-3 rounded-lg font-semibold text-xs sm:text-sm transition-colors min-h-[44px]">
                        Lanjut ke Langkah 4 &rarr;
                    </button>
                </div>
            </div>

            {{-- STEP 4: DURASI MASALAH --}}
            <div x-show="step === 4" x-cloak style="display: none;">
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    4. Berapa lama masalah ini sudah berlangsung?
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Pilih perkiraan jangka waktu timbulnya hambatan pipa:</p>

                <div class="space-y-3 mb-6">
                    <button type="button" @click="selectedQ4 = 'baru'"
                        :class="selectedQ4 === 'baru' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm sm:text-base flex items-center justify-between">
                            <span>Baru Hari Ini / Baru Terjadi</span>
                            <span x-show="selectedQ4 === 'baru'" x-cloak class="text-[#059669] font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-0.5">Sumbatan mendadak dan belum terakumulasi lama</div>
                    </button>

                    <button type="button" @click="selectedQ4 = 'kumat'"
                        :class="selectedQ4 === 'kumat' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-[#0F172A] text-sm sm:text-base flex items-center justify-between">
                            <span>Sudah 2 &ndash; 7 Hari (Kumat-kumatan)</span>
                            <span x-show="selectedQ4 === 'kumat'" x-cloak class="text-[#059669] font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-0.5">Kadang surut sebentar lalu mampet lagi berulang kali</div>
                    </button>

                    <button type="button" @click="selectedQ4 = 'parah'"
                        :class="selectedQ4 === 'parah' ? 'border-red-600 bg-red-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-red-500'"
                        class="w-full p-4 border rounded-xl text-left transition-colors">
                        <div class="font-bold text-red-950 text-sm sm:text-base flex items-center justify-between">
                            <span>Lebih dari 1 Minggu (Parah)</span>
                            <span x-show="selectedQ4 === 'parah'" x-cloak class="text-red-700 font-bold text-xs">Dipilih</span>
                        </div>
                        <div class="text-xs text-red-800 mt-0.5">Pipa tersumbat lama dan berisiko rembes ke bangunan</div>
                    </button>
                </div>

                <div x-show="selectedQ4 !== null" x-cloak class="p-4 bg-[#FFFFFF] border-l-4 border-[#059669] border-y border-r border-[#E2E8F0] rounded-r-xl text-[#0F172A] text-xs sm:text-sm mb-6">
                    <span x-show="selectedQ4 === 'baru'" x-cloak><strong>Catatan Teknisi:</strong> Sumbatan baru relatif cepat diurai karena kerak lemak belum membatu sepenuhnya.</span>
                    <span x-show="selectedQ4 === 'kumat'" x-cloak><strong>Catatan Teknisi:</strong> Sumbatan berulang menandakan penyempitan permanen di dinding pipa yang perlu dikikis kabel spiral fleksibel.</span>
                    <span x-show="selectedQ4 === 'parah'" x-cloak><strong>Peringatan:</strong> Endapan &gt;1 minggu meningkatkan tekanan balik air yang berisiko rembes ke tembok atau plafon bawah.</span>
                </div>

                <div class="flex justify-between items-center">
                    <button type="button" @click="step = 3" class="text-xs font-semibold text-[#475569] hover:text-[#0F172A]">&larr; Kembali</button>
                    <button type="button" :disabled="selectedQ4 === null" @click="step = 5"
                        :class="selectedQ4 !== null ? 'bg-[#059669] hover:bg-[#047857] text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        class="px-6 py-3 rounded-lg font-semibold text-xs sm:text-sm transition-colors min-h-[44px]">
                        Lanjut Konfirmasi Wilayah &rarr;
                    </button>
                </div>
            </div>

            {{-- STEP 5: PILIHAN KOTA / WILAYAH --}}
            <div x-show="step === 5" x-cloak style="display: none;">
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    5. Di mana lokasi kota/wilayah properti Anda?
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Pilih lokasi untuk estimasi respon cabang terdekat:</p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 mb-6">
                    <template x-for="city in cities" :key="city">
                        <button type="button" @click="selectedCity = city"
                            :class="selectedCity === city ? 'bg-[#059669] text-white font-bold border-[#059669]' : 'bg-[#FFFFFF] text-[#0F172A] border-[#E2E8F0] hover:border-[#059669]'"
                            class="p-3 border rounded-lg text-xs text-center transition-colors cursor-pointer">
                            <span x-text="city"></span>
                        </button>
                    </template>
                </div>

                <div class="p-3.5 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl text-[#0F172A] text-xs font-medium mb-6">
                    <span class="font-bold text-[#059669]">Armada Terpilih:</span>
                    <span>Wilayah <strong x-text="selectedCity"></strong> dilayani cabang/tim operasional Rootera Plumbing (PT Jawa Jaya Group).</span>
                </div>

                <div class="flex justify-between items-center">
                    <button type="button" @click="step = 4" class="text-xs font-semibold text-[#475569] hover:text-[#0F172A]">&larr; Kembali</button>
                    <button type="button" @click="finishAndShowReport()" class="px-6 py-3 bg-[#059669] hover:bg-[#047857] text-white rounded-lg font-semibold text-xs sm:text-sm transition-colors cursor-pointer min-h-[44px]">
                        Tampilkan Laporan Diagnosa
                    </button>
                </div>
            </div>

            {{-- RESULT CARD REPORT (STEP 6) --}}
            <div x-show="step === 6" x-cloak style="display: none;">
                <div class="mb-6 pb-4 border-b border-[#E2E8F0] flex flex-wrap justify-between items-center gap-3">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Laporan Diagnosa Pipa</span>
                        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">Hasil Analisis Kondisi Pipa</h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 bg-[#FFFFFF] text-[#059669] font-bold text-xs rounded border border-emerald-200" x-text="'Skor: ' + totalScore + '/12'"></span>
                        <span class="px-3 py-1 bg-[#FFFFFF] text-[#0F172A] font-semibold text-xs rounded border border-[#E2E8F0]" x-text="'Wilayah: ' + selectedCity"></span>
                    </div>
                </div>

                <div class="mb-6 bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0]">
                    <div class="flex justify-between items-center text-xs font-bold mb-2">
                        <span class="text-[#475569]">PERKIRAAN PENYEMPITAN RONGGA PIPA:</span>
                        <span :class="severityCategory === 'low' ? 'text-[#059669]' : (severityCategory === 'medium' ? 'text-amber-600' : 'text-red-600')"
                              x-text="severityCategory === 'low' ? 'RINGAN — ' + severityPercent + '% Tersumbat' : (severityCategory === 'medium' ? 'SEDANG — ' + severityPercent + '% Tersumbat' : 'PARAH / DARURAT — ' + severityPercent + '% Total Blockage')"></span>
                    </div>

                    <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden border border-[#E2E8F0]">
                        <div class="h-full rounded-full transition-all duration-700"
                            :class="severityCategory === 'low' ? 'bg-[#059669]' : (severityCategory === 'medium' ? 'bg-amber-500' : 'bg-red-600')"
                            :style="'width: ' + severityPercent + '%'"></div>
                    </div>
                </div>

                {{-- RESULT 1: RINGAN --}}
                <template x-if="severityCategory === 'low'">
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-1.5">
                                <div class="text-[#059669] font-bold text-xs uppercase tracking-wider">Analisis Akar Masalah</div>
                                <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">Sumbatan Awal Leher Angsa (P-Trap)</h3>
                                <p class="text-[#475569] text-xs leading-relaxed">
                                    Sumbatan pada <strong class="text-[#0F172A]" x-text="selectedQ1Label"></strong> masih tergolong ringan akibat akumulasi rambut, sisa sabun, atau ampas di lekukan leher angsa.
                                </p>
                            </div>
                            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-1.5">
                                <div class="text-amber-700 font-bold text-xs uppercase tracking-wider">Risiko Jika Ditunda</div>
                                <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">Penumpukan Kerak Padat</h3>
                                <p class="text-[#475569] text-xs leading-relaxed">
                                    Endapan halus akan mengikat kotoran baru dan mengeras menempel permanen di dinding pipa.
                                </p>
                            </div>
                        </div>

                        <div class="p-6 bg-[#0F172A] text-white rounded-xl space-y-3">
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-wider block">Rekomendasi Penanganan</span>
                            <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base sm:text-lg font-bold text-white">Pembersihan Kabel Spiral Rotary Tanpa Bongkar</h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                Pembersihan menggunakan mesin kabel spiral fleksibel <em>RIDGID</em> untuk mengurai gumpalan tanpa membongkar keramik lantai rumah Anda.
                            </p>
                            <a :href="waUrl" @click.prevent="redirectWaWithCapture($event)" target="_blank" rel="noopener" class="w-full py-3.5 px-6 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs sm:text-sm rounded-lg flex items-center justify-center transition-colors min-h-[44px]">
                                <span>Konsultasi &amp; Panggil Teknisi Area <span x-text="selectedCity" class="ml-1"></span> (WA 24 Jam)</span>
                            </a>
                        </div>
                    </div>
                </template>

                {{-- RESULT 2: SEDANG --}}
                <template x-if="severityCategory === 'medium'">
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-1.5">
                                <div class="text-amber-700 font-bold text-xs uppercase tracking-wider">Analisis Akar Masalah</div>
                                <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">Akumulasi Kerak Lemak Beku</h3>
                                <p class="text-[#475569] text-xs leading-relaxed">
                                    Gejala menggenang atau suara bergemuruh pada <strong class="text-[#0F172A]" x-text="selectedQ1Label"></strong> mengindikasikan penyempitan rongga akibat kerak minyak mengeras.
                                </p>
                            </div>
                            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-red-200 space-y-1.5">
                                <div class="text-red-700 font-bold text-xs uppercase tracking-wider">Potensi Risiko</div>
                                <h3 class="font-bold text-red-950 text-sm sm:text-base">Hindari Soda Api &amp; Cairan Keras</h3>
                                <p class="text-red-900 text-xs leading-relaxed">
                                    Reaksi panas soda api berisiko melengkungkan pipa PVC dan mengeraskan lemak menjadi kerak padat seperti semen.
                                </p>
                            </div>
                        </div>

                        <div class="p-6 bg-[#0F172A] text-white rounded-xl space-y-3">
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-wider block">Rekomendasi Penanganan</span>
                            <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base sm:text-lg font-bold text-white">Pengikisan Kerak Mesin RIDGID Spiral 360&deg;</h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                Mata pisau spiral berputar mengikis kerak lemak beku tanpa merusak pipa PVC, dilengkapi garansi pelancaran resmi 30 hari.
                            </p>
                            <a :href="waUrl" @click.prevent="redirectWaWithCapture($event)" target="_blank" rel="noopener" class="w-full py-3.5 px-6 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs sm:text-sm rounded-lg flex items-center justify-center transition-colors min-h-[44px]">
                                <span>Konsultasi &amp; Panggil Teknisi Area <span x-text="selectedCity" class="ml-1"></span> (WA 24 Jam)</span>
                            </a>
                        </div>
                    </div>
                </template>

                {{-- RESULT 3: PARAH / DARURAT --}}
                <template x-if="severityCategory === 'high'">
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-red-200 space-y-1.5">
                                <div class="text-red-700 font-bold text-xs uppercase tracking-wider">Analisis Darurat</div>
                                <h3 class="font-bold text-red-950 text-sm sm:text-base">Mampet Total &amp; Risiko Meluap Balik</h3>
                                <p class="text-red-900 text-xs leading-relaxed">
                                    Saluran utama tersumbat total sehingga air limbah berisiko meluap membasahi lantai ruangan.
                                </p>
                            </div>
                            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-1.5">
                                <div class="text-amber-700 font-bold text-xs uppercase tracking-wider">Risiko Bangunan</div>
                                <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">Rembesan Plafon &amp; Bau Limbah</h3>
                                <p class="text-[#475569] text-xs leading-relaxed">
                                    Tekanan air tertahan dapat merembes di sambungan lantai atau plafon tingkat bawah.
                                </p>
                            </div>
                        </div>

                        <div class="p-6 bg-[#0F172A] text-white rounded-xl space-y-3 border border-red-500/40">
                            <span class="text-xs font-bold text-red-400 uppercase tracking-wider block">Rekomendasi Penanganan Cepat</span>
                            <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base sm:text-lg font-bold text-white">
                                <span x-text="selectedCity === 'Palembang (Sumsel)' ? 'Hydro-Jetting Tekanan Tinggi & Penanganan Saluran Utama' : 'Hydro-Jetting Tekanan Tinggi & Pembersihan Jalur Utama'"></span>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                Semprotan tekanan tinggi merontokkan lumpur padat dan lemak pada main-line<span x-show="selectedCity !== 'Palembang (Sumsel)'">, serta dapat dilanjutkan pengecekan jalur visual bila diperlukan (khusus wilayah Jawa &amp; Lampung)</span>.
                            </p>
                            <a :href="waUrl" @click.prevent="redirectWaWithCapture($event)" target="_blank" rel="noopener" class="w-full py-3.5 px-6 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs sm:text-sm rounded-lg flex items-center justify-center transition-colors min-h-[44px]">
                                <span>Panggil Tim Darurat Area <span x-text="selectedCity" class="ml-1"></span> (WA 24 Jam)</span>
                            </a>
                        </div>
                    </div>
                </template>

                {{-- PERBANDINGAN BIAYA --}}
                <div class="mt-8 pt-6 border-t border-[#E2E8F0] space-y-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Perbandingan Ekonomis</span>
                        <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg font-bold text-[#0F172A]">Penanganan Segera vs Ditunda</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div class="p-5 bg-[#FFFFFF] border border-[#059669] rounded-xl space-y-2">
                            <div class="font-bold text-[#0F172A] text-sm">Penanganan Cepat Rootera</div>
                            <ul class="space-y-1.5 text-[#475569]">
                                <li>+ Waktu Pengerjaan: +/- 45–90 Menit</li>
                                <li>+ Metode: Mesin Spiral Rotary tanpa bongkar</li>
                                <li>+ Hasil: Pipa PVC utuh dan garansi pelancaran 30 hari</li>
                                <li>+ Biaya: Estimasi disepakati sebelum pengerjaan</li>
                            </ul>
                        </div>

                        <div class="p-5 bg-[#FFFFFF] border border-red-200 rounded-xl space-y-2">
                            <div class="font-bold text-red-950 text-sm">Risiko Jika Ditunda / Pakai Soda Api</div>
                            <ul class="space-y-1.5 text-red-900">
                                <li>&ndash; Reaksi panas kimia berisiko merusak sambungan PVC</li>
                                <li>&ndash; Rembesan air ke plafon atau dinding lantai bawah</li>
                                <li>&ndash; Biaya bongkar keramik dan penggantian pipa jauh lebih besar</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-[#E2E8F0] flex flex-wrap justify-between items-center gap-3 text-xs">
                    <button type="button" @click="resetQuiz()" class="font-semibold text-[#0F172A] hover:text-[#059669] py-2 px-4 bg-[#FFFFFF] border border-[#E2E8F0] rounded-lg cursor-pointer">
                        Ulangi Diagnosa Dari Awal
                    </button>
                    <span class="text-[#475569] font-medium">
                        Layanan pelancaran pipa ber-garansi 30 hari tanpa bongkar
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- VISUAL DEPOSIT GALLERY --}}
<section class="py-12 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Karakteristik Endapan Nyata</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-bold text-[#0F172A] mt-1">Jenis Penyebab Utama Sumbatan Pipa</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-2">
                <span class="text-xs font-bold text-[#059669]">01 / FATBERG</span>
                <h3 class="font-bold text-[#0F172A] text-sm">Kerak Lemak Mengeras</h3>
                <p class="text-[#475569] text-xs leading-relaxed">
                    Minyak goreng sisa masakan menyatu dengan limbah dapur dan mengkristal menyumbat lebih dari 80% rongga pipa.
                </p>
            </div>
            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-2">
                <span class="text-xs font-bold text-[#059669]">02 / FIBER &amp; SOAP</span>
                <h3 class="font-bold text-[#0F172A] text-sm">Gumpalan Rambut &amp; Sabun</h3>
                <p class="text-[#475569] text-xs leading-relaxed">
                    Serat rontokan rambut kamar mandi terjalin dengan busa sabun membentuk jaring padat penahan air.
                </p>
            </div>
            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-2">
                <span class="text-xs font-bold text-[#059669]">03 / SODA API</span>
                <h3 class="font-bold text-[#0F172A] text-sm">Pipa PVC Meleyot Kimia</h3>
                <p class="text-[#475569] text-xs leading-relaxed">
                    Efek panas tinggi dari siraman soda api berulang yang menyebabkan lem sambungan dan dinding pipa PVC melunak.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ACCORDION SYSTEM FAQ SECTION --}}
<section class="py-14 bg-[#FFFFFF]" x-data="{ activeFaq: null, faqTab: 'all' }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Pusat Edukasi &amp; Tanya-Jawab</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">Pertanyaan Populer Seputar Pipa Mampet</h2>
            <p class="text-[#475569] text-sm max-w-xl mt-1.5">Jawaban teknis untuk menangani gangguan saluran air tanpa bongkar keramik.</p>
        </div>

        <div class="flex flex-wrap gap-2 mb-6">
            <button type="button" @click="faqTab = 'all'" :class="faqTab === 'all' ? 'bg-[#059669] text-white font-semibold' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer min-h-[38px]">Semua FAQ</button>
            <button type="button" @click="faqTab = 'wastafel'" :class="faqTab === 'wastafel' ? 'bg-[#059669] text-white font-semibold' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer min-h-[38px]">Wastafel</button>
            <button type="button" @click="faqTab = 'kloset'" :class="faqTab === 'kloset' ? 'bg-[#059669] text-white font-semibold' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer min-h-[38px]">Kloset WC</button>
            <button type="button" @click="faqTab = 'greasetrap'" :class="faqTab === 'greasetrap' ? 'bg-[#059669] text-white font-semibold' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer min-h-[38px]">Grease Trap B2B</button>
            <button type="button" @click="faqTab = 'talang'" :class="faqTab === 'talang' ? 'bg-[#059669] text-white font-semibold' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer min-h-[38px]">Talang Hujan</button>
        </div>

        <div class="space-y-3">
            @foreach($faqs as $idx => $faq)
            <div x-show="faqTab === 'all' || faqTab === '{{ $faq['category'] ?? 'general' }}'" x-cloak class="bg-[#F8FAFC] rounded-xl border border-[#E2E8F0] overflow-hidden">
                <button type="button" @click="activeFaq = (activeFaq === {{ $idx }} ? null : {{ $idx }})"
                    class="w-full p-4 sm:p-5 text-left font-bold text-[#0F172A] text-sm sm:text-base flex justify-between items-center gap-4 hover:bg-slate-100 transition-colors focus:outline-none min-h-[48px] cursor-pointer">
                    <span>{{ $faq['question'] }}</span>
                    <span class="text-[#059669] font-bold text-base shrink-0" x-text="activeFaq === {{ $idx }} ? '−' : '+'">+</span>
                </button>

                <div x-show="activeFaq === {{ $idx }}" x-cloak x-collapse class="px-5 pb-5 text-xs sm:text-sm text-[#475569] leading-relaxed border-t border-[#E2E8F0] pt-4 bg-[#FFFFFF]">
                    {{ $faq['answer'] }}
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-5 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <div class="font-bold text-[#0F172A] text-sm">Tanpa Bongkar Keramik</div>
                <div class="text-xs text-[#475569] mt-1">Lantai keramik dan dinding rumah tetap utuh</div>
            </div>
            <div class="p-5 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <div class="font-bold text-[#0F172A] text-sm">Respon Cepat Cabang</div>
                <div class="text-xs text-[#475569] mt-1">Tim siaga harian di wilayah cabang utama</div>
            </div>
            <div class="p-5 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <div class="font-bold text-[#0F172A] text-sm">Garansi Pelancaran 30 Hari</div>
                <div class="text-xs text-[#475569] mt-1">Jaminan tuntas untuk pekerjaan pelancaran saluran</div>
            </div>
        </div>
    </div>
</section>
@endsection
