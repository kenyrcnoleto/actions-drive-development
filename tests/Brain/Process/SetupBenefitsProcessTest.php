<?php

use App\Brain\Process\SetupBenefitsProcess;

test('check if has tasks', function () {
  
  
  $process = new SetupBenefitsProcess([]);

  expect($process)
    ->tasks
    ->toEqual([
    App\Brain\Tasks\RequestGymCard::class,
    App\Brain\Tasks\RequestHealthCard::class,
    App\Brain\Tasks\RequestPinguimAcademySubscription::class,
  ]);
})->only();