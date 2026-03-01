<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\AISuggestion;

class AISuggestionReady implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $userId;
    public int $fin_score;
    public float $daily_limit;
    public array $anomalies;

    public function __construct(string $userId, AISuggestion $suggestion)
    {
        $this->userId      = $userId;
        $this->fin_score   = $suggestion->fin_score ?? 0;
        $this->daily_limit = $suggestion->daily_limit ?? 0;
        $this->anomalies   = $suggestion->anomalies ?? [];
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->userId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ai.suggestion.ready';
    }
}
