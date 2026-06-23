<?php

declare(strict_types = 1);

namespace App\Brain\Organization\Task;

use App\Arch\Tasks\Task;

/**
* Task testTask
* 
* @property-read string $example
*/

class testTask extends Task
{

 public function handle(): self
 {
  //

  return $this;
 }
}