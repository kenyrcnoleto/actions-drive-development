<?php

namespace App\Brain\Tasks;

use App\Events\UserCreatedEvent;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SetupPositionJob
{
    use Dispatchable;

    public function __construct(
        public User $user
        //public array $payload
    )
    {
    }
    public function handle(): User
    {
        //$payload = $this->payload;

        //  Log::info('configurar o histórico de cargo', [
        //     'user_id' => $payload['user']->id,
        //     'position' => $payload['user']->position,
        //     'start_date' => $payload['user']->start_date,
        // ]);
         Log::info('configurar o histórico de cargo', [
             'user_id' => $this->user->id,
             'position' => $this->user->position,
             'start_date' => $this->user->start_date,
         ]);

        //return $this;
         return $this->user;
    }
}
