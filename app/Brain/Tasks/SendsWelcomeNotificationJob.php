<?php

namespace App\Brain\Tasks;

use App\Events\UserCreatedEvent;
use App\Models\User;
use App\Notifications\WelcomeNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable as QueueQueueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendsWelcomeNotificationJob implements ShouldQueue
{
    use QueueQueueable;

    public function __construct(
        public User $user
    )
    {
    }
    public function handle(): User
    {
        Log::info('envia notificação de boas-vindas');
        $this->user->notify(new WelcomeNotification());

        return $this->user;
    }

    public function failed($exception = null): void
    {
        Log::error('deu ruim JETETE');
    }
}
