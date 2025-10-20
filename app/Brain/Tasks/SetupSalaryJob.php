<?php

namespace App\Brain\Tasks;

use App\Events\UserCreatedEvent;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SetupSalaryJob
{
    use Dispatchable;

    public function __construct(
        public User $user
    )
    {
    }
    public function handle(): User
    {
        Log::info('configurar o histórico de salário', [
            'user_id' => $this->user->id,
            'salary' => $this->user->salary,
            'start_date' => $this->user->start_date,
        ]);

        return $this->user;
    }
}
