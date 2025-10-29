<?php 

namespace App\Brain\Tasks;

use Illuminate\Foundation\Bus\Dispatchable;

class Tasks
{
     use Dispatchable;

    public function __construct(
        //public User $user
        public array $payload
    )
    {
    }
}