<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class UserTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;
    public function test_user_can_create(): void
    {
        User::factory()->create([
            'name' => 'テストデータ',
            'email' => 'example@example.com',
        ]);

        $this->assertDatabaseHas('users', [
            'name' => 'テストデータ',
            'email' => 'example@example.com',
        ]);
    }

    public function test_email_unique()
    {
        User::factory()->create([
            'email' => 'duplicate@example.com',
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        User::factory()->create([
            'email' => 'duplicate@example.com',
        ]);
    }
}
