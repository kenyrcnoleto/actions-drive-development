<?php

namespace App\Brain\Tasks;

use App\Events\UserCreatedEvent;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

/**
 * @property-read User $user
 */

class SetupSalaryJob extends Tasks
{
   
    public function handle(): self
    {
        Log::info('configurar o histórico de salário', [
            'user_id' => $this->user->id,
            'salary' => $this->user->salary,
            'start_date' => $this->user->start_date,
        ]);

        $this->user->update([
            'salary' => '99999999',
        ]);

        return $this;
    }
}
