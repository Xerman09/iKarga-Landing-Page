<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AppDownloadController extends Controller
{
    /**
     * Serve the locally hosted Android APK directly as an attachment when present,
     * or redirect to the direct GitHub Release APK asset URL for automatic download.
     */
    public function android(): BinaryFileResponse|RedirectResponse
    {
        $localApk = public_path('downloads/iKarga-android.apk');

        if (is_file($localApk)) {
            return response()->download($localApk, 'iKarga-v1.0.0.apk', [
                'Content-Type' => 'application/vnd.android.package-archive',
            ]);
        }

        $directUrl = (string) config(
            'services.mobile.apk_download_url',
            'https://github.com/Xerman09/iKarga-Mobile-App/releases/latest/download/iKarga-android.apk'
        );

        return redirect()->away($directUrl);
    }
}
