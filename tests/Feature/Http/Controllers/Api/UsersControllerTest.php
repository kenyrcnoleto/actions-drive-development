<?php 

namespace App\Http\Controllers\Api;

use App\Brain\Process\CreateUserProcess;
use Illuminate\Support\Facades\Bus;

use function Pest\Laravel\post;

test('store', function () {
  //validacoes

  Bus::fake();

  post(route('users.store'), [
    'name' => 'John Doe',
    'email' => fake()->unique()->safeEmail(),
    'password' => 'password123',
    'birthday' => '1990-01-01',
    'position' => 'Developer',
    'salary' => 5000,
  ]);

  Bus::assertDispatchedSync(CreateUserProcess::class);
});