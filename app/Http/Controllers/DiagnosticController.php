<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Contact;
use App\Models\ServiceCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DiagnosticController extends Controller
{
    /**
     * Display the Interactive Pipe Problem Triage Tool page.
     */
    public function index()
    {
        $canonical = url('/cek-kondisi-pipa');

        $seo = [
            'title'       => 'Cek Kondisi Pipa Mampet Online (Gratis & Cepat) | Rootera',
            'description' => 'Triage penyebab wastafel, WC, dan got mampet dalam 6 langkah. Deteksi awal sumbatan pipa vs septic tank penuh, peringatan soda api, serta rekomendasi alat non-destruktif tanpa bongkar.',
            'canonical'   => $canonical,
            'og_image'    => asset('images/brand/logo-utama-rooteraplumbing-jasa-saluran-pipa-mampet.webp'),
        ];

        $faqs = [
            [
                'category' => 'wastafel',
                'question' => 'Mengapa wastafel dapur sering mampet dan mengeluarkan suara gluk-gluk?',
                'answer' => 'Suara gluk-gluk (gurgling) terjadi karena rongga pipa menyempit akibat penumpukan kerak lemak minyak goreng yang membeku di leher angsa (P-trap). Udara terperangkap saat air berusaha melewati celah sempit tersebut.'
            ],
            [
                'category' => 'kloset',
                'question' => 'Bagaimana membedakan saluran kloset mampet dengan septic tank yang penuh?',
                'answer' => 'Saluran mampet umumnya hanya menghambat 1 titik kloset atau beberapa titik di jalur yang sama. Sebaliknya, jika hampir seluruh kloset lantai bawah meluap bersamaan saat disiram, septic tank belum dikuras lebih dari 2–3 tahun, dan area resapan tanah becek/berbau tajam, kemungkinan besar septic tank sudah penuh dan memerlukan layanan sedot WC (Rootera Plumbing khusus melayani pelancaran saluran pipa, bukan sedot WC).'
            ],
            [
                'category' => 'kloset',
                'question' => 'Mengapa air kloset toilet meluap saat disiram dan bagaimana solusinya?',
                'answer' => 'Kloset meluap karena sumbatan saluran umumnya dipicu gumpalan tisu basah, benda padat, atau pipa ventilasi (vent pipe) yang tersumbat. Teknisi menggunakan mesin spiral rotary berujung fleksibel untuk menarik atau mendorong sumbatan tanpa melepas mangkuk kloset.'
            ],
            [
                'category' => 'greasetrap',
                'question' => 'Berapa sering Grease Trap restoran atau kafe harus dibersihkan berkala?',
                'answer' => 'Grease trap dapur komersial idealnya dibersihkan setiap 1–2 minggu agar kerak lemak jenuh tidak meluber ke jalur pembuangan utama yang memicu bau menyengat dan gangguan operasional outlet.'
            ],
            [
                'category' => 'talang',
                'question' => 'Mengapa pipa talang air hujan rooftop sering meluap saat hujan deras?',
                'answer' => 'Pipa talang air hujan dan gutter sering tersumbat akumulasi daun kering, lumut atap, dan endapan pasir halus. Pembersihan mekanis spiral dan hydro-jetting bertekanan merontokkan endapan tanpa merusak pipa vertikal.'
            ],
            [
                'category' => 'general',
                'question' => 'Mengapa dilarang keras menuang Soda Api ke dalam pipa PVC?',
                'answer' => 'Soda api memicu reaksi panas eksotermis di atas 90°C yang dapat melunakkan serta membengkokkan dinding pipa PVC. Selain itu, reaksi soda api dengan lemak dapur dapat membatu seperti semen di dalam tikungan pipa.'
            ],
            [
                'category' => 'general',
                'question' => 'Apakah layanan inspeksi kamera CCTV pipa memiliki garansi seperti pelancaran saluran?',
                'answer' => 'Tidak. Garansi pelancaran saluran 30 hari hanya berlaku untuk pengerjaan pelancaran saluran tersumbat. Layanan inspeksi kamera CCTV (tersedia di wilayah Pulau Jawa & Lampung) bersifat diagnostik visual untuk memetakan titik sumbatan/kerusakan dan tidak disertai klaim garansi.'
            ]
        ];

        $categories = Cache::remember('diagnostic_categories_v1', 86400, function () {
            return ServiceCategory::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name', 'slug', 'description'])
                ->map(fn ($c) => [
                    'id'          => (int) $c->id,
                    'name'        => $c->name,
                    'slug'        => $c->slug,
                    'description' => $c->description,
                ])
                ->values()
                ->all();
        });

        $citiesData = Cache::remember('diagnostic_cities_v1', 86400, function () {
            return City::query()
                ->where('cities.is_active', true)
                ->join('provinces', 'cities.province_id', '=', 'provinces.id')
                ->where('provinces.is_active', true)
                ->orderBy('provinces.sort_order')
                ->orderBy('cities.sort_order')
                ->orderBy('cities.name')
                ->get([
                    'cities.id',
                    'cities.name',
                    'cities.type',
                    'cities.slug',
                    'cities.estimated_arrival',
                    'provinces.name as province_name',
                    'provinces.slug as province_slug',
                ])
                ->map(function ($city) {
                    $provSlug = strtolower((string) $city->province_slug);
                    $isSumsel = str_contains($provSlug, 'sumatera-selatan');
                    $displayLabel = $city->type === 'Kabupaten'
                        ? 'Kab. ' . $city->name
                        : ($city->type === 'Kota' && !str_starts_with($city->name, 'Kota') ? 'Kota ' . $city->name : $city->name);

                    return [
                        'id'                => (int) $city->id,
                        'name'              => $city->name,
                        'display_name'      => $displayLabel,
                        'type'              => $city->type,
                        'slug'              => $city->slug,
                        'province_name'     => $city->province_name,
                        'province_slug'     => $city->province_slug,
                        'is_sumsel'         => $isSumsel,
                        'estimated_arrival' => $city->estimated_arrival ?: ($isSumsel ? '45-60 Menit' : '25-60 Menit'),
                    ];
                })
                ->values()
                ->all();
        });

        $depositCards = [
            [
                'code'   => '01 / FATBERG',
                'title'  => 'Kerak Lemak Mengeras di Pipa Dapur',
                'desc'   => 'Minyak goreng sisa masakan membeku di dinding pipa P-trap dan grease trap, menyempitkan rongga aliran secara bertahap hingga buntu total.',
                'image'  => asset('images/dokumentasi/kondisi-pipa-lemak-resto-mall-tersumbat.webp'),
                'alt'    => 'Kondisi pipa saluran dapur tersumbat kerak lemak jenuh — Rootera Plumbing',
                'width'  => 721,
                'height' => 1280,
            ],
            [
                'code'   => '02 / FIBER & SOAP',
                'title'  => 'Gumpalan Rambut & Residu Sabun Floor Drain',
                'desc'   => 'Serat rambut kamar mandi terjalin dengan busa sabun dan pasir halus di saringan lantai, membentuk jaring padat penahan air buangan.',
                'image'  => asset('images/dokumentasi/pelancar-floor-drain-kamar-mandi-rumah.webp'),
                'alt'    => 'Penanganan floor drain kamar mandi mampet rambut dan residu sabun tanpa bongkar — Rootera Plumbing',
                'width'  => 868,
                'height' => 1156,
            ],
            [
                'code'   => '03 / SODA API & SEDIMEN',
                'title'  => 'Kerak Bak Kontrol & Efek Panas Soda Api',
                'desc'   => 'Sedimen padat di bak kontrol luar atau gumpalan hasil reaksi panas soda api yang mengeras seperti semen dan melengkungkan sambungan PVC.',
                'image'  => asset('images/dokumentasi/penanganan-bak-kontrol-lemak-sampah-resto.webp'),
                'alt'    => 'Pembersihan bak kontrol luar dari endapan kerak lemak dan sedimen — Rootera Plumbing',
                'width'  => 1472,
                'height' => 1472,
            ],
        ];

        return view('pages.diagnostic', compact(
            'seo',
            'faqs',
            'categories',
            'citiesData',
            'depositCards',
            'canonical'
        ));
    }

    /**
     * Lightweight cached JSON endpoint returning active districts for a selected city.
     */
    public function districts(City $city): JsonResponse
    {
        if (!$city->is_active) {
            return response()->json([
                'success'   => false,
                'districts' => [],
                'message'   => 'Kota tidak aktif.',
            ], 404);
        }

        $districts = Cache::remember("diagnostic_districts_v1_{$city->slug}", 86400, function () use ($city) {
            return $city->districts()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['name', 'slug'])
                ->map(fn ($d) => [
                    'name' => $d->name,
                    'slug' => $d->slug,
                ])
                ->values()
                ->all();
        });

        return response()->json([
            'success'   => true,
            'city_slug' => $city->slug,
            'districts' => $districts,
        ]);
    }

    /**
     * AJAX Endpoint: Idempotent Upsert for Diagnostic Triage Leads & Attribution.
     */
    public function captureLead(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'diagnostic_ref'    => ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9\-_]+$/'],
            'name'              => 'nullable|string|max:120',
            'phone'             => 'nullable|string|max:30',
            'city_name'         => 'nullable|string|max:100',
            'city_slug'         => 'nullable|string|max:100',
            'province_slug'     => 'nullable|string|max:100',
            'district_name'     => 'nullable|string|max:100',
            'property_type'     => 'nullable|string|max:100',
            'issue_point'       => 'nullable|string|max:100',
            'pipe_location'     => 'nullable|string|max:100',
            'scope'             => 'nullable|string|max:120',
            'flow_symptom'      => 'nullable|string|max:120',
            'duration'          => 'nullable|string|max:80',
            'severity'          => 'nullable|string|max:50',
            'severity_label'    => 'nullable|string|max:50',
            'severity_score'    => 'nullable|integer|min:0|max:100',
            'is_septic_warning' => 'nullable|boolean',
            'used_soda_api'     => 'nullable|boolean',
            'utm_source'        => 'nullable|string|max:100',
            'utm_medium'        => 'nullable|string|max:100',
            'utm_campaign'      => 'nullable|string|max:150',
            'utm_term'          => 'nullable|string|max:150',
            'gclid'             => 'nullable|string|max:150',
            'landing_page'      => 'nullable|string|max:255',
            'attribution_meta'  => 'nullable|array',
        ]);

        try {
            $diagnosticRef = !empty($validated['diagnostic_ref'])
                ? strtoupper(trim($validated['diagnostic_ref']))
                : null;

            $cityName     = strip_tags(trim((string) ($validated['city_name'] ?? 'Umum')));
            $districtName = !empty($validated['district_name']) ? strip_tags(trim((string) $validated['district_name'])) : null;
            $areaDisplay  = $districtName ? "{$districtName}, {$cityName}" : $cityName;

            $propertyType = strip_tags(trim((string) ($validated['property_type'] ?? 'Hunian')));
            $issuePoint   = strip_tags(trim((string) ($validated['issue_point'] ?? ($validated['pipe_location'] ?? 'Saluran Air'))));
            $scope        = strip_tags(trim((string) ($validated['scope'] ?? '1 titik')));
            $flowSymptom  = strip_tags(trim((string) ($validated['flow_symptom'] ?? '-')));
            $duration     = strip_tags(trim((string) ($validated['duration'] ?? '-')));
            $severity     = strip_tags(trim((string) ($validated['severity_label'] ?? ($validated['severity'] ?? '-'))));
            $severityScore = (int) ($validated['severity_score'] ?? 0);
            $isSeptic     = (bool) ($validated['is_septic_warning'] ?? false);
            $usedSodaApi  = (bool) ($validated['used_soda_api'] ?? false);

            $rawPhone = !empty($validated['phone']) ? strip_tags(trim((string) $validated['phone'])) : '';
            $cleanPhone = $rawPhone !== '' ? preg_replace('/[^0-9+]/', '', $rawPhone) : '';

            $rawName = !empty($validated['name']) ? strip_tags(trim((string) $validated['name'])) : '';

            $existing = $diagnosticRef
                ? Contact::where('diagnostic_ref', $diagnosticRef)->first()
                : null;

            $resolvedName = $rawName !== ''
                ? $rawName
                : ($existing && $existing->name ? $existing->name : "Lead Diagnosa Online ({$cityName})");

            // Never overwrite an already-saved phone number with empty string, and never store fake placeholder text
            $resolvedPhone = $cleanPhone !== ''
                ? $cleanPhone
                : ($existing ? (string) $existing->phone : '');

            $extraMeta = is_array($validated['attribution_meta'] ?? null) ? $validated['attribution_meta'] : [];
            $attributionMeta = array_merge($extraMeta, array_filter([
                'property_type'     => $propertyType,
                'issue_point'       => $issuePoint,
                'scope'             => $scope,
                'flow_symptom'      => $flowSymptom,
                'duration'          => $duration,
                'severity'          => $severity,
                'severity_score'    => $severityScore,
                'is_septic_warning' => $isSeptic,
                'used_soda_api'     => $usedSodaApi,
                'city_name'         => $cityName,
                'city_slug'         => $validated['city_slug'] ?? null,
                'province_slug'     => $validated['province_slug'] ?? null,
                'district_name'     => $districtName,
            ], static fn ($v) => $v !== null && $v !== ''));

            $messageSummary = sprintf(
                "[LEAD DIAGNOSA ONLINE%s] Area: %s | Properti: %s | Titik: %s (%s) | Gejala: %s | Durasi: %s | Hasil: %s (Skor %d)%s%s",
                $diagnosticRef ? " {$diagnosticRef}" : '',
                $areaDisplay,
                $propertyType,
                $issuePoint,
                $scope,
                $flowSymptom,
                $duration,
                $severity,
                $severityScore,
                $usedSodaApi ? ' | SODA API: Ya' : '',
                $isSeptic ? ' | INDIKASI SEPTIC TANK PENUH' : ''
            );

            $payload = [
                'name'             => $resolvedName,
                'phone'            => $resolvedPhone,
                'area'             => $areaDisplay,
                'service_type'     => $issuePoint,
                'message'          => $messageSummary,
                'status'           => $existing ? $existing->status : 'new',
                'source'           => 'diagnostic_online',
                'utm_source'       => $validated['utm_source'] ?? ($existing->utm_source ?? null),
                'utm_medium'       => $validated['utm_medium'] ?? ($existing->utm_medium ?? null),
                'utm_campaign'     => $validated['utm_campaign'] ?? ($existing->utm_campaign ?? null),
                'utm_term'         => $validated['utm_term'] ?? ($existing->utm_term ?? null),
                'gclid'            => $validated['gclid'] ?? ($existing->gclid ?? null),
                'landing_page'     => $validated['landing_page'] ?? ($existing->landing_page ?? null),
                'attribution_meta' => $attributionMeta,
            ];

            if ($diagnosticRef) {
                $contact = Contact::updateOrCreate(
                    ['diagnostic_ref' => $diagnosticRef],
                    $payload
                );
            } else {
                $contact = Contact::create($payload);
            }

            return response()->json([
                'success'        => true,
                'lead_id'        => $contact->id,
                'diagnostic_ref' => $contact->diagnostic_ref,
                'message'        => 'Data diagnosa berhasil disimpan.',
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan Diagnostic Lead: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem, namun diagnosa tetap dapat diteruskan ke WhatsApp.',
            ], 500);
        }
    }
}
