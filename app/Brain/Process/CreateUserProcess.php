<?php

namespace App\Brain\Process;

use App\Brain\Tasks\CreateUser;
use App\Brain\Tasks\SendMessageToLeaderJob;
use App\Brain\Tasks\SendsWelcomeNotificationJob;
use App\Brain\Tasks\SetupPositionJob;
use App\Brain\Tasks\SetupSalaryJob;
// use App\Jobs\CreateUser;
// use App\Jobs\SendMessageToLeaderJob;
// use App\Jobs\SendsWelcomeNotificationJob;
// use App\Jobs\SetupPositionJob;
// use App\Jobs\SetupSalaryJob;
use App\Models\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Foundation\Bus\Dispatchable;

/** @property-read User $user */

class  CreateUserProcess extends Process
{
    use Dispatchable;

    public array $tasks = [

      CreateUser::class,
      SendsWelcomeNotificationJob::class,
      SendMessageToLeaderJob::class,
      //VerifyAproveList::class,
      SetupPositionJob::class,
      SetupSalaryJob::class,
      SetupBenefitsProcess::class,
    ];


}
