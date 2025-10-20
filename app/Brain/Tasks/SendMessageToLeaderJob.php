<?php

namespace App\Brain\Tasks;

use App\Events\UserCreatedEvent;
use App\Models\User;
use App\Notifications\MensagemDoLiderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendMessageToLeaderJob
{
    use Dispatchable;
    public function __construct(
        public User $user
    )
    {
    }
    public function handle(): User
    {
        Log::info('envia email para o líder');
        $lider = User::query()->find(1);
        $lider->notify(new MensagemDoLiderNotification($this->user));

        return $this->user;
    }

    public function failed($exception = null)
    {
        Log::error('deu ruim JETETE');
    }
}
