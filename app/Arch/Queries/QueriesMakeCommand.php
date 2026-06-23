<?php 


declare (strict_types = 1);

namespace App\Arch\Queries;

use App\Arch\BaseCommand;
use Illuminate\Support\Str;
use Symfony\Component\Console\Input\InputArgument;

class QueriesMakeCommand extends BaseCommand
{
    protected $name = 'make:query';

    protected $description = 'Create a new query class';

    protected $type = 'Query';

    protected function getStub():string
    {
        return app_path('Arch/Queries/stubs/query.stub');
    }

    protected function getDefaultNamespace($rootNamespace): string
    {
        $domain = $this->argument('domain');

        return "$rootNamespace\Brain\\$domain\Query";
    }

    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);
        
        return $this->replaceModel($stub);
    }

    protected function replaceModel(string $stub): string
    {
        $model = $this->argument('model');

        if (!$model) {
            return str_replace(['{{ modelNamespace }}', '{{ model }}', '{{modelNamespace}}', '{{model}}'], '', $stub);
        }

        $modelClass = Str::studly($model);
        $modelNamespace = $this->rootNamespace() . 'Brain\\' . $this->argument('domain') . '\\Model\\' . $modelClass;

        $stub = str_replace('{{ modelNamespace }}', $modelNamespace, $stub);
        $stub = str_replace('{{ model }}', $modelClass, $stub);
        $stub = str_replace('{{modelNamespace}}', $modelNamespace, $stub);
        $stub = str_replace('{{model}}', $modelClass, $stub);

        return $stub;
    }

    protected function getArguments():array
    {
      return [
          ['name', InputArgument::REQUIRED, 'The name of the query class. EX.: ExampleQuery.'],
          ['domain', InputArgument::OPTIONAL, 'The domain where the query will be created. EX.: User, Order, etc.'],
          ['model', InputArgument::OPTIONAL, 'The model associated with the query. EX.: User, Order, etc.'],
      ];
    }
}
