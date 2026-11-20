<?php

namespace Tests\Feature;

use App\Models\Ebook;
use App\Models\Post;
use App\Models\TutorialSet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_is_public_and_management_is_protected(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Welcome'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('posts.index'))->assertRedirect(route('login'));
    }

    public function test_posts_can_be_created_searched_updated_and_deleted_by_their_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($owner)->post(route('posts.store'), [
            'title' => 'Laravel content',
            'content' => 'A useful article',
        ])->assertRedirect(route('posts.index'));

        $post = Post::query()->firstOrFail();
        $this->assertSame($owner->id, $post->user_id);

        $this->actingAs($owner)->get(route('posts.show', $post))
            ->assertInertia(fn (Assert $page) => $page->component('Posts/Index')->where('selectedPost.id', $post->id));

        $this->actingAs($owner)->get(route('posts.index', ['search' => 'Laravel']))
            ->assertInertia(fn (Assert $page) => $page->component('Posts/Index')->has('posts.data', 1));
        $this->actingAs($owner)->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page->component('Dashboard')->where('stats.posts', 1));
        $this->actingAs($owner)->get(route('database.index'))
            ->assertInertia(fn (Assert $page) => $page->component('Database/Index')->where('driver', 'sqlite'));

        $this->actingAs($otherUser)->put(route('posts.update', $post), [
            'title' => 'Changed',
            'content' => 'Changed content',
        ])->assertNotFound();

        $this->actingAs($owner)->put(route('posts.update', $post), [
            'title' => 'Updated content',
            'content' => 'Updated article',
        ])->assertRedirect(route('posts.index'));

        $this->actingAs($owner)->delete(route('posts.destroy', $post))->assertRedirect(route('posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_ebook_and_tutorial_data_are_owned_and_persisted(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($owner)->post(route('ebooks.store'), [
            'title' => 'Design handbook',
            'category' => 'Design',
            'ebook_url' => 'https://example.com/ebook.pdf',
        ])->assertRedirect(route('ebooks.index'));

        $ebook = Ebook::query()->firstOrFail();
        $this->assertSame($owner->id, $ebook->user_id);
        $this->actingAs($owner)->get(route('ebooks.show', $ebook))
            ->assertInertia(fn (Assert $page) => $page->component('Library/Index')->where('selectedItem.id', $ebook->id));

        $this->actingAs($owner)->put(route('ebooks.update', $ebook), [
            'title' => 'Updated design handbook',
            'category' => 'Design',
            'ebook_url' => 'https://example.com/ebook-updated.pdf',
        ])->assertRedirect(route('ebooks.index'));

        $this->actingAs($owner)->post(route('tutorial-sets.store'), [
            'title' => 'Vue fundamentals',
            'category' => 'Development',
            'material_url' => 'https://example.com/vue',
        ])->assertRedirect(route('tutorial-sets.index'));

        $tutorial = TutorialSet::query()->firstOrFail();
        $this->assertSame($owner->id, $tutorial->user_id);
        $this->actingAs($owner)->get(route('tutorial-sets.show', $tutorial))
            ->assertInertia(fn (Assert $page) => $page->component('Library/Index')->where('selectedItem.id', $tutorial->id));

        $this->actingAs($owner)->put(route('tutorial-sets.update', $tutorial), [
            'title' => 'Updated Vue fundamentals',
            'category' => 'Development',
            'material_url' => 'https://example.com/vue-updated',
        ])->assertRedirect(route('tutorial-sets.index'));

        $this->actingAs($otherUser)->delete(route('ebooks.destroy', $ebook))->assertNotFound();
        $this->actingAs($otherUser)->delete(route('tutorial-sets.destroy', $tutorial))->assertNotFound();
    }

    public function test_post_validation_rejects_missing_required_fields(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('posts.index'))
            ->post(route('posts.store'), ['title' => '', 'content' => ''])
            ->assertSessionHasErrors(['title', 'content']);
    }

    public function test_registration_hashes_password_and_authenticates_the_user(): void
    {
        $this->post(route('register'), [
            'name' => 'Workspace Owner',
            'email' => 'owner@example.test',
            'password' => 'Strong-password-42',
            'password_confirmation' => 'Strong-password-42',
        ])->assertRedirect(route('dashboard'));

        $user = User::query()->where('email', 'owner@example.test')->firstOrFail();
        $this->assertNotSame('Strong-password-42', $user->password);
        $this->assertTrue(Hash::check('Strong-password-42', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_uses_laravel_authentication_and_redirects_to_dashboard(): void
    {
        $user = User::factory()->create(['password' => 'Strong-password-42']);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'Strong-password-42',
            'remember' => true,
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }
}
