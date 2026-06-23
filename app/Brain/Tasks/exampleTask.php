<?php

declare(strict_types = 1);

namespace App\Brain\Tasks;

use App\Arch\Tasks\Task;

/**
* Task exampleTask
* 
* @property-read string $example
*/

class exampleTask extends Task
{

 public function handle(): self
 {
  //

  return $this;
 }
}