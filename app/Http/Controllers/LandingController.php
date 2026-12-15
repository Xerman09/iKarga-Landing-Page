<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreDemoRequest;
use App\Models\DemoRequest;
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
}
