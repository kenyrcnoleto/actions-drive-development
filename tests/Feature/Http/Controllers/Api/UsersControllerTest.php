<?php 

namespace App\Http\Controllers\Api;

use App\Brain\Process\CreateUserProcess;
use App\Models\User;
use Illuminate\Support\Facades\Bus;

use function Pest\Laravel\post;
use function Pest\Laravel\postJson;

/**
 * Create tests to check if the route users.store has the following validations
 *  'name' => 'required',
  * 'email' => 'required|email|unique:users,email',
  * 'birthday' => 'nullable|date',
  * 'start_date' => 'nullable|date',
  * 'position' => 'nullable',
  * 'salary' => 'nullable|integer',
  * 'password' => 'required|min:8',
 */

test('is calling the CreateUserProcess one', function () {
    Bus::fake();

    postJson(route('users.store'), [
        'name' => 'John Doe',
        'email' => fake()->unique()->safeEmail(),
        'password' => 'password123',
        'birthday' => '1990-01-01',
        'position' => 'Developer',
        'salary' => 5000,
    ]);

    Bus::assertDispatchedSync(CreateUserProcess::class);
});

test('returns validation error when name is missing', function () {
    $response = postJson(route('users.store'), [
        'email' => fake()->unique()->safeEmail(),
        'password' => 'password123',
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['name']);
});

test('returns validation error when email is missing', function () {
    $response = postJson(route('users.store'), [
        'name' => 'John Doe',
        'password' => 'password123',
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['email']);
});

test('returns validation error when email is invalid', function () {
    $response = postJson(route('users.store'), [
        'name' => 'John Doe',
        'email' => 'not-an-email',
        'password' => 'password123',
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['email']);
});

test('returns validation error when email is not unique', function () {
    $existing = User::factory()->create(['email' => 'duplicate@example.com']);

    $response = postJson(route('users.store'), [
        'name' => 'John Doe',
        'email' => 'duplicate@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['email']);
});

test('allows nullable birthday but fails on invalid date', function () {
    $response = postJson(route('users.store'), [
        'name' => 'John Doe',
        'email' => fake()->unique()->safeEmail(),
        'password' => 'password123',
        'birthday' => 'not-a-date',
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['birthday']);
});

test('allows nullable start_date but fails on invalid date', function () {
    $response = postJson(route('users.store'), [
        'name' => 'John Doe',
        'email' => fake()->unique()->safeEmail(),
        'password' => 'password123',
        'start_date' => 'invalid',
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['start_date']);
});

test('salary must be integer when present', function () {
    $response = postJson(route('users.store'), [
        'name' => 'John Doe',
        'email' => fake()->unique()->safeEmail(),
        'password' => 'password123',
        'salary' => 'five thousand',
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['salary']);
});

test('password is required and must be at least 8 characters', function () {
    $responseMissing = postJson(route('users.store'), [
        'name' => 'John Doe',
        'email' => fake()->unique()->safeEmail(),
    ]);
    $responseMissing->assertStatus(422)->assertJsonValidationErrors(['password']);

    $responseShort = postJson(route('users.store'), [
        'name' => 'John Doe',
        'email' => fake()->unique()->safeEmail(),
        'password' => 'short',
    ]);
    $responseShort->assertStatus(422)->assertJsonValidationErrors(['password']);
});
test('is calling the CreateUserProcess', function () {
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