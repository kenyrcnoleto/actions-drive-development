<?php

use App\Brain\Tasks\CreateUser;

use function Pest\Laravel\assertDatabaseHas;

test('needs to create a new user', function () {
  
  CreateUser::dispatchSync([
    'name'  => 'John Doe',
    'email' => 'jonh@doe.com',
    'password' => 'secret',
    'start_date' => '2025-10-01',
    'birthday' => '1990-01-01',
    'position' => 'Developer',
    'salary' => 5000.00,  
  ]);

  assertDatabaseHas('users', [
    'name'  => 'John Doe',
    'email' => 'jonh@doe.com']);
});


test('should return the created user', function () {
  $payload = CreateUser::dispatchSync([
    'name'  => 'John Doe',
    'email' => 'jonh@doe.com',
    'password' => 'secret',
    'start_date' => '2025-10-01',
    'birthday' => '1990-01-01',
    'position' => 'Developer',
    'salary' => 5000.00,  
  ]);

  expect($payload->user)->toBeInstanceOf(\App\Models\User::class)
    ->and($payload->user->name)->toBe('John Doe');

});