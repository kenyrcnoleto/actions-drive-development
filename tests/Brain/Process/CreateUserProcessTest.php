<?php

use App\Brain\Process\CreateUserProcess;

test('check if has tasks', function () {
  
  
  $process = new CreateUserProcess([]);

  expect($process)
    ->tasks
    ->toMatchArray([
    App\Brain\Tasks\CreateUser::class,
    App\Brain\Tasks\SendsWelcomeNotificationJob::class,
    App\Brain\Tasks\SendMessageToLeaderJob::class,
    App\Brain\Tasks\SetupPositionJob::class,
    App\Brain\Tasks\SetupSalaryJob::class,
  ]);
});