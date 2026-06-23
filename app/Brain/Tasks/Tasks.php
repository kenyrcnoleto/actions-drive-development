<?php 

namespace App\Brain\Tasks;

use Illuminate\Foundation\Bus\Dispatchable;
use AllowDynamicProperties;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;

#[AllowDynamicProperties]
class Tasks
{
     use Dispatchable, Queueable;

    public function __construct(
        //public User $user
        public array|object $payload
    )
    {
        if(is_array($this->payload)) {
            $this->payload = (object) $this->payload;
        }

         Log::info('Running Task ::'. static::class , [
                    'payload' => $this->payload,
                ] );
    }

    protected function cancelProcess(): void
    {
        $this->payload->cancelProcess = true;
    }

    public function __get(string $name)
    {
        if(isset($this->payload->$name)) {
            return data_get($this->payload, $name);
        }

        if(property_exists($this, $name)) {
            return $this->$name;
        }
        
        //return $this->payload[$name] ?? null;

    }

    public function __set(string $name, $value): void
    {
        $this->payload->$name = $value;
    }
}