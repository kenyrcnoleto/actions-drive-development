<?php

namespace App\Brain\Tasks;

use App\Events\UserCreatedEvent;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CreateUser extends Tasks
{
    
    public function handle(): self
    {

        if(!now()->between(now()->day(1), now()->day(5))) {
            Log::info('Usuário só pode ser criado entre os dias 1 e 5 do mes');

            $this->payload['cancelProcess'] = true;

            return $this;
           
        }

        $user = User::query()->create($this->payload);

        Log::info('criado o usuario');

        $this->payload['user'] = $user;

        return $this;
    }
}
