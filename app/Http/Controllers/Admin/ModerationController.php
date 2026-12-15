<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PriceReport;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ModerationController extends Controller
{
    public function index(): View
    {
        return view('admin.moderation');
    }

    public function photo(PriceReport $priceReport): StreamedResponse
    {
        if ($priceReport->image_path === null || ! Storage::disk('local')->exists($priceReport->image_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($priceReport->image_path);
    }
}
