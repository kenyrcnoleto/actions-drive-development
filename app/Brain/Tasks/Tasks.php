<?php 

namespace App\Brain\Tasks;

use Illuminate\Foundation\Bus\Dispatchable;
use AllowDynamicProperties;
use Illuminate\Bus\Queueable;

#[AllowDynamicProperties]
class Tasks
{
     use Dispatchable, Queueable;

    public function __construct(
        //public User $user
        public array $payload
    )
    {
    }

    protected function cancelProcess(): void
    {
        $this->payload['cancelProcess'] = true;
    }

    public function __get(string $name)
    {
        return $this->payload[$name] ?? null;
    }

    public function __set(string $name, $value): void
    {
        $this->payload[$name] = $value;
    }
}