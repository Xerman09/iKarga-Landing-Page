<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AppDownloadController extends Controller
{
    /**
     * Serve the locally hosted Android APK directly as an attachment when present,
     * redirect to an explicitly configured MOBILE_APK_DOWNLOAD_URL,
     * or show the branded Android download guide instead of a broken 404 redirect.
     */
    public function android(): BinaryFileResponse|RedirectResponse|View
    {
        $localApk = public_path('downloads/iKarga-android.apk');

        if (is_file($localApk)) {
            return response()->download($localApk, 'iKarga-v1.0.0.apk', [
                'Content-Type' => 'application/vnd.android.package-archive',
            ]);
        }

        $configuredUrl = trim((string) config('services.mobile.apk_download_url', ''));
        if ($configuredUrl !== '' && ! str_contains($configuredUrl, 'releases/latest/download/iKarga-android.apk')) {
            return redirect()->away($configuredUrl);
        }

        return view('download.android', [
            'releasesUrl' => 'https://github.com/Xerman09/iKarga-Mobile-App/releases',
        ]);
    }
}
