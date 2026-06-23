<?php

namespace App\Brain\Tasks;

use App\Events\UserCreatedEvent;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SetupPositionJob extends Tasks
{
   /**
    * @property-read User $user
    */
    public function handle(): self
    {
        $payload = $this->payload;

         Log::info('configurar o histórico de cargo', [
            'user_id' => $this->user->id,
            'position' => $this->user->position,
            'start_date' => $this->user->start_date,
        ]);
        //  Log::info('configurar o histórico de cargo', [
        //      'user_id' => $this->user->id,
        //      'position' => $this->user->position,
        //      'start_date' => $this->user->start_date,
        //  ]);

       // throw new \Exception('Erro proposital para teste de job de posição');

        //return $this;
         return $this;
    }
}
