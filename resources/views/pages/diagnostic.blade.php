@extends('layouts.app')

@section('schema-markup')
<?php
$telephone = (string) config('rootera.telephone', '+6281385404000');
$webAppSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Beranda',
                    'item' => url('/'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Cek Kondisi Pipa',
                    'item' => $canonical,
                ],
            ],
        ],
        [
            '@type' => 'WebApplication',
            '@id' => $canonical . '#webapp',
            'url' => $canonical,
            'name' => 'Alat Triage & Diagnosa Kondisi Pipa Mampet - Rootera Plumbing',
            'applicationCategory' => 'UtilitiesApplication',
            'operatingSystem' => 'All',
            'browserRequirements' => 'Requires JavaScript',
            'description' => 'Alat triage mandiri 6 langkah untuk mengidentifikasi indikasi sumbatan pipa vs septic tank penuh, risiko soda api, dan rekomendasi metode pelancaran tanpa bongkar.',
            'provider' => [
                '@type' => 'Plumber',
                '@id' => url('/') . '#organization',
                'name' => 'Rootera Plumbing (PT Jawa Jaya Group)',
                'url' => url('/'),
                'telephone' => $telephone,
                'image' => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Gg. Mawar No.6B.1, RT.7/RW.1, Cijantung, Kec. Ps. Rebo',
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
@php
    $waNumber = (string) config('rootera.whatsapp_number', '6281385404000');
    $telHref = 'tel:' . (string) config('rootera.telephone', '+6281385404000');
    $displayPhone = (string) config('rootera.display_phone', '0813-8540-4000');

    $categoriesJson = collect($categories)->map(function ($c) {
        $slug = (string) (is_array($c) ? ($c['slug'] ?? '') : ($c->slug ?? ''));
        $name = (string) (is_array($c) ? ($c['name'] ?? '') : ($c->name ?? ''));
        $desc = (string) (is_array($c) ? ($c['description'] ?? '') : ($c->description ?? ''));
        $isCctv = str_contains(strtolower($slug . ' ' . $name), 'cctv')
            || str_contains(strtolower($slug), 'kamera')
            || str_contains(strtolower($slug), 'inspeksi');

        return [
            'slug'        => $slug,
            'name'        => $name,
            'description' => $desc !== '' ? $desc : 'Penanganan mekanis saluran pipa tanpa membongkar keramik.',
            'url'         => route('layanan.show', $slug),
            'is_cctv'     => $isCctv,
        ];
    })->values()->all();

    $quickCitySlugs = [
        'jakarta-selatan',
        'tangerang',
        'bekasi',
        'bandung',
        'semarang',
        'yogyakarta',
        'surabaya',
        'bandar-lampung',
        'palembang',
    ];
@endphp

{{-- HERO SECTION & DIAGNOSTIC TRIAGE CONTAINER --}}
<section class="bg-[#FFFFFF] border-b border-[#E2E8F0] pt-10 pb-14 sm:pt-12 sm:pb-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <x-breadcrumbs :items="[
                ['name' => 'Beranda', 'url' => url('/')],
                ['name' => 'Cek Kondisi Pipa', 'url' => '']
            ]" />
        </div>

        <p class="text-xs font-bold uppercase tracking-wider text-[#059669] mb-2">
            Triage Mandiri Saluran Mampet &mdash; 8 Provinsi &amp; {{ count($citiesData) }} Kota/Kabupaten
        </p>

        <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0F172A] leading-[1.15] mb-3 tracking-tight">
            Alat Triage Kondisi Pipa &amp; Saluran Mampet
        </h1>
        <p class="text-[#475569] text-sm sm:text-base max-w-2xl mb-8 leading-relaxed">
            Identifikasi indikasi sumbatan saluran pipa vs septic tank penuh, deteksi risiko cairan soda api, serta rekomendasi penanganan non-destruktif tanpa bongkar keramik dari <strong class="text-[#0F172A]">Rootera Plumbing (PT Jawa Jaya Group)</strong>.
        </p>

        {{-- INTERACTIVE 6-STEP TRIAGE WIDGET (ALPINE.JS) --}}
        <div
            x-data='{
                step: 1,
                hasStarted: false,
                diagnosticRef: "",
                propertyType: null,
                issuePoint: null,
                scope: "single",
                flowSymptom: null,
                duration: null,
                extraSymptoms: [],
                septicAnswer: null,

                cities: @json($citiesData),
                quickSlugs: @json($quickCitySlugs),
                categoriesList: @json($categoriesJson),
                citySearch: "",
                selectedCitySlug: "jakarta-selatan",
                districtsList: [],
                loadingDistricts: false,
                districtFetchFailed: false,
                selectedDistrict: "",
                customDistrict: "",

                contactName: "",
                contactPhone: "",
                isSavingContact: false,
                contactSavedMsg: "",
                contactErrorMsg: "",
                copiedSummary: false,
                attribution: {},

                waPhone: @json($waNumber),
                displayPhone: @json($displayPhone),
                captureUrl: @json(route("diagnostic.capture-lead")),
                csrfToken: @json(csrf_token()),

                init() {
                    this.captureAttribution();
                    this.pushDataLayer("diagnostic_step_view", { diagnostic_step: 1 });
                    if (this.selectedCityObj) {
                        this.fetchDistricts(this.selectedCityObj.slug);
                    }
                },

                captureAttribution() {
                    let stored = {};
                    try {
                        stored = JSON.parse(sessionStorage.getItem("rootera_attribution") || "{}") || {};
                    } catch (e) {
                        stored = {};
                    }
                    const params = new URLSearchParams(window.location.search);
                    const fresh = {};
                    ["utm_source", "utm_medium", "utm_campaign", "utm_term", "gclid"].forEach((k) => {
                        const val = params.get(k);
                        if (val) fresh[k] = val;
                    });
                    const merged = {
                        utm_source: fresh.utm_source || stored.utm_source || "",
                        utm_medium: fresh.utm_medium || stored.utm_medium || "",
                        utm_campaign: fresh.utm_campaign || stored.utm_campaign || "",
                        utm_term: fresh.utm_term || stored.utm_term || "",
                        gclid: fresh.gclid || stored.gclid || "",
                        landing_page: stored.landing_page || (window.location.pathname + window.location.search).slice(0, 255),
                        referrer: stored.referrer || document.referrer || ""
                    };
                    this.attribution = merged;
                    try {
                        sessionStorage.setItem("rootera_attribution", JSON.stringify(merged));
                    } catch (e) {}
                },

                pushDataLayer(eventName, extra = {}) {
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({
                        event: eventName,
                        diagnostic_ref: this.diagnosticRef || null,
                        city_slug: this.selectedCitySlug || null,
                        province_slug: this.selectedCityObj ? this.selectedCityObj.province_slug : null,
                        ...extra
                    });
                },

                markStarted() {
                    if (!this.hasStarted) {
                        this.hasStarted = true;
                        this.pushDataLayer("diagnostic_start");
                    }
                },

                generateRef() {
                    const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
                    let code = "";
                    for (let i = 0; i < 6; i++) {
                        code += chars.charAt(Math.floor(Math.random() * chars.length));
                    }
                    return "RTR-DIAG-" + code;
                },

                goToStep(target) {
                    this.step = target;
                    this.pushDataLayer("diagnostic_step_view", { diagnostic_step: target });
                },

                toggleExtra(val) {
                    if (this.extraSymptoms.includes(val)) {
                        this.extraSymptoms = this.extraSymptoms.filter(v => v !== val);
                    } else {
                        this.extraSymptoms.push(val);
                    }
                },

                get usedSodaApi() {
                    return this.extraSymptoms.includes("soda");
                },

                get showSepticQuestion() {
                    return this.issuePoint === "kloset" || this.scope === "all_lower";
                },

                get isSepticWarning() {
                    if (!this.showSepticQuestion) return false;
                    return this.septicAnswer === "ya" && (this.issuePoint === "kloset" || this.scope === "all_lower");
                },

                get selectedCityObj() {
                    return this.cities.find(c => c.slug === this.selectedCitySlug) || this.cities[0] || null;
                },

                get isSumsel() {
                    const c = this.selectedCityObj;
                    return !!(c && (c.is_sumsel || c.province_slug === "sumatera-selatan"));
                },

                get quickCities() {
                    return this.quickSlugs
                        .map(s => this.cities.find(c => c.slug === s))
                        .filter(Boolean);
                },

                get filteredCities() {
                    const q = (this.citySearch || "").toLowerCase().trim();
                    if (!q) return this.cities.slice(0, 24);
                    return this.cities
                        .filter(c => (c.name + " " + c.display_name + " " + c.province_name).toLowerCase().includes(q))
                        .slice(0, 36);
                },

                async selectCity(city) {
                    if (!city) return;
                    this.selectedCitySlug = city.slug;
                    this.selectedDistrict = "";
                    this.customDistrict = "";
                    await this.fetchDistricts(city.slug);
                },

                async fetchDistricts(citySlug) {
                    this.loadingDistricts = true;
                    this.districtFetchFailed = false;
                    this.districtsList = [];
                    try {
                        const res = await fetch("/cek-kondisi-pipa/kecamatan/" + encodeURIComponent(citySlug), {
                            headers: { "Accept": "application/json" }
                        });
                        if (!res.ok) throw new Error("HTTP " + res.status);
                        const data = await res.json();
                        this.districtsList = Array.isArray(data.districts) ? data.districts : [];
                    } catch (e) {
                        this.districtFetchFailed = true;
                        this.districtsList = [];
                    } finally {
                        this.loadingDistricts = false;
                    }
                },

                get effectiveDistrictName() {
                    if (this.selectedDistrict === "__other__" || this.districtsList.length === 0 || this.districtFetchFailed) {
                        return (this.customDistrict || "").trim();
                    }
                    return (this.selectedDistrict || "").trim();
                },

                get propertyLabel() {
                    const map = {
                        rumah: "Rumah Tinggal / Hunian",
                        fnb: "Kafe / Restoran / F&B",
                        kantor: "Gedung Kantor / Ruko / Komersial",
                        industri: "Pabrik / Gudang / Industri"
                    };
                    return map[this.propertyType] || "Rumah Tinggal / Hunian";
                },

                get issuePointLabel() {
                    const map = {
                        wastafel: "Wastafel / BCP Dapur",
                        floordrain: "Floor Drain Kamar Mandi",
                        kloset: "Kloset / WC Toilet",
                        greasetrap: "Grease Trap (Dapur Komersial)",
                        talang: "Talang / Gutter Air Hujan",
                        got: "Got / Bak Kontrol Luar"
                    };
                    return map[this.issuePoint] || "Saluran Pipa";
                },

                get scopeLabel() {
                    const map = {
                        single: "1 titik saja",
                        same_room: "Beberapa titik di ruangan yang sama",
                        all_lower: "Hampir semua saluran / kloset bawah meluap bersamaan"
                    };
                    return map[this.scope] || "1 titik saja";
                },

                get flowLabel() {
                    const map = {
                        lambat: "Lambat mengalir",
                        mampet: "Tersumbat total",
                        meluap: "Meluap balik (backflow)"
                    };
                    return map[this.flowSymptom] || "-";
                },

                get durationLabel() {
                    const map = {
                        baru: "Baru (< 24 jam)",
                        kumat: "Sering kambuh",
                        lama: "Sudah lama & berulang berat"
                    };
                    return map[this.duration] || "-";
                },

                get totalScore() {
                    let s = 0;
                    if (this.issuePoint === "floordrain") s += 1;
                    else if (this.issuePoint === "wastafel" || this.issuePoint === "talang") s += 2;
                    else if (this.issuePoint === "kloset" || this.issuePoint === "greasetrap" || this.issuePoint === "got") s += 3;

                    if (this.scope === "single") s += 1;
                    else if (this.scope === "same_room") s += 2;
                    else if (this.scope === "all_lower") s += 3;

                    if (this.flowSymptom === "lambat") s += 1;
                    else if (this.flowSymptom === "mampet") s += 2;
                    else if (this.flowSymptom === "meluap") s += 3;

                    if (this.duration === "baru") s += 1;
                    else if (this.duration === "kumat") s += 2;
                    else if (this.duration === "lama") s += 3;

                    return Math.min(12, Math.max(1, s));
                },

                get severityLevel() {
                    if (this.isSepticWarning) return "SEPTIC";
                    if (this.totalScore <= 5) return "RINGAN";
                    if (this.totalScore <= 8) return "SEDANG";
                    return "BERAT";
                },

                get severityBarWidth() {
                    if (this.totalScore <= 5) return 38;
                    if (this.totalScore <= 8) return 70;
                    return 95;
                },

                get relevantCategories() {
                    const mapByIssue = {
                        wastafel: ["wastafel-mampet", "pipa-mampet"],
                        floordrain: ["kamar-mandi-mampet", "pipa-mampet"],
                        kloset: ["wc-toilet-mampet", "pipa-mampet"],
                        greasetrap: ["pipa-industri-pabrik", "wastafel-mampet"],
                        talang: ["got-saluran-pembuangan", "pipa-mampet"],
                        got: ["got-saluran-pembuangan", "pipa-mampet"]
                    };
                    let slugs = [...(mapByIssue[this.issuePoint] || ["pipa-mampet"])];
                    if ((this.propertyType === "fnb" || this.propertyType === "industri" || this.propertyType === "kantor") && !slugs.includes("pipa-industri-pabrik")) {
                        slugs.unshift("pipa-industri-pabrik");
                    }
                    if (!this.isSumsel && this.severityLevel === "BERAT" && !slugs.includes("inspeksi-pipa-kamera")) {
                        slugs.push("inspeksi-pipa-kamera");
                    }
                    return this.categoriesList
                        .filter(c => !(this.isSumsel && c.is_cctv))
                        .filter(c => slugs.includes(c.slug))
                        .slice(0, 2);
                },

                get refTag() {
                    const srcRaw = (this.attribution.utm_source || "").toLowerCase();
                    let srcCode = "WEB";
                    if (this.attribution.gclid || srcRaw.includes("google")) srcCode = "GADS";
                    else if (srcRaw.includes("fb") || srcRaw.includes("ig") || srcRaw.includes("meta")) srcCode = "META";
                    else if (srcRaw) srcCode = srcRaw.replace(/[^a-z0-9]/g, "").slice(0, 5).toUpperCase() || "UTM";

                    const slugPart = (this.selectedCityObj ? this.selectedCityObj.slug : "ID")
                        .replace(/^kabupaten-/, "")
                        .replace(/[^a-z0-9]/gi, "")
                        .slice(0, 4)
                        .toUpperCase();

                    return `[REF:DIAG-${srcCode}-${slugPart}]`;
                },

                get summaryText() {
                    const c = this.selectedCityObj;
                    const cityStr = c ? c.display_name : "Indonesia";
                    const provStr = c ? c.province_name : "";
                    const distStr = this.effectiveDistrictName;
                    const locFull = [distStr ? "Kec. " + distStr : "", cityStr, provStr].filter(Boolean).join(", ");
                    const extras = [];
                    if (this.extraSymptoms.includes("gluk")) extras.push("Suara gluk-gluk");
                    if (this.extraSymptoms.includes("bau")) extras.push("Bau gas limbah");
                    if (this.usedSodaApi) extras.push("Pernah tuang soda api/kimia");

                    const lines = [
                        `Kode Ref: ${this.diagnosticRef || "-"}`,
                        `Properti: ${this.propertyLabel}`,
                        `Titik & Cakupan: ${this.issuePointLabel} (${this.scopeLabel})`,
                        `Gejala & Durasi: ${this.flowLabel}, ${this.durationLabel}` + (extras.length ? ` | Tambahan: ${extras.join(", ")}` : ""),
                        `Hasil Triage: ${this.isSepticWarning ? "Indikasi Septic Tank Penuh (Bukan Sedot WC)" : this.severityLevel + " (Skor " + this.totalScore + "/12)"}`,
                        `Lokasi: ${locFull}`
                    ];
                    if (this.usedSodaApi) {
                        lines.push("Riwayat Soda Api: Ya (perlu pengecekan kondisi sambungan PVC)");
                    }
                    return lines.join("\n");
                },

                get waUrl() {
                    const closing = this.isSepticWarning
                        ? "Saya ingin tanya ciri gejala untuk memastikan ini sumbatan pipa atau septic tank penuh."
                        : (this.isSumsel
                            ? "Mohon jadwal pengecekan dan pelancaran saluran teknisi terdekat untuk area tersebut."
                            : "Mohon jadwal pengecekan saluran dan estimasi penanganan teknisi terdekat untuk area tersebut.");

                    const msg = [
                        "Halo Rootera Plumbing, berikut hasil triage saluran pipa saya:",
                        "",
                        this.summaryText,
                        "",
                        closing,
                        this.refTag
                    ].join("\n");

                    return "https://wa.me/" + this.waPhone + "?text=" + encodeURIComponent(msg);
                },

                buildCapturePayload() {
                    const c = this.selectedCityObj;
                    return {
                        diagnostic_ref: this.diagnosticRef,
                        name: (this.contactName || "").trim() || null,
                        phone: (this.contactPhone || "").trim() || null,
                        city_name: c ? c.display_name : "Umum",
                        city_slug: c ? c.slug : null,
                        province_slug: c ? c.province_slug : null,
                        district_name: this.effectiveDistrictName || null,
                        property_type: this.propertyLabel,
                        issue_point: this.issuePointLabel,
                        pipe_location: this.issuePointLabel,
                        scope: this.scopeLabel,
                        flow_symptom: this.flowLabel,
                        duration: this.durationLabel,
                        severity: this.severityLevel,
                        severity_label: this.severityLevel,
                        severity_score: this.totalScore,
                        is_septic_warning: this.isSepticWarning,
                        used_soda_api: this.usedSodaApi,
                        utm_source: this.attribution.utm_source || null,
                        utm_medium: this.attribution.utm_medium || null,
                        utm_campaign: this.attribution.utm_campaign || null,
                        utm_term: this.attribution.utm_term || null,
                        gclid: this.attribution.gclid || null,
                        landing_page: this.attribution.landing_page || null,
                        attribution_meta: {
                            referrer: this.attribution.referrer || null,
                            extra_symptoms: this.extraSymptoms,
                            septic_answer: this.septicAnswer,
                            is_sumsel: this.isSumsel
                        }
                    };
                },

                async saveLead(keepalive = false) {
                    if (!this.diagnosticRef) {
                        this.diagnosticRef = this.generateRef();
                    }
                    try {
                        const res = await fetch(this.captureUrl, {
                            method: "POST",
                            keepalive: keepalive,
                            headers: {
                                "Content-Type": "application/json",
                                "Accept": "application/json",
                                "X-CSRF-TOKEN": this.csrfToken
                            },
                            body: JSON.stringify(this.buildCapturePayload())
                        });
                        return res.ok;
                    } catch (e) {
                        return false;
                    }
                },

                async finishAndShowReport() {
                    if (!this.diagnosticRef) {
                        this.diagnosticRef = this.generateRef();
                    }
                    this.step = 6;
                    this.pushDataLayer("diagnostic_complete", {
                        severity: this.severityLevel,
                        is_septic_warning: this.isSepticWarning,
                        used_soda_api: this.usedSodaApi
                    });
                    await this.saveLead(false);
                },

                async saveOptionalContact() {
                    this.contactSavedMsg = "";
                    this.contactErrorMsg = "";
                    const cleanDigits = (this.contactPhone || "").replace(/[^0-9]/g, "");
                    if (cleanDigits.length < 8) {
                        this.contactErrorMsg = "Masukkan nomor WhatsApp aktif minimal 8 digit angka.";
                        return;
                    }
                    this.isSavingContact = true;
                    const ok = await this.saveLead(false);
                    this.isSavingContact = false;
                    if (ok) {
                        this.contactSavedMsg = "Data tersimpan (" + this.diagnosticRef + "). Tim CS kami dapat menghubungi nomor Anda.";
                    } else {
                        this.contactErrorMsg = "Gagal menyimpan data sementara. Silakan langsung klik tombol WhatsApp di bawah.";
                    }
                },

                onWaClick() {
                    this.pushDataLayer("diagnostic_wa_click", {
                        severity: this.severityLevel,
                        is_septic_warning: this.isSepticWarning
                    });
                    this.saveLead(true);
                },

                async copySummary() {
                    const text = this.summaryText + "\n" + this.refTag;
                    try {
                        await navigator.clipboard.writeText(text);
                    } catch (e) {
                        const ta = document.createElement("textarea");
                        ta.value = text;
                        ta.style.position = "fixed";
                        ta.style.opacity = "0";
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand("copy");
                        document.body.removeChild(ta);
                    }
                    this.copiedSummary = true;
                    this.pushDataLayer("diagnostic_copy_summary", { severity: this.severityLevel });
                    setTimeout(() => { this.copiedSummary = false; }, 3000);
                },

                resetQuiz() {
                    this.step = 1;
                    this.hasStarted = false;
                    this.diagnosticRef = "";
                    this.propertyType = null;
                    this.issuePoint = null;
                    this.scope = "single";
                    this.flowSymptom = null;
                    this.duration = null;
                    this.extraSymptoms = [];
                    this.septicAnswer = null;
                    this.contactName = "";
                    this.contactPhone = "";
                    this.contactSavedMsg = "";
                    this.contactErrorMsg = "";
                    this.copiedSummary = false;
                }
            }'
            class="bg-[#F8FAFC] rounded-xl p-5 sm:p-8 text-[#0F172A] border border-[#E2E8F0]">

            {{-- FAST-TRACK EMERGENCY CALL / WA BANNER --}}
            <div class="mb-6 p-4 rounded-xl bg-[#0F172A] text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="font-bold text-xs sm:text-sm uppercase tracking-wide text-emerald-400">Saluran Meluap Darurat Sekarang?</div>
                    <div class="text-xs text-slate-300 mt-0.5">Lewati form triage dan langsung hubungi tim siaga 24 jam ({{ $displayPhone }}).</div>
                </div>
                <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
                    <a href="{{ $telHref }}" class="flex-1 sm:flex-initial px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs rounded-lg border border-slate-700 text-center transition-colors min-h-[40px] flex items-center justify-center">
                        <span>Telepon</span>
                    </a>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Rootera Plumbing, saluran pipa saya meluap darurat, butuh teknisi secepatnya.') }}" target="_blank" rel="noopener noreferrer" class="flex-1 sm:flex-initial px-4 py-2.5 bg-[#059669] hover:bg-[#047857] text-white font-semibold text-xs rounded-lg text-center transition-colors min-h-[40px] flex items-center justify-center">
                        <span>WA Darurat</span>
                    </a>
                </div>
            </div>

            {{-- PROGRESS BAR INDICATOR --}}
            <div x-show="step <= 5" class="mb-6">
                <div class="flex justify-between items-center text-xs font-bold text-[#475569] uppercase tracking-wider mb-2">
                    <span x-text="step === 5 ? 'Langkah 5 dari 5: Pilih Lokasi Cabang' : 'Langkah ' + step + ' dari 5'">Langkah 1 dari 5</span>
                    <span x-text="Math.round((step / 5) * 100) + '% Selesai'">20% Selesai</span>
                </div>
                <div class="w-full bg-[#FFFFFF] rounded-full h-2.5 overflow-hidden border border-[#E2E8F0]">
                    <div class="bg-[#059669] h-full rounded-full transition-all duration-300" :style="'width: ' + (step * 20) + '%'"></div>
                </div>
            </div>

            {{-- STEP 1: JENIS PROPERTI --}}
            <div x-show="step === 1">
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    1. Apa jenis bangunan atau properti yang mengalami kendala?
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Jenis properti menentukan kapasitas mesin dan pendekatan teknis pembersihan:</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                    <button type="button" @click="propertyType = 'rumah'; markStarted()"
                        :class="propertyType === 'rumah' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Rumah Tinggal / Hunian</span>
                            <span x-show="propertyType === 'rumah'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Rumah tapak, klaster perumahan, kontrakan, atau kos</div>
                    </button>

                    <button type="button" @click="propertyType = 'fnb'; markStarted()"
                        :class="propertyType === 'fnb' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Kafe / Restoran / F&amp;B</span>
                            <span x-show="propertyType === 'fnb'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Dapur kuliner, tenant food court, cloud kitchen, atau katering</div>
                    </button>

                    <button type="button" @click="propertyType = 'kantor'; markStarted()"
                        :class="propertyType === 'kantor' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Gedung Kantor / Ruko / Komersial</span>
                            <span x-show="propertyType === 'kantor'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Ruko bertingkat, klinik, sekolah, hotel, atau apartemen</div>
                    </button>

                    <button type="button" @click="propertyType = 'industri'; markStarted()"
                        :class="propertyType === 'industri' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Pabrik / Gudang / Industri</span>
                            <span x-show="propertyType === 'industri'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Jalur limbah produksi, kantin pabrik, atau pipa berdiameter besar</div>
                    </button>
                </div>

                <div class="flex justify-end">
                    <button type="button" :disabled="!propertyType" @click="goToStep(2)"
                        :class="propertyType ? 'bg-[#059669] hover:bg-[#047857] text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        class="px-6 py-3 rounded-lg font-semibold text-xs sm:text-sm transition-colors min-h-[44px]">
                        Lanjut ke Langkah 2 &rarr;
                    </button>
                </div>
            </div>

            {{-- STEP 2: TITIK & CAKUPAN SUMBATAN --}}
            <div x-show="step === 2" x-cloak>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    2. Di mana titik saluran yang bermasalah dan seberapa luas dampaknya?
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Pilih lokasi titik utama lalu tentukan cakupan saluran yang terdampak:</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-6">
                    <button type="button" @click="issuePoint = 'wastafel'"
                        :class="issuePoint === 'wastafel' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Wastafel / BCP Dapur</span>
                            <span x-show="issuePoint === 'wastafel'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Pembekuan minyak goreng &amp; sisa makanan P-trap</div>
                    </button>

                    <button type="button" @click="issuePoint = 'floordrain'"
                        :class="issuePoint === 'floordrain' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Floor Drain Kamar Mandi</span>
                            <span x-show="issuePoint === 'floordrain'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Gumpalan serat rambut &amp; kerak sabun mengeras</div>
                    </button>

                    <button type="button" @click="issuePoint = 'kloset'"
                        :class="issuePoint === 'kloset' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Kloset / WC Toilet</span>
                            <span x-show="issuePoint === 'kloset'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Air kloset meluap, tisu basah, atau benda padat</div>
                    </button>

                    <button type="button" @click="issuePoint = 'greasetrap'"
                        :class="issuePoint === 'greasetrap' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Grease Trap Dapur Komersial</span>
                            <span x-show="issuePoint === 'greasetrap'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Penumpukan lemak jenuh pada bak pemisah minyak</div>
                    </button>

                    <button type="button" @click="issuePoint = 'talang'"
                        :class="issuePoint === 'talang' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Talang / Gutter Air Hujan</span>
                            <span x-show="issuePoint === 'talang'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Tumpukan daun kering, lumut atap, &amp; pasir halus</div>
                    </button>

                    <button type="button" @click="issuePoint = 'got'"
                        :class="issuePoint === 'got' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="p-4 border rounded-xl text-left transition-colors cursor-pointer">
                        <div class="font-bold text-[#0F172A] text-sm flex items-center justify-between gap-2">
                            <span>Got / Bak Kontrol Luar</span>
                            <span x-show="issuePoint === 'got'" x-cloak class="text-[#059669] font-bold text-[11px]">Dipilih</span>
                        </div>
                        <div class="text-xs text-[#475569] mt-1">Sedimen lumpur, kerak lemak luar, atau akar pohon</div>
                    </button>
                </div>

                <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 mb-6">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-3">Cakupan Saluran yang Terdampak:</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <button type="button" @click="scope = 'single'"
                            :class="scope === 'single' ? 'border-[#059669] bg-emerald-50/70 text-[#0F172A] font-bold' : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] hover:border-[#059669]'"
                            class="p-3 border rounded-lg text-xs text-left transition-colors cursor-pointer">
                            1 titik saja
                        </button>
                        <button type="button" @click="scope = 'same_room'"
                            :class="scope === 'same_room' ? 'border-[#059669] bg-emerald-50/70 text-[#0F172A] font-bold' : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] hover:border-[#059669]'"
                            class="p-3 border rounded-lg text-xs text-left transition-colors cursor-pointer">
                            Beberapa titik di ruangan yang sama
                        </button>
                        <button type="button" @click="scope = 'all_lower'"
                            :class="scope === 'all_lower' ? 'border-amber-600 bg-amber-50/70 text-amber-950 font-bold' : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] hover:border-amber-500'"
                            class="p-3 border rounded-lg text-xs text-left transition-colors cursor-pointer">
                            Hampir semua saluran / kloset bawah meluap bersamaan
                        </button>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <button type="button" @click="goToStep(1)" class="text-xs font-semibold text-[#475569] hover:text-[#0F172A] cursor-pointer">&larr; Kembali</button>
                    <button type="button" :disabled="!issuePoint" @click="goToStep(3)"
                        :class="issuePoint ? 'bg-[#059669] hover:bg-[#047857] text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        class="px-6 py-3 rounded-lg font-semibold text-xs sm:text-sm transition-colors min-h-[44px]">
                        Lanjut ke Langkah 3 &rarr;
                    </button>
                </div>
            </div>

            {{-- STEP 3: KONDISI ALIRAN & DURASI --}}
            <div x-show="step === 3" x-cloak>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    3. Bagaimana kondisi aliran air dan sudah berapa lama terjadi?
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Pilih tingkat hambatan aliran serta durasi keluhan saat ini:</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="space-y-2.5">
                        <div class="text-xs font-bold uppercase tracking-wider text-[#0F172A]">A. Kondisi Aliran Air</div>
                        <button type="button" @click="flowSymptom = 'lambat'"
                            :class="flowSymptom === 'lambat' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                            class="w-full p-3.5 border rounded-xl text-left transition-colors cursor-pointer">
                            <div class="font-bold text-[#0F172A] text-sm">Lambat Mengalir</div>
                            <div class="text-xs text-[#475569] mt-0.5">Air menggenang sejenak lalu surut perlahan</div>
                        </button>
                        <button type="button" @click="flowSymptom = 'mampet'"
                            :class="flowSymptom === 'mampet' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                            class="w-full p-3.5 border rounded-xl text-left transition-colors cursor-pointer">
                            <div class="font-bold text-[#0F172A] text-sm">Tersumbat Total</div>
                            <div class="text-xs text-[#475569] mt-0.5">Air menggenang penuh dan tidak turun sama sekali</div>
                        </button>
                        <button type="button" @click="flowSymptom = 'meluap'"
                            :class="flowSymptom === 'meluap' ? 'border-red-600 bg-red-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-red-500'"
                            class="w-full p-3.5 border rounded-xl text-left transition-colors cursor-pointer">
                            <div class="font-bold text-red-950 text-sm">Meluap Balik (Backflow)</div>
                            <div class="text-xs text-red-800 mt-0.5">Air naik kembali dari floor drain atau bak kontrol saat kran lain dibuka</div>
                        </button>
                    </div>

                    <div class="space-y-2.5">
                        <div class="text-xs font-bold uppercase tracking-wider text-[#0F172A]">B. Durasi Keluhan</div>
                        <button type="button" @click="duration = 'baru'"
                            :class="duration === 'baru' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                            class="w-full p-3.5 border rounded-xl text-left transition-colors cursor-pointer">
                            <div class="font-bold text-[#0F172A] text-sm">Baru (&lt; 24 Jam)</div>
                            <div class="text-xs text-[#475569] mt-0.5">Sumbatan baru muncul hari ini secara mendadak</div>
                        </button>
                        <button type="button" @click="duration = 'kumat'"
                            :class="duration === 'kumat' ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                            class="w-full p-3.5 border rounded-xl text-left transition-colors cursor-pointer">
                            <div class="font-bold text-[#0F172A] text-sm">Sering Kambuh</div>
                            <div class="text-xs text-[#475569] mt-0.5">Kadang surut sebentar lalu mampet kembali dalam hitungan hari</div>
                        </button>
                        <button type="button" @click="duration = 'lama'"
                            :class="duration === 'lama' ? 'border-red-600 bg-red-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-red-500'"
                            class="w-full p-3.5 border rounded-xl text-left transition-colors cursor-pointer">
                            <div class="font-bold text-red-950 text-sm">Sudah Lama &amp; Berulang Berat</div>
                            <div class="text-xs text-red-800 mt-0.5">Sudah lebih dari 1 minggu atau menahun dan berisiko rembes</div>
                        </button>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <button type="button" @click="goToStep(2)" class="text-xs font-semibold text-[#475569] hover:text-[#0F172A] cursor-pointer">&larr; Kembali</button>
                    <button type="button" :disabled="!flowSymptom || !duration" @click="goToStep(4)"
                        :class="(flowSymptom && duration) ? 'bg-[#059669] hover:bg-[#047857] text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        class="px-6 py-3 rounded-lg font-semibold text-xs sm:text-sm transition-colors min-h-[44px]">
                        Lanjut ke Langkah 4 &rarr;
                    </button>
                </div>
            </div>

            {{-- STEP 4: GEJALA TAMBAHAN, SODA API, & FILTER SEDOT WC KONDISIONAL --}}
            <div x-show="step === 4" x-cloak>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    4. Gejala tambahan &amp; riwayat penanganan sebelumnya
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Centang kondisi yang sesuai (boleh pilih lebih dari satu, atau lewati jika tidak ada):</p>

                <div class="space-y-3 mb-6">
                    <button type="button" @click="toggleExtra('gluk')"
                        :class="extraSymptoms.includes('gluk') ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="w-full p-4 border rounded-xl text-left transition-colors flex items-center justify-between gap-3 cursor-pointer">
                        <div>
                            <div class="font-bold text-[#0F172A] text-sm">Suara &ldquo;gluk-gluk&rdquo; atau gelembung udara di saluran lain</div>
                            <div class="text-xs text-[#475569] mt-0.5">Menandakan kantong udara terjepit penyempitan rongga pipa</div>
                        </div>
                        <span class="w-5 h-5 rounded border flex items-center justify-center shrink-0 text-xs font-bold"
                              :class="extraSymptoms.includes('gluk') ? 'bg-[#059669] border-[#059669] text-white' : 'border-slate-300 bg-white text-transparent'">
                            ✓
                        </span>
                    </button>

                    <button type="button" @click="toggleExtra('bau')"
                        :class="extraSymptoms.includes('bau') ? 'border-[#059669] bg-emerald-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-[#059669]'"
                        class="w-full p-4 border rounded-xl text-left transition-colors flex items-center justify-between gap-3 cursor-pointer">
                        <div>
                            <div class="font-bold text-[#0F172A] text-sm">Bau gas atau aroma got tajam dari lubang saluran</div>
                            <div class="text-xs text-[#475569] mt-0.5">Penumpukan endapan organik membusuk atau perangkap air (water seal) kering</div>
                        </div>
                        <span class="w-5 h-5 rounded border flex items-center justify-center shrink-0 text-xs font-bold"
                              :class="extraSymptoms.includes('bau') ? 'bg-[#059669] border-[#059669] text-white' : 'border-slate-300 bg-white text-transparent'">
                            ✓
                        </span>
                    </button>

                    <button type="button" @click="toggleExtra('soda')"
                        :class="extraSymptoms.includes('soda') ? 'border-amber-600 bg-amber-50/70' : 'border-[#E2E8F0] bg-[#FFFFFF] hover:border-amber-500'"
                        class="w-full p-4 border rounded-xl text-left transition-colors flex items-center justify-between gap-3 cursor-pointer">
                        <div>
                            <div class="font-bold text-amber-950 text-sm">Pernah menuang soda api / cairan kimia pembersih pipa</div>
                            <div class="text-xs text-amber-800 mt-0.5">Saluran tetap mampet atau justru makin melambat sesudah pemakaian cairan kimia</div>
                        </div>
                        <span class="w-5 h-5 rounded border flex items-center justify-center shrink-0 text-xs font-bold"
                              :class="extraSymptoms.includes('soda') ? 'bg-amber-600 border-amber-600 text-white' : 'border-slate-300 bg-white text-transparent'">
                            ✓
                        </span>
                    </button>
                </div>

                {{-- Immediate Safety Warning for Soda Api --}}
                <div x-show="usedSodaApi" x-cloak class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-600 border-y border-r border-amber-200 rounded-r-xl text-amber-950 text-xs sm:text-sm leading-relaxed">
                    <strong>Peringatan Keselamatan Soda Api:</strong> Reaksi panas eksotermis (&gt;90&deg;C) dari soda api berisiko melunakkan pipa PVC dan memadatkan lemak menjadi kerak keras. <strong>Jangan menuang cairan kimia tambahan lagi</strong> agar teknisi dapat membersihkan jalur secara aman tanpa melukai tangan atau sambungan pipa.
                </div>

                {{-- Conditional Septic Tank Filter Question --}}
                <div x-show="showSepticQuestion" x-cloak class="mb-6 p-5 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl space-y-3">
                    <div>
                        <span class="inline-block px-2 py-0.5 rounded bg-[#F8FAFC] border border-[#E2E8F0] text-[#0F172A] text-[10px] font-bold uppercase tracking-wider mb-1.5">
                            Pemeriksaan Pembeda Septic Tank
                        </span>
                        <h3 class="font-bold text-sm sm:text-base text-[#0F172A]">
                            Apakah septic tank belum dikuras lebih dari 2&ndash;3 tahun atau area tanah/resapan sekitar tampak becek &amp; berbau?
                        </h3>
                        <p class="text-xs text-[#475569] mt-0.5">Rootera Plumbing khusus menangani pelancaran pipa tersumbat (bukan sedot WC). Pertanyaan ini membantu memastikan solusi yang tepat untuk Anda.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <button type="button" @click="septicAnswer = 'ya'"
                            :class="septicAnswer === 'ya' ? 'border-amber-600 bg-amber-50 text-amber-950 font-bold' : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] hover:border-amber-500'"
                            class="p-3 border rounded-lg text-xs text-center transition-colors cursor-pointer">
                            Ya (Lebih dari 2–3 thn / resapan becek)
                        </button>
                        <button type="button" @click="septicAnswer = 'tidak'"
                            :class="septicAnswer === 'tidak' ? 'border-[#059669] bg-emerald-50 text-[#0F172A] font-bold' : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] hover:border-[#059669]'"
                            class="p-3 border rounded-lg text-xs text-center transition-colors cursor-pointer">
                            Tidak (Baru dikuras / resapan kering)
                        </button>
                        <button type="button" @click="septicAnswer = 'tidak_tahu'"
                            :class="septicAnswer === 'tidak_tahu' ? 'border-[#059669] bg-emerald-50 text-[#0F172A] font-bold' : 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] hover:border-[#059669]'"
                            class="p-3 border rounded-lg text-xs text-center transition-colors cursor-pointer">
                            Tidak tahu / belum cek
                        </button>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <button type="button" @click="goToStep(3)" class="text-xs font-semibold text-[#475569] hover:text-[#0F172A] cursor-pointer">&larr; Kembali</button>
                    <button type="button" :disabled="showSepticQuestion && !septicAnswer" @click="goToStep(5)"
                        :class="(!showSepticQuestion || septicAnswer) ? 'bg-[#059669] hover:bg-[#047857] text-white cursor-pointer' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                        class="px-6 py-3 rounded-lg font-semibold text-xs sm:text-sm transition-colors min-h-[44px]">
                        Lanjut Pilih Lokasi &rarr;
                    </button>
                </div>
            </div>

            {{-- STEP 5: PILIH LOKASI CABANG (8 PROVINSI / 137 KOTA + KECAMATAN AJAX) --}}
            <div x-show="step === 5" x-cloak>
                <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-2xl font-bold text-[#0F172A] mb-1">
                    5. Pilih kota &amp; kecamatan lokasi properti Anda
                </h2>
                <p class="text-[#475569] text-xs sm:text-sm mb-5">Tersedia di seluruh 8 provinsi &amp; {{ count($citiesData) }} kota/kabupaten operasional Rootera Plumbing:</p>

                {{-- Quick Chips Hub Utama --}}
                <div class="mb-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-2">Akses Cepat Hub Utama:</div>
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="qc in quickCities" :key="qc.slug">
                            <button type="button" @click="selectCity(qc)"
                                :class="selectedCitySlug === qc.slug ? 'bg-[#0F172A] text-white border-[#0F172A]' : 'bg-[#FFFFFF] text-[#0F172A] border-[#E2E8F0] hover:border-[#059669]'"
                                class="px-3 py-1.5 border rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                                <span x-text="qc.name"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Instant Search Input --}}
                <div class="mb-3">
                    <label for="diagnosticCitySearch" class="sr-only">Cari nama kota, kabupaten, atau provinsi</label>
                    <input id="diagnosticCitySearch"
                           type="text"
                           x-model="citySearch"
                           placeholder="Ketik nama kota/kabupaten/provinsi (mis. Banyuwangi, Pandeglang, Bandung, Lampung)..."
                           class="w-full px-4 py-3 bg-[#FFFFFF] border border-[#E2E8F0] focus:border-[#059669] rounded-lg text-xs sm:text-sm text-[#0F172A] placeholder:text-slate-400 outline-none">
                </div>

                {{-- City Selection Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 max-h-60 overflow-y-auto p-1 mb-5">
                    <template x-for="city in filteredCities" :key="city.slug">
                        <button type="button" @click="selectCity(city)"
                            :class="selectedCitySlug === city.slug ? 'bg-[#059669] text-white border-[#059669]' : 'bg-[#FFFFFF] text-[#0F172A] border-[#E2E8F0] hover:border-[#059669]'"
                            class="p-2.5 border rounded-lg text-left transition-colors cursor-pointer">
                            <div class="text-xs font-bold truncate" x-text="city.display_name"></div>
                            <div class="text-[10px] truncate" :class="selectedCitySlug === city.slug ? 'text-emerald-100' : 'text-[#475569]'" x-text="city.province_name"></div>
                        </button>
                    </template>
                    <div x-show="filteredCities.length === 0" x-cloak class="col-span-full p-4 bg-[#FFFFFF] border border-[#E2E8F0] rounded-lg text-xs text-[#475569] text-center">
                        Kota tidak ditemukan dalam daftar pencarian. Coba hapus kata kunci atau pilih hub terdekat di atas.
                    </div>
                </div>

                {{-- Optional District Selector (via /cek-kondisi-pipa/kecamatan/{slug}) --}}
                <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-4 mb-5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label for="diagnosticDistrictSelect" class="text-xs font-bold text-[#0F172A]">
                            Kecamatan / Area Spesifik (Opsional)
                        </label>
                        <span x-show="loadingDistricts" x-cloak class="text-[11px] font-semibold text-[#059669]">Memuat daftar kecamatan...</span>
                    </div>

                    <div x-show="districtsList.length > 0 && !districtFetchFailed" x-cloak>
                        <select id="diagnosticDistrictSelect"
                                x-model="selectedDistrict"
                                class="w-full px-3.5 py-2.5 bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#059669] rounded-lg text-xs sm:text-sm text-[#0F172A] outline-none">
                            <option value="" x-text="selectedCityObj ? ('-- Pilih Kecamatan di ' + selectedCityObj.name + ' (Opsional) --') : '-- Pilih Kecamatan (Opsional) --'">-- Pilih Kecamatan (Opsional) --</option>
                            <template x-for="d in districtsList" :key="d.slug">
                                <option :value="d.name" x-text="d.name"></option>
                            </template>
                            <option value="__other__">Kecamatan Lainnya (Ketik Manual)</option>
                        </select>
                    </div>

                    <div x-show="selectedDistrict === '__other__' || districtsList.length === 0 || districtFetchFailed" x-cloak>
                        <input type="text"
                               x-model="customDistrict"
                               placeholder="Ketik nama kecamatan / kelurahan lokasi Anda (opsional)..."
                               class="w-full px-3.5 py-2.5 bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#059669] rounded-lg text-xs sm:text-sm text-[#0F172A] placeholder:text-slate-400 outline-none">
                    </div>
                </div>

                {{-- Selected City Status & Sumsel Non-CCTV Guardrail Badge --}}
                <div x-show="selectedCityObj" class="p-4 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl space-y-2 mb-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs font-bold text-[#0F172A]">
                            Cabang Terpilih: <span class="text-[#059669]" x-text="selectedCityObj ? selectedCityObj.display_name + ' (' + selectedCityObj.province_name + ')' : ''"></span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-[#059669] text-[10px] font-bold uppercase tracking-wider">
                            Cabang Aktif · Standby 24 Jam
                        </span>
                    </div>
                    <div class="text-xs text-[#475569] leading-relaxed">
                        <span>Estimasi kedatangan teknisi: <strong class="text-[#0F172A]" x-text="selectedCityObj ? selectedCityObj.estimated_arrival : '25-60 Menit'"></strong>.</span>
                        <span x-show="!isSumsel"> Layanan tersedia: pelancaran mekanis RIDGID spiral &amp; hydro-jetting (serta opsi diagnostik kamera CCTV tanpa garansi bila diperlukan).</span>
                        <span x-show="isSumsel" x-cloak> Layanan tersedia: pelancaran mekanis RIDGID spiral &amp; hydro-jetting tanpa bongkar lantai (khusus saluran pipa &amp; drainase mampet).</span>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <button type="button" @click="goToStep(4)" class="text-xs font-semibold text-[#475569] hover:text-[#0F172A] cursor-pointer">&larr; Kembali</button>
                    <button type="button" :disabled="!selectedCityObj" @click="finishAndShowReport()"
                        class="px-6 py-3 bg-[#059669] hover:bg-[#047857] text-white rounded-lg font-semibold text-xs sm:text-sm transition-colors cursor-pointer min-h-[44px]">
                        Tampilkan Laporan Triage
                    </button>
                </div>
            </div>

            {{-- STEP 6: LAPORAN TRIAGE TEKNIS (BRANCH A: SEPTIC TANK vs BRANCH B: SUMBATAN PIPA) --}}
            <div x-show="step === 6" x-cloak>
                <div class="mb-6 pb-4 border-b border-[#E2E8F0] flex flex-wrap justify-between items-center gap-3">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Laporan Triage Teknis</span>
                        <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl sm:text-2xl font-bold text-[#0F172A]">Hasil Analisis Kondisi Saluran</h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 bg-[#FFFFFF] text-[#059669] font-bold text-xs rounded border border-emerald-200" x-text="'Ref: ' + (diagnosticRef || 'RTR-DIAG')"></span>
                        <span class="px-3 py-1 bg-[#FFFFFF] text-[#0F172A] font-semibold text-xs rounded border border-[#E2E8F0]" x-text="selectedCityObj ? selectedCityObj.display_name : ''"></span>
                    </div>
                </div>

                {{-- Peringatan Soda Api (Wajib tampil di Ringan, Sedang, Berat, maupun Branch A bila pernah menuang soda api) --}}
                <div x-show="usedSodaApi" x-cloak class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-600 border-y border-r border-amber-200 rounded-r-xl text-amber-950 text-xs sm:text-sm leading-relaxed">
                    <strong>Perhatian Riwayat Soda Api / Cairan Kimia:</strong> Anda melaporkan pernah menuang soda api ke saluran. Hentikan pemakaian bahan kimia tambahan agar sambungan PVC tidak melengkung akibat panas berlebih, dan informasikan kondisi ini kepada teknisi sebelum pembongkaran sumbatan dimulai.
                </div>

                {{-- BRANCH A: INDIKASI SEPTIC TANK PENUH (FILTER BUKAN SEDOT WC) --}}
                <template x-if="isSepticWarning">
                    <div class="space-y-6">
                        <div class="p-5 sm:p-6 bg-amber-50 border border-amber-300 rounded-xl space-y-3">
                            <span class="inline-block px-2.5 py-0.5 rounded bg-amber-100 border border-amber-300 text-amber-900 text-[10px] font-bold uppercase tracking-wider">
                                Indikasi Septic Tank Penuh &mdash; Bukan Jasa Sedot WC
                            </span>
                            <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-lg sm:text-xl font-extrabold text-amber-950">
                                Gejala Mengarah ke Kapasitas Septic Tank Penuh / Resapan Jenuh
                            </h3>
                            <p class="text-xs sm:text-sm text-amber-900 leading-relaxed">
                                Kombinasi keluhan pada <strong x-text="issuePointLabel"></strong> dengan cakupan <strong x-text="scopeLabel"></strong> serta riwayat septic tank belum dikuras &gt;2&ndash;3 tahun atau area resapan becek sering disebabkan oleh penampungan septic tank yang sudah penuh, bukan sekadar sumbatan pipa. <strong>Rootera Plumbing khusus melayani pelancaran saluran pipa mampet dan bukan penyedia jasa sedot WC / kuras septic tank.</strong>
                            </p>
                        </div>

                        <div class="bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 space-y-3">
                            <h3 class="font-bold text-sm sm:text-base text-[#0F172A]">Checklist Pengecekan Mandiri Sebelum Memanggil Penyedia Sedot WC</h3>
                            <ul class="space-y-2 text-xs sm:text-sm text-[#475569] leading-relaxed">
                                <li>1. Buka tutup bak kontrol atau lubang inspeksi septic tank: apabila permukaan air kotor sudah menyentuh bibir atas pipa masuk, tangki perlu dikuras terlebih dahulu.</li>
                                <li>2. Periksa apakah saluran dapur/wastafel (grey water) mengalir lancar sementara hanya jalur kloset yang tertahan (menandakan pipa dapur tidak bermasalah).</li>
                                <li>3. Pastikan pipa hawa/ventilasi septic tank tidak tertutup benda padat atau sarang serangga.</li>
                            </ul>
                        </div>

                        <div class="p-5 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="font-bold text-sm text-[#0F172A]">Ragu Ini Pipa Mampet atau Septic Tank Penuh?</div>
                                <p class="text-xs text-[#475569]">Konsultasikan ciri gejalanya via WhatsApp agar Anda tidak salah memanggil jenis layanan.</p>
                            </div>
                            <a :href="waUrl" @click="onWaClick()" target="_blank" rel="noopener noreferrer"
                               class="shrink-0 px-5 py-3 bg-[#0F172A] hover:bg-slate-800 text-white font-semibold text-xs sm:text-sm rounded-lg text-center transition-colors">
                                Tanya Ciri Gejala via WA
                            </a>
                        </div>
                    </div>
                </template>

                {{-- BRANCH B: INDIKASI SUMBATAN PIPA (RINGAN / SEDANG / BERAT) --}}
                <template x-if="!isSepticWarning">
                    <div class="space-y-6">
                        {{-- Severity Score Card --}}
                        <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0]">
                            <div class="flex flex-wrap justify-between items-center gap-2 text-xs font-bold mb-2.5">
                                <span class="text-[#475569]">TINGKAT INDIKASI GEJALA SUMBATAN PIPA:</span>
                                <span :class="severityLevel === 'RINGAN' ? 'text-[#059669]' : (severityLevel === 'SEDANG' ? 'text-amber-600' : 'text-red-600')"
                                      x-text="severityLevel + ' (Skor Triage ' + totalScore + '/12)'"></span>
                            </div>

                            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden border border-[#E2E8F0]">
                                <div class="h-full rounded-full transition-all duration-500"
                                     :class="severityLevel === 'RINGAN' ? 'bg-[#059669]' : (severityLevel === 'SEDANG' ? 'bg-amber-500' : 'bg-red-600')"
                                     :style="'width: ' + severityBarWidth + '%'"></div>
                            </div>
                        </div>

                        {{-- Analysis & Risk Grid --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-1.5">
                                <div class="text-[#059669] font-bold text-xs uppercase tracking-wider">Analisis Akar Masalah</div>
                                <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">
                                    <span x-show="severityLevel === 'RINGAN'">Hambatan Awal pada Leher Angsa / Saringan</span>
                                    <span x-show="severityLevel === 'SEDANG'" x-cloak>Penyempitan Aktif Akibat Kerak Lemak / Endapan</span>
                                    <span x-show="severityLevel === 'BERAT'" x-cloak>Sumbatan Jalur Utama &amp; Risiko Aliran Balik</span>
                                </h3>
                                <p class="text-[#475569] text-xs leading-relaxed">
                                    Keluhan <strong class="text-[#0F172A]" x-text="flowLabel"></strong> pada <strong class="text-[#0F172A]" x-text="issuePointLabel"></strong> (<span x-text="scopeLabel"></span>) di bangunan <strong class="text-[#0F172A]" x-text="propertyLabel"></strong> mengarah pada penumpukan endapan organik, kerak minyak, atau benda padat di belokan pipa.
                                </p>
                            </div>

                            <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-1.5">
                                <div class="text-amber-700 font-bold text-xs uppercase tracking-wider">Risiko Jika Dibiarkan</div>
                                <h3 class="font-bold text-[#0F172A] text-sm sm:text-base">
                                    <span x-show="severityLevel === 'RINGAN'">Pengerasan Kerak Bertahap</span>
                                    <span x-show="severityLevel === 'SEDANG'" x-cloak>Sumbatan Menutup Penampang Penuh</span>
                                    <span x-show="severityLevel === 'BERAT'" x-cloak>Genangan Ruangan &amp; Rembesan Konstruksi</span>
                                </h3>
                                <p class="text-[#475569] text-xs leading-relaxed">
                                    <span x-show="severityLevel === 'RINGAN'">Endapan lunak yang tertinggal akan mengikat minyak serta residu baru hingga menutup pipa lebih cepat.</span>
                                    <span x-show="severityLevel === 'SEDANG'" x-cloak>Tekanan balik di tikungan pipa meningkat dan memperbesar risiko luapan mendadak saat pemakaian puncak.</span>
                                    <span x-show="severityLevel === 'BERAT'" x-cloak>Air tertahan di main-line berpotensi meluap ke lantai ruangan, memicu bau tajam, dan merembes ke plafon bawah.</span>
                                </p>
                            </div>
                        </div>

                        {{-- Safe DIY Checklist (Non-Chemical) --}}
                        <div class="bg-[#FFFFFF] p-5 rounded-xl border border-[#E2E8F0] space-y-2.5">
                            <div class="text-xs font-bold uppercase tracking-wider text-[#0F172A]">Checklist Cek Awal Aman (Non-Kimia) Sebelum Teknisi Tiba</div>
                            <ul class="space-y-1.5 text-xs text-[#475569] leading-relaxed">
                                <li>1. Bersihkan saringan permukaan (strainer) dari rambut, sisa makanan, atau daun yang mudah dijangkau dengan sarung tangan karet.</li>
                                <li>2. Untuk saluran dapur yang masih mengalir lambat, siram air hangat biasa (bukan air mendidih) guna melunakkan minyak lunak &mdash; hindari menuang soda api.</li>
                                <li>3. Jika air sudah meluap balik ke titik lain, hentikan sementara penggunaan kran/mesin cuci yang terhubung ke jalur pembuangan yang sama.</li>
                            </ul>
                        </div>

                        {{-- Tool Recommendation Box (Dark Architectural Slate + Non-Sumsel CCTV & No-Warranty Guardrail) --}}
                        <div class="p-6 bg-[#0F172A] text-white rounded-xl space-y-3">
                            <span class="text-xs font-bold text-emerald-400 uppercase tracking-wider block">Rekomendasi Metode &amp; Peralatan Non-Destruktif</span>
                            <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-base sm:text-lg font-bold text-white">
                                <span x-show="severityLevel === 'RINGAN'">Mesin Spiral Rotary Fleksibel (RIDGID Drain Cleaner)</span>
                                <span x-show="severityLevel === 'SEDANG'" x-cloak>Pengikisan Kerak Mekanis RIDGID Spiral 360&deg;</span>
                                <span x-show="severityLevel === 'BERAT'" x-cloak>Hydro-Jetting Tekanan Tinggi &amp; Pelancaran Jalur Utama</span>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                <span x-show="severityLevel === 'RINGAN'">Mengurai sumbatan awal di leher angsa dan belokan pipa rumah tanpa membongkar keramik lantai.</span>
                                <span x-show="severityLevel === 'SEDANG'" x-cloak>Mata pisau rotary spiral mengikis kerak lemak membandel dari dinding dalam pipa tanpa bahan kimia korosif.</span>
                                <span x-show="severityLevel === 'BERAT'" x-cloak>Kombinasi semprotan hydro-jetting dan kabel spiral heavy-duty untuk merontokkan sumbatan keras di pipa induk<span x-show="!isSumsel">, serta dapat didukung inspeksi kamera CCTV pipa (khusus Pulau Jawa &amp; Lampung) bila dibutuhkan pemetaan titik retakan atau akar</span>.</span>
                            </p>

                            <p x-show="!isSumsel && (severityLevel === 'BERAT' || propertyType === 'kantor' || propertyType === 'industri' || propertyType === 'fnb')" x-cloak
                               class="text-[11px] text-amber-300 bg-slate-800/90 border border-slate-700 rounded-lg p-3 leading-relaxed">
                                <strong>Catatan Garansi Layanan:</strong> Pekerjaan pelancaran saluran mampet dilindungi garansi pelancaran 30 hari. Garansi tersebut <strong>tidak berlaku pada layanan inspeksi kamera CCTV pipa</strong> (layanan diagnostik visual).
                            </p>

                            <div class="pt-1 flex flex-col sm:flex-row gap-3">
                                <a :href="waUrl"
                                   @click="onWaClick()"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="flex-1 py-3.5 px-6 bg-[#059669] hover:bg-[#047857] text-white font-bold text-xs sm:text-sm rounded-lg flex items-center justify-center text-center transition-colors min-h-[46px]">
                                    <span>Konsultasi &amp; Panggil Teknisi <span x-text="selectedCityObj ? selectedCityObj.name : ''" class="ml-1"></span> (WA 24 Jam)</span>
                                </a>
                                <button type="button"
                                        @click="copySummary()"
                                        class="px-5 py-3 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white font-semibold text-xs sm:text-sm rounded-lg transition-colors cursor-pointer min-h-[46px]">
                                    <span x-text="copiedSummary ? 'Ringkasan tersalin' : 'Salin Ringkasan Diagnosa'">Salin Ringkasan Diagnosa</span>
                                </button>
                            </div>
                        </div>

                        {{-- Relevant Service Category Cards from DB (Filtered for Sumsel non-CCTV) --}}
                        <div x-show="relevantCategories.length > 0" x-cloak class="space-y-3">
                            <div class="text-xs font-bold uppercase tracking-wider text-[#475569]">Halaman Layanan Terkait</div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <template x-for="cat in relevantCategories" :key="cat.slug">
                                    <a :href="cat.url" class="bg-[#FFFFFF] border border-[#E2E8F0] hover:border-[#059669] rounded-xl p-4 flex items-center justify-between gap-3 transition-colors group">
                                        <div class="min-w-0">
                                            <div class="font-bold text-sm text-[#0F172A] group-hover:text-[#059669] truncate" x-text="cat.name"></div>
                                            <div class="text-xs text-[#475569] line-clamp-1 mt-0.5" x-text="cat.description"></div>
                                        </div>
                                        <span class="text-xs font-bold text-[#059669] shrink-0">&rarr;</span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- OPTIONAL CALLBACK FORM (DOES NOT BLOCK WA CTA) --}}
                <div class="mt-6 bg-[#FFFFFF] border border-[#E2E8F0] rounded-xl p-5 space-y-3">
                    <div>
                        <div class="font-bold text-sm text-[#0F172A]">Ingin Dihubungi Balik oleh Tim CS Rootera? (Opsional)</div>
                        <p class="text-xs text-[#475569] mt-0.5">Tinggalkan nama &amp; nomor WhatsApp Anda jika ingin tim cabang menghubungi lebih dulu dengan ringkasan triage ini.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input type="text" x-model="contactName" placeholder="Nama Anda (opsional)"
                               class="px-3.5 py-2.5 bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#059669] rounded-lg text-xs sm:text-sm text-[#0F172A] outline-none">
                        <input type="tel" x-model="contactPhone" placeholder="Nomor WhatsApp (mis. 0812...)"
                               class="px-3.5 py-2.5 bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#059669] rounded-lg text-xs sm:text-sm text-[#0F172A] outline-none">
                        <button type="button" @click="saveOptionalContact()" :disabled="isSavingContact"
                                class="px-4 py-2.5 bg-[#0F172A] hover:bg-slate-800 disabled:opacity-60 text-white font-semibold text-xs sm:text-sm rounded-lg transition-colors cursor-pointer">
                            <span x-text="isSavingContact ? 'Menyimpan...' : 'Simpan Permintaan Hubungi Balik'">Simpan Permintaan Hubungi Balik</span>
                        </button>
                    </div>
                    <p x-show="contactSavedMsg" x-cloak class="text-xs font-semibold text-[#059669]" x-text="contactSavedMsg"></p>
                    <p x-show="contactErrorMsg" x-cloak class="text-xs font-semibold text-red-600" x-text="contactErrorMsg"></p>
                </div>

                <div class="pt-6 mt-6 border-t border-[#E2E8F0] flex flex-wrap justify-between items-center gap-3 text-xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="resetQuiz()" class="font-semibold text-[#0F172A] hover:text-[#059669] py-2 px-4 bg-[#FFFFFF] border border-[#E2E8F0] rounded-lg cursor-pointer">
                            Ulangi Triage Dari Awal
                        </button>
                        <button type="button" @click="copySummary()" class="font-semibold text-[#475569] hover:text-[#0F172A] py-2 px-4 bg-[#FFFFFF] border border-[#E2E8F0] rounded-lg cursor-pointer">
                            <span x-text="copiedSummary ? 'Ringkasan tersalin' : 'Salin Ringkasan'">Salin Ringkasan</span>
                        </button>
                    </div>
                    <span class="text-[#475569] font-medium">
                        Garansi 30 hari berlaku khusus untuk layanan pelancaran saluran (tidak berlaku untuk inspeksi CCTV)
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- VISUAL DEPOSIT GALLERY (REAL WEBP DOCUMENTATION PHOTOS) --}}
<section class="py-12 sm:py-14 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Karakteristik Endapan Nyata di Lapangan</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-bold text-[#0F172A] mt-1">Jenis Penyebab Utama Sumbatan Pipa</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            @foreach($depositCards as $card)
            <div class="bg-[#FFFFFF] rounded-xl border border-[#E2E8F0] overflow-hidden flex flex-col">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden border-b border-[#E2E8F0]">
                    <img src="{{ $card['image'] }}"
                         alt="{{ $card['alt'] }}"
                         width="{{ $card['width'] }}"
                         height="{{ $card['height'] }}"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover">
                </div>
                <div class="p-5 space-y-2 flex-1">
                    <span class="text-xs font-bold text-[#059669] block">{{ $card['code'] }}</span>
                    <h3 class="font-bold text-[#0F172A] text-sm">{{ $card['title'] }}</h3>
                    <p class="text-[#475569] text-xs leading-relaxed">{{ $card['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ACCORDION SYSTEM FAQ SECTION --}}
<section class="py-14 bg-[#FFFFFF]" x-data="{ activeFaq: null, faqTab: 'all' }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-[#059669] font-bold text-xs uppercase tracking-wider">Pusat Edukasi &amp; Tanya-Jawab</p>
            <h2 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-bold text-[#0F172A] mt-1">Pertanyaan Populer Seputar Pipa Mampet</h2>
            <p class="text-[#475569] text-sm max-w-xl mt-1.5">Jawaban teknis untuk membedakan sumbatan saluran pipa dengan septic tank serta penanganan aman tanpa bongkar.</p>
        </div>

        <div class="flex flex-wrap gap-2 mb-6">
            <button type="button" @click="faqTab = 'all'" :class="faqTab === 'all' ? 'bg-[#059669] text-white font-semibold' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer min-h-[38px]">Semua FAQ</button>
            <button type="button" @click="faqTab = 'wastafel'" :class="faqTab === 'wastafel' ? 'bg-[#059669] text-white font-semibold' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer min-h-[38px]">Wastafel</button>
            <button type="button" @click="faqTab = 'kloset'" :class="faqTab === 'kloset' ? 'bg-[#059669] text-white font-semibold' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer min-h-[38px]">Kloset &amp; Septic Tank</button>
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
                <div class="text-xs text-[#475569] mt-1">Pembersihan mekanis spiral &amp; hydro-jetting tanpa merusak lantai</div>
            </div>
            <div class="p-5 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <div class="font-bold text-[#0F172A] text-sm">Cakupan {{ count($citiesData) }} Kota/Kab</div>
                <div class="text-xs text-[#475569] mt-1">Seluruh Pulau Jawa, Provinsi Lampung, &amp; Palembang Raya</div>
            </div>
            <div class="p-5 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0]">
                <div class="font-bold text-[#0F172A] text-sm">Garansi Pelancaran 30 Hari</div>
                <div class="text-xs text-[#475569] mt-1">Berlaku khusus pelancaran saluran (non-CCTV, bukan sedot WC)</div>
            </div>
        </div>
    </div>
</section>
@endsection
