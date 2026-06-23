<?php 

declare(strict_types=1);

namespace App\Arch\Tasks;

use App\Arch\BaseCommand;
use Illuminate\Console\GeneratorCommand;  
use Symfony\Component\Console\Input\InputArgument;

class TasksMakeCommand extends BaseCommand
{
    protected $name = 'make:task';

    protected $description = 'Create a new task class';

    protected $type = 'Task';

    protected function getStub():string
    {
        return app_path('Arch/Tasks/stubs/task.stub');
    }

    protected function getDefaultNamespace($rootNamespace): string
    {

      //return $rootNamespace . '\Brain\Tasks';
        $domain = $this->argument('domain');

        return "$rootNamespace\Brain\\$domain\Task";
    }

    protected function getArguments():array
    {
      return [
          ['name', InputArgument::REQUIRED, 'The name of the task class. EX.: ExampleTask.'],
          ['domain', InputArgument::OPTIONAL, 'The domain where the task will be created. EX.: User, Order, etc.'],
      ];
    }
}