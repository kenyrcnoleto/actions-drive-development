<?php

namespace App\Jobs;

use App\Events\UserCreatedEvent;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CreateUser implements ShouldQueue
{
    use Dispatchable;

    public function __construct(
        public mixed $payload
    )
    {
    }
    public function handle(): User
    {
        $user = User::query()->create($this->payload);

        Log::info('criado o usuario');

        return $user;
    }
}
