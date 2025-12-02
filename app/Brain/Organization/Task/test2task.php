<?php

declare(strict_types = 1);

namespace App\Brain\Organization\Task;

use App\Arch\Tasks\Task;

/**
* Task test2task
* 
* @property-read string $example
*/

class test2task extends Task
{

 public function handle(): self
 {
  //

  return $this;
 }
}