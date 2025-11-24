<?php 

namespace App\Brain\Process;

use App\Brain\Tasks\RequestGymCard;
use App\Brain\Tasks\RequestHealthCard;
use App\Brain\Tasks\RequestPinguimAcademySubscription;

/**
 * @property-read User $user
 */

class SetupBenefitsProcess extends Process
{

  protected bool $chain = false;

  public array $tasks = [
    RequestGymCard::class,
    RequestHealthCard::class,
    RequestPinguimAcademySubscription::class,
  ];
}