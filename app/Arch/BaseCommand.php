<?php

namespace App\Arch;

use Illuminate\Console\GeneratorCommand;
// use Nette\Utils\Finder;
use SplFileInfo;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Finder\Finder;

// use Synfony\Component\Finder\Sp1FileInfo;

use function Laravel\Prompts\suggest;

abstract class BaseCommand extends GeneratorCommand
{
  protected function afterPromptingForMissingArguments(InputInterface $input, OutputInterface $output)
  {
    $model = null;
    $domain = null;
    if($this->isReservedName($this->getNameInput()) || $this->didReceiveOptions($input)) {
      return;
    }

    if($this->hasArgument('model')) {
      $model = suggest(
        label: 'What model this belongs to?',
        options: $this->possibleModels(),
        required: true

      );
    }

    if($model) {
      $this->setArgument('model', $model);
    }

    if($input->hasArgument('domain')) {
      $domain = suggest(
        label: 'In which domain should this be created?',
        options: $this->possibleDomains(),
        required: true
      );

      $this->setArgument('domain', $domain);
    }

    if($domain) {
      $this->setArgument('domain', $domain);
    }
    
  }

  public function setArgument($key, $value)
  {
    $this->input->setArgument($key, $value);
  }

  public function possibleDomains()
  {
    $modelsPath = app_path('Brain');

    return collect(Finder::create()->directories()->depth('0')->in($modelsPath))
      ->map(fn(SplFileInfo $dir) => $dir->getFilename())
      ->sort()
      ->values()
      ->all();
  }

}