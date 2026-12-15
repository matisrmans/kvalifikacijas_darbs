<?php

namespace Tests\Feature\Fortify;

use App\Actions\Fortify\ResetUserPassword;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ResetUserPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_resets_a_users_password_and_stores_a_hash(): void
    {
        $user = User::factory()->create([
            'password' => 'old-password',
        ]);

        (new ResetUserPassword())->reset($user, [
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ]);

        $user->refresh();

        $this->assertTrue(password_verify('new-password123', $user->password));
        $this->assertFalse(password_verify('old-password', $user->password));
    }

    public function test_it_rejects_a_password_that_does_not_match_confirmation(): void
    {
        $user = User::factory()->create([
            'password' => 'old-password',
        ]);
        $originalHash = $user->password;

        try {
            (new ResetUserPassword())->reset($user, [
                'password' => 'new-password123',
                'password_confirmation' => 'different-password',
            ]);

            $this->fail('Expected password confirmation validation to fail.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('password', $exception->errors());
        }

        $this->assertSame($originalHash, $user->fresh()->password);
    }

    public function test_it_requires_password_confirmation(): void
    {
        $user = User::factory()->create();

        try {
            (new ResetUserPassword())->reset($user, [
                'password' => 'new-password123',
            ]);

            $this->fail('Expected missing password confirmation to fail validation.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('password', $exception->errors());
        }
    }
}
