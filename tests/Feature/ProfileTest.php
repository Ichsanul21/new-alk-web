<?php

namespace Tests\Feature;

use App\Livewire\Admin\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_admin_can_update_their_author_profile(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Lama',
            'is_admin' => true,
            'slug' => 'admin-lama',
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        Livewire::test(Profile::class)
            ->set('name', 'Admin Baru')
            ->set('slug', 'admin-baru')
            ->set('job_title', 'Editor')
            ->set('bio_id', 'Bio baru.')
            ->set('bio_en', 'New bio.')
            ->call('save')
            ->assertHasNoErrors();

        $admin->refresh();

        $this->assertSame('Admin Baru', $admin->name);
        $this->assertSame('admin-baru', $admin->slug);
        $this->assertSame('Editor', $admin->job_title);
        $this->assertSame('Bio baru.', $admin->t('bio', 'id'));
        $this->assertSame('New bio.', $admin->t('bio', 'en'));
    }
}
