<?php

namespace Tests\Feature\Fortify;

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CreateNewUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_user_and_hashes_the_password(): void
    {
        $user = (new CreateNewUser())->create([
            'name' => 'Test Applicant',
            'email' => 'applicant@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertInstanceOf(User::class, $user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Test Applicant',
            'email' => 'applicant@example.com',
        ]);
        $this->assertTrue(password_verify('password123', $user->password));
        $this->assertFalse(password_verify('plain-text-password', $user->password));
    }

    public function test_it_rejects_an_email_address_that_is_already_registered(): void
    {
        User::factory()->create([
            'email' => 'taken@example.com',
        ]);

        try {
            (new CreateNewUser())->create([
                'name' => 'Another User',
                'email' => 'taken@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

            $this->fail('Expected duplicate email validation to fail.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('email', $exception->errors());
        }

        $this->assertDatabaseCount('users', 1);
    }

    public function test_it_rejects_passwords_that_do_not_match_confirmation(): void
    {
        try {
            (new CreateNewUser())->create([
                'name' => 'Test Applicant',
                'email' => 'applicant@example.com',
                'password' => 'password123',
                'password_confirmation' => 'a-different-password',
            ]);

            $this->fail('Expected password confirmation validation to fail.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('password', $exception->errors());
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_it_rejects_invalid_profile_information(): void
    {
        try {
            (new CreateNewUser())->create([
                'name' => '',
                'email' => 'not-an-email',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

            $this->fail('Expected profile validation to fail.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('name', $exception->errors());
            $this->assertArrayHasKey('email', $exception->errors());
        }

        $this->assertDatabaseCount('users', 0);
    }
}
