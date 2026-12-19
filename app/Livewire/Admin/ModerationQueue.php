<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\PriceReport;
use App\Models\User;
use App\Services\PriceReportPublisherService;
use App\Support\CurrencyFormatter;
use App\Support\DateFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class ModerationQueue extends Component
{
    public string $statusFilter = PriceReport::STATUS_QUARANTINED;

    public string $search = '';

    public ?string $statusMessage = null;

    public ?string $errorMessage = null;

    /**
     * @var array<string, string>
     */
    public const STATUS_OPTIONS = [
        PriceReport::STATUS_QUARANTINED => 'Quarantined (Needs Review)',
        PriceReport::STATUS_PENDING => 'Pending OCR',
        PriceReport::STATUS_APPROVED => 'Approved',
        PriceReport::STATUS_REJECTED => 'Rejected',
    ];

    public function mount(): void
    {
        $this->authorizeModerator();
    }

    public function approveReport(int $reportId, PriceReportPublisherService $publisher): void
    {
        $moderator = $this->authorizeModerator();
        $this->statusMessage = null;
        $this->errorMessage = null;

        $report = PriceReport::query()
            ->where('is_deleted', false)
            ->findOrFail($reportId);

        $prices = $this->extractPublishablePrices($report);
        if ($prices === []) {
            $this->errorMessage = 'Report contains no valid fuel prices to publish.';

            return;
        }

        $source = $report->image_path !== null ? 'ocr_verified' : 'crowdsourced';
        $points = $report->image_path !== null
            ? PriceReportPublisherService::POINTS_OCR
            : PriceReportPublisherService::POINTS_MANUAL;

        $publisher->publishApproved($report, $prices, $source, $points, (int) $moderator->id);

        $this->statusMessage = sprintf('Approved and published report #%d as Tier 2 (%s).', $report->id, $source);
    }

    public function rejectReport(int $reportId, string $reason = 'Rejected by moderator'): void
    {
        $moderator = $this->authorizeModerator();
        $this->statusMessage = null;
        $this->errorMessage = null;

        $report = PriceReport::query()
            ->where('is_deleted', false)
            ->findOrFail($reportId);

        $report->fill([
            'status' => PriceReport::STATUS_REJECTED,
            'moderation_notes' => $reason,
            'moderated_by' => $moderator->id,
            'moderated_at' => now(),
        ]);
        $report->save();

        AuditLog::query()->create([
            'actor_id' => $moderator->id,
            'action' => 'price_report.rejected',
            'auditable_type' => PriceReport::class,
            'auditable_id' => $report->id,
            'new_values' => ['reason' => $reason],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $this->statusMessage = sprintf('Rejected report #%d.', $report->id);
    }

    public function banAccount(int $userId): void
    {
        $moderator = $this->authorizeModerator();
        $this->statusMessage = null;
        $this->errorMessage = null;

        $target = User::query()->findOrFail($userId);

        if ((int) $target->id === (int) $moderator->id || $target->hasRole('super_admin')) {
            $this->errorMessage = 'Cannot ban an administrator account.';

            return;
        }

        $target->forceFill([
            'is_banned' => true,
            'banned_at' => now(),
        ]);
        $target->save();
        $target->tokens()->delete();

        AuditLog::query()->create([
            'actor_id' => $moderator->id,
            'action' => 'admin.user.banned',
            'auditable_type' => User::class,
            'auditable_id' => $target->id,
            'new_values' => ['email' => $target->email, 'is_banned' => true],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $this->statusMessage = sprintf('Banned account %s and revoked active API tokens.', $target->email);
    }

    public function render(): View
    {
        $moderator = $this->authorizeModerator();
        $timezone = $moderator->timezone ?: DateFormatter::DEFAULT_TIMEZONE;
        $currency = $moderator->currency ?: 'PHP';

        $query = PriceReport::query()
            ->with(['station', 'user'])
            ->where('is_deleted', false)
            ->orderByDesc('created_at');

        if ($this->statusFilter !== '') {
            $query->where('status', $this->statusFilter);
        }

        if (trim($this->search) !== '') {
            $term = '%'.strtolower(trim($this->search)).'%';
            $query->where(function ($q) use ($term): void {
                $q->whereHas('station', fn ($sq) => $sq->whereRaw('LOWER(name) LIKE ?', [$term]))
                    ->orWhereHas('user', fn ($uq) => $uq->whereRaw('LOWER(email) LIKE ?', [$term]));
            });
        }

        $reports = $query->limit(30)->get()->map(function (PriceReport $report) use ($timezone, $currency): array {
            $prices = $this->extractPublishablePrices($report);
            $formattedPrices = [];
            foreach ($prices as $grade => $amount) {
                $formattedPrices[$grade] = CurrencyFormatter::format($amount, $currency);
            }

            $station = $report->station;
            $reporter = $report->user;

            return [
                'id' => $report->id,
                'station_name' => $station !== null ? $station->name : 'Unknown Station',
                'station_city' => $station !== null ? $station->city : '',
                'user_id' => $report->user_id,
                'user_name' => $reporter !== null ? $reporter->name : 'Unknown User',
                'user_email' => $reporter !== null ? $reporter->email : '',
                'user_banned' => $reporter !== null && (bool) $reporter->is_banned,
                'status' => $report->status,
                'source' => $report->source,
                'has_photo' => $report->image_path !== null,
                'photo_url' => $report->image_path !== null
                    ? route('admin.moderation.photo', ['priceReport' => $report->id])
                    : null,
                'confidence_score' => $report->confidence_score !== null ? (float) $report->confidence_score : null,
                'prices' => $formattedPrices,
                'moderation_notes' => $report->moderation_notes,
                'created_at_human' => $report->created_at !== null
                    ? DateFormatter::format($report->created_at, $timezone)
                    : '',
            ];
        })->all();

        return view('livewire.admin.moderation-queue', [
            'reports' => $reports,
            'statusOptions' => self::STATUS_OPTIONS,
        ]);
    }

    /**
     * @return array<string, float>
     */
    private function extractPublishablePrices(PriceReport $report): array
    {
        $prices = [];
        $extracted = $report->getAttribute('extracted_prices_json');

        if (is_array($extracted)) {
            foreach ($extracted as $grade => $price) {
                if (is_numeric($price) && (float) $price > 0) {
                    $prices[(string) $grade] = round((float) $price, 2);
                }
            }
        }

        if ($prices === [] && $report->fuel_type !== null && $report->reported_price !== null) {
            $prices[$report->fuel_type] = round((float) $report->reported_price, 2);
        }

        return $prices;
    }

    private function authorizeModerator(): User
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        Gate::forUser($user)->authorize('moderate', PriceReport::class);

        return $user;
    }
}
