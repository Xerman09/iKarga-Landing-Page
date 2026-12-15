<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreDemoRequest;
use App\Models\DemoRequest;
use App\Models\DoeBaseline;
use App\Models\FuelPrice;
use App\Services\TurnstileVerifier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing', [
            'turnstileSiteKey' => (string) config('services.turnstile.site_key', ''),
            'apkDownloadUrl' => (string) config('services.mobile.apk_download_url', 'https://github.com/Xerman09/iKarga-Mobile-App/releases/tag/v1.0.0'),
            'corridorFeeds' => $this->buildCorridorFeeds(),
            'cities' => [
                'Manila' => 'Manila',
                'Quezon City' => 'Quezon City',
                'Makati' => 'Makati',
                'Taguig' => 'Taguig',
                'Pasig' => 'Pasig',
                'Mandaluyong' => 'Mandaluyong',
                'Cebu City' => 'Cebu City',
                'Davao City' => 'Davao City',
                'Iloilo City' => 'Iloilo City',
                'Cagayan de Oro' => 'Cagayan de Oro',
            ],
            'inquiryTypes' => [
                'fleet_operator' => 'Commercial Fleet Operator',
                'station_partner' => 'Fuel Station Partner',
                'puv_cooperative' => 'PUV / Transport Cooperative',
                'dotr_lgu_pilot' => 'DOTr / LGU Institutional Pilot',
            ],
        ]);
    }

    public function storeDemoRequest(StoreDemoRequest $request, TurnstileVerifier $turnstile): RedirectResponse
    {
        $token = $request->input('cf-turnstile-response');
        if (! $turnstile->verify(is_string($token) ? $token : null, $request->ip())) {
            return back()
                ->withInput()
                ->withErrors([
                    'cf-turnstile-response' => 'Security verification failed. Please complete the Turnstile check and try again.',
                ]);
        }

        $validated = $request->validated();

        DemoRequest::query()->create([
            'full_name' => $validated['full_name'],
            'email' => strtolower($validated['email']),
            'organization' => $validated['organization'],
            'inquiry_type' => $validated['inquiry_type'],
            'city' => $validated['city'] ?? null,
            'fleet_size' => $validated['fleet_size'] ?? null,
            'message' => $validated['message'] ?? null,
            'consent_accepted' => true,
            'ip_address' => $request->ip(),
        ]);

        return redirect('/#request-demo')
            ->with('demo_submitted', 'Thank you. Your iKarga partner/demo request has been received by the USIntellix team.');
    }

    /**
     * Load live database-backed NCR station prices & DOE baselines for the hero corridor board.
     *
     * @return array<string, array{label: string, is_live: bool, rows: list<array<string, mixed>>}>
     */
    private function buildCorridorFeeds(): array
    {
        $gradeLabels = [
            'diesel' => 'NCR Diesel Monitor',
            'unleaded_91' => 'NCR Unleaded 91 Monitor',
            'premium_95' => 'NCR Premium 95 Monitor',
        ];

        $defaultBaselines = [
            'diesel' => 57.00,
            'unleaded_91' => 57.50,
            'premium_95' => 61.00,
        ];

        $sourceLabels = [
            'partner' => 'TIER 1 PARTNER',
            'ocr_verified' => 'TIER 2 OCR VERIFIED',
            'crowdsourced' => 'TIER 2 VERIFIED',
            'google_places' => 'TIER 3 PLACES CACHE',
        ];

        $feeds = [];

        foreach ($gradeLabels as $grade => $title) {
            $doeAvg = DoeBaseline::query()
                ->where('fuel_type', $grade)
                ->where('is_deleted', false)
                ->avg('prevailing_price');

            $baselinePrice = $doeAvg !== null ? round((float) $doeAvg, 2) : $defaultBaselines[$grade];

            $prices = FuelPrice::query()
                ->with('station:id,name,address,city,is_partner_verified')
                ->where('fuel_type', $grade)
                ->where('is_deleted', false)
                ->orderBy('price')
                ->limit(3)
                ->get();

            $rows = [];
            foreach ($prices as $idx => $fp) {
                $station = $fp->station;
                if ($station === null) {
                    continue;
                }

                $priceVal = (float) $fp->price;
                $savings35L = max(0.0, ($baselinePrice - $priceVal) * 35.0);
                $tierTag = $sourceLabels[(string) $fp->source] ?? 'TIER 4 DOE';

                $rows[] = [
                    'name' => $station->name,
                    'meta' => $tierTag.' · '.$station->address,
                    'price' => '₱'.number_format($priceVal, 2),
                    'net' => $savings35L > 0 ? 'Save ₱'.number_format($savings35L, 2).' / 35L' : 'At DOE Avg',
                    'highlight' => $idx === 0,
                    'baseline' => false,
                ];
            }

            if ($rows !== []) {
                $rows[] = [
                    'name' => 'DOE NCR Prevailing Baseline',
                    'meta' => 'TIER 4 DOE WEEKLY MONITOR',
                    'price' => '₱'.number_format($baselinePrice, 2),
                    'net' => 'Benchmark',
                    'highlight' => false,
                    'baseline' => true,
                ];
            }

            $feeds[$grade] = [
                'label' => $title,
                'is_live' => $rows !== [],
                'rows' => $rows,
            ];
        }

        return $feeds;
    }
}
