<?php

namespace App\Brain\Tasks;

use App\Events\UserCreatedEvent;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

/**
 * @property-read string $name
 * @property-read string $password
 * @property-read string $email
 * @property-read string $birthday
 * @property-read string $position
 * @property-read float $salary
 * 
 * @property User $user
 */

class CreateUser extends Tasks
{
    
    public function handle(): self
    {

        if(!now()->between(now()->day(1), now()->day(5))) {
            Log::info('Usuário só pode ser criado entre os dias 1 e 5 do mes');

            
            $this->cancelProcess();

            return $this;
           
        }

        $user = User::query()->create([
            'name' => $this->name,
            'password' => $this->password,
            'email' => $this->email,
            'birthday' => $this->birthday,
            'position' => $this->position,
            'salary' => $this->salary,
            'start_date' => now()->addDays(7),
        ]);

        Log::info('criado o usuario');

        $this->user = $user;

        //$this->payload['user'] = $user;

        return $this;
    }

    
}
