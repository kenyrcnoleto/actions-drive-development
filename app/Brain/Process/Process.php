<?php

namespace App\Brain\Process;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use ReflectionClass;

class Process
{
      use Dispatchable;

      public function __construct(
        public mixed $payload
    )
    {
    }

    public function handle()
    {

        // $user = CreateUser::dispatchSync(
        //     $this->payload
        // );

        foreach ($this->tasks as $task) {

            // if(isset($this->payload['cancelProcess']) && $this->payload['cancelProcess'] === true) {

            //     unset($this->payload['cancelProcess']);
            //     // Se o processo foi cancelado, saia do loop
            //     return $this->payload;
            // }
            // $task::dispatchSync(
            //     $user
            // );

            if((new ReflectionClass($task))->implementsInterface(ShouldQueue::class)) {
                // Se a tarefa implementa ShouldQueue, use dispatchSync
                $task::dispatch(
                    $this->payload
                );

                continue;

            }

             $this->payload = $task::dispatchSync(
                 $this->payload
             );
            // $temp = $task::dispatchSync(
            //     $this->payload
            // );

            //$this->payload = $temp->payload;

            // dd($temp, $this->payload);
        }
        return $this->payload;
        // Lógica para criar o usuário
        // Exemplo: return User::create($this->data);
    }
}
