<?php

namespace App\Console\Commands;

use App\Brain\Process\CreateUserProcess;
use Illuminate\Console\Command;

class CreateUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-user-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        CreateUserProcess::dispatchSync([
            'name'  => 'John Doe',
            'email' => 'john@doe.com',
            'password' => 'password',
            'start_date' => '2025-10-01',
            'birthday' => '1990-01-01',
            'position' => 'Developer',
            'salary' => 5000.00,
        ]);
    }
}
