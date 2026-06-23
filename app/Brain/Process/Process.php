<?php

namespace App\Brain\Process;

use App\Brain\Tasks\SendsWelcomeNotificationJob;
use App\Brain\Tasks\Tasks;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use ReflectionClass;

class Process
{
      use Dispatchable;

      protected bool $chain = false;

      public function __construct(
        public array|object $payload
    )
    {
        if(is_array($this->payload)) {
            $this->payload = (object) $this->payload;
        }
    }

    public function handle()
    {
        $id = \Str::uuid();
        Context::push('process', static::class. "::$id");
        Context::push('process_id', $id->toString());

        return $this->chain ? $this->chain() : $this->run();

       
    }

    private function chain()
    {
        $process = $this;
        $chain = [];

        /*foreach ($this->tasks as $task) {

            if(isset($this->payload->cancelProcess) && $this->payload->cancelProcess === true) {
                unset($this->payload->cancelProcess);
                 // Se o processo foi cancelado, saia do loop
                 return $this->payload;
             }

            // $process = $task::dispatchSync(
            //     $process->payload
            // );
            //dd($this->tasks, $process->payload);

            $chain[] = new $task($process->payload);

            Bus::chain(
                $chain
            )->dispatch();
        }*/

            Bus::chain(
                array_map(function($task) use ($process) {
                    return new $task($process->payload);
                }, $this->tasks)
            )->dispatch();

        return $process->payload;
    }

    private function run()
    {
         // $user = CreateUser::dispatchSync(
        //     $this->payload
        // );

        

        DB::beginTransaction();

        try {
            //$result = $this->executeTasks();
            foreach ($this->tasks as $task) {

               
    
                 if(isset($this->payload->cancelProcess) && $this->payload->cancelProcess === true) {
                    unset($this->payload->cancelProcess);
                     // Se o processo foi cancelado, saia do loop
                     return $this->payload;
                 }
                //  $task::dispatchSync(
                //      $user
                //  );
    
                if((new ReflectionClass($task))->implementsInterface(ShouldQueue::class)) {
                    // Se a tarefa implementa ShouldQueue, use dispatchSync

                    $task::dispatch(
                        $this->payload
                    )->afterCommit();
    
                    continue;
    
                }
    
                // $this->payload = $task::dispatchSync(
                //     $this->payload
                // );
                $temp = $task::dispatchSync(
                    $this->payload
                );
    
                $this->payload = $temp instanceof Tasks  ? $temp->payload : $temp;
    
                //dd($temp, $this->payload);
            }
            DB::commit();
            //return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            
            report($e);
            throw $e;
        }

        return $this->payload;
        // Lógica para criar o usuário
        // Exemplo: return User::create($this->data);
    }
}
