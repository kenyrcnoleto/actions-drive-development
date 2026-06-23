<?php

namespace App\Brain\Tasks;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

/**
 * @property-read User $user
 */

class RequestPinguimAcademySubscription extends Tasks implements ShouldQueue
{
    use Queueable;

     /**
     * Set tags that will be used on the job monitoring
     * on the queue managment system.
     * 
     * @return string[]
     */

    public function tags(): array
    {
        return [
            'user:' . $this->user->email,
            'month' . now()->format('Y-m')  ,
        ];
    }

    public function handle(): void
    {
        Log::info('solicitar inscrição na academia Pinguim', [
            'user_id' => $this->user->id,
            'start_date' => $this->user->start_date,
        ]);
    }
}
