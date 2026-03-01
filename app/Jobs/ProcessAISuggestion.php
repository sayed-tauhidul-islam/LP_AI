<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\HealthProfile;
use App\Services\AIService;
use App\Services\FinanceService;
use App\Events\AISuggestionReady;

class ProcessAISuggestion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(protected string $userId) {}

    public function handle(AIService $aiService, FinanceService $financeService): void
    {
        try {
            $user   = User::findOrFail($this->userId);
            $health = HealthProfile::where('user_id', $this->userId)->first();
            $stats  = $financeService->getSummary($this->userId, 'monthly');

            $suggestion = $aiService->generateSuggestion($user, $stats, $health);

            if ($suggestion) {
                // Try broadcasting — gracefully skip if Pusher is not configured
                try {
                    $pusherKey = config('broadcasting.connections.pusher.key', env('PUSHER_APP_KEY', ''));
                    if (!empty($pusherKey) && $pusherKey !== 'your_pusher_app_key') {
                        broadcast(new AISuggestionReady($this->userId, $suggestion))->toOthers();
                    }
                } catch (\Exception $broadcastException) {
                    Log::warning("Broadcasting skipped (Pusher not configured): " . $broadcastException->getMessage());
                }
                Log::info("AI suggestion generated for user {$this->userId}");
            }

        } catch (\Exception $e) {
            Log::error("ProcessAISuggestion failed for user {$this->userId}: " . $e->getMessage());
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("ProcessAISuggestion job permanently failed for user {$this->userId}: " . $exception->getMessage());
    }
}
