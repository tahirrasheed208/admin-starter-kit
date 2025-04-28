<?php

namespace Tests\Feature\Admin;

use App\Models\Page;
use App\Models\SeoSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_admin_can_see_pages_list()
    {
        $this->actingAs($this->adminUser())
            ->get(route('admin.pages.index'))
            ->assertOk();
    }

    public function test_admin_can_see_add_new_page_screen()
    {
        $this->actingAs($this->adminUser())
            ->get(route('admin.pages.create'))
            ->assertOk();
    }

    public function test_title_field_is_required()
    {
        $this->actingAs($this->adminUser())
            ->post(route('admin.pages.store'), [])
            ->assertSessionHasErrors('title');
    }

    public function test_admin_can_add_new_page()
    {
        $this->actingAs($this->adminUser())
            ->post(route('admin.pages.store'), [
                'title' => $this->faker->text(50),
                'data' => $this->faker->paragraph(),
                'meta_title' => $this->faker->text(50),
                'meta_description' => $this->faker->text(100),
            ])
            ->assertStatus(302)
            ->assertRedirect(route('admin.pages.index'));
    }

    public function test_admin_can_see_edit_page_screen()
    {
        $page = Page::factory()
            ->has(SeoSetting::factory()->count(1), 'seoSettings')
            ->create();

        $this->actingAs($this->adminUser())
            ->get(route('admin.pages.edit', ['page' => $page]))
            ->assertOk();
    }

    public function test_admin_can_update_page()
    {
        $page = Page::factory()
            ->has(SeoSetting::factory()->count(1), 'seoSettings')
            ->create();

        $title = $this->faker->text(50);

        $this->actingAs($this->adminUser())
            ->put(route('admin.pages.update', ['page' => $page]), [
                'title' => $title,
                'slug' => $this->faker->slug(),
                'data' => $this->faker->paragraph(),
                'meta_title' => $this->faker->text(60),
                'meta_description' => $this->faker->text(100),
            ])
            ->assertSessionHas('success');

        $this->assertEquals($title, Page::first()->title);
    }

    public function test_admin_can_delete_page()
    {
        $page = Page::factory()
            ->has(SeoSetting::factory()->count(1), 'seoSettings')
            ->create();

        $this->actingAs($this->adminUser())
            ->delete(route('admin.pages.destroy', ['page' => $page]))
            ->assertStatus(302)
            ->assertSessionHas('success');
    }
}
