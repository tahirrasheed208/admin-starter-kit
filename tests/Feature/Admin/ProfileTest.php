<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_admin_can_see_profile_page()
    {
        $this->actingAs($this->adminUser())
            ->get(route('admin.profile.index'))
            ->assertOk();
    }

    public function test_check_profile_page_all_required_fields()
    {
        $this->actingAs($this->adminUser())
            ->put(route('admin.profile.update'), [])
            ->assertSessionHasErrors(['first_name', 'last_name', 'email', 'username']);
    }

    public function test_check_profile_page_password_confirmation_validation()
    {
        $this->actingAs($this->adminUser())
            ->put(route('admin.profile.update'), [
                'password' => 'newpassword',
                'password_confirmation' => 'donotmatch',
            ])
            ->assertSessionHasErrors(['password']);

        $this->actingAs($this->adminUser())
            ->put(route('admin.profile.update'), [
                'password' => 'newpassword',
                'password_confirmation' => 'newpassword',
            ])
            ->assertSessionMissing('password');
    }

    public function test_admin_can_update_his_profile()
    {
        $this->actingAs($this->adminUser())
            ->put(route('admin.profile.update'), [
                'first_name' => $this->faker->firstName(),
                'last_name' => $this->faker->lastName(),
                'email' => $this->faker->unique()->email(),
                'username' => $this->faker->unique()->userName(),
            ])
            ->assertSessionHas('success');
    }

    public function test_admin_can_update_his_profile_password()
    {
        $this->actingAs($this->adminUser())
            ->put(route('admin.profile.update'), [
                'first_name' => $this->faker->firstName(),
                'last_name' => $this->faker->lastName(),
                'email' => $this->faker->unique()->email(),
                'username' => $this->faker->unique()->userName(),
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertSessionHas('success');
    }
}
