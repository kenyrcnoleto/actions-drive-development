<?php 

namespace Database\Seeders;

use App\Brain\Process\CreateUserProcess;
use Illuminate\Database\Seeder;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //$user = \App\Models\User::factory(10)->create();
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@doe.com',
                'password' => 'password',
                'start_date' => '2025-10-01',
                'birthday' => '1990-01-01',
                'position' => 'Developer',
                'salary' => 5000.00,
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@smith.com',
                'password' => 'password',
                'start_date' => '2024-05-15',
                'birthday' => '1988-07-22',
                'position' => 'Designer',
                'salary' => 4500.00,
            ],
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@johnson.com',
                'password' => 'password',
                'start_date' => '2023-11-30',
                'birthday' => '1992-03-10',
                'position' => 'Manager',
                'salary' => 6000.00,
            ],
            [
                'name' => 'Bob Brown',
                'email' => 'bob@brown.com',
                'password' => 'password',
                'start_date' => '2022-08-20',
                'birthday' => '1985-12-05',
                'position' => 'Analyst',
                'salary' => 5500.00,
            ],
        ];


        foreach ($users as $user) {
          CreateUserProcess::dispatchSync([
            'name'  => $user['name'],
            'email' => $user['email'],
            'password' => $user['password'],
            'start_date' => $user['start_date'],
            'birthday' => $user['birthday'],
            'position' => $user['position'],
            'salary' => $user['salary'],
          ]);
        }
    }
}