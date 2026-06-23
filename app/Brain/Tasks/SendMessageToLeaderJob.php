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

/**
 * @property-read User $user
 */

class SendMessageToLeaderJob extends Tasks implements ShouldQueue
{

    public function handle(): self
    {

        if(!$user = $this->user->refresh()) {
            throw new \InvalidArgumentException('User not found in payload');
            return $this;
        }

        Log::info('envia email para o líder');
        $lider = User::query()->find(1);
        $lider->notify(new MensagemDoLiderNotification($this->user));

        return $this;
    }

    public function failed($exception = null)
    {
        Log::error('deu ruim JETETE');
    }
}
