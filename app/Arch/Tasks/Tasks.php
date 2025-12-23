<?php 

namespace App\Brain\Tasks;

use Illuminate\Foundation\Bus\Dispatchable;
use AllowDynamicProperties;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Types\Relations\Car;

#[AllowDynamicProperties]
class Task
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

        if(method_exists($this, 'runIn')) {
            $this->delay(
                $this->runIn()
            );
        }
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

    /**
     * Method that will set when the task will be executed.
     * for the first time. On this particular task,
     * wi will start date
     * 
     * @return Carbon|int
     */

    public function runIn() : Carbon|int
    {
        return $this->getDateIterval(
            now()->setDay($this->user->start_date_day)
        );
    }

    protected function getDateIterval(Carbon $date) : Carbon|int
    {
        if($date->isPast()) {
            return $date->addYear();
        }

        return $date;
    }

}