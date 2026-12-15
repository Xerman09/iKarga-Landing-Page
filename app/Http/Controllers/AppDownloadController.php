<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AppDownloadController extends Controller
{
    /**
     * Trigger an immediate automatic Android APK download:
     * 1) Serve local public/downloads/iKarga-android.apk if present on the host, or
     * 2) Redirect directly to the verified GitHub Release latest APK binary asset.
     */
    public function android(): BinaryFileResponse|RedirectResponse
    {
        $localApk = public_path('downloads/iKarga-android.apk');

        if (is_file($localApk)) {
            return response()->download($localApk, 'iKarga-android.apk', [
                'Content-Type' => 'application/vnd.android.package-archive',
            ]);
        }

        $directUrl = trim((string) config(
            'services.mobile.apk_download_url',
            'https://github.com/Xerman09/iKarga-Mobile-App/releases/latest/download/iKarga-android.apk'
        ));

        return redirect()->away(
            $directUrl !== ''
                ? $directUrl
                : 'https://github.com/Xerman09/iKarga-Mobile-App/releases/latest/download/iKarga-android.apk'
        );
    }
}
