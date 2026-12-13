<?php

declare(strict_types=1);

namespace PrismCms\Blog\Tests\Filament;

use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PrismCms\Blog\Filament\Resources\Posts\Pages\CreatePost;
use PrismCms\Blog\Filament\Resources\Posts\Pages\EditPost;
use PrismCms\Blog\Filament\Resources\Posts\Pages\ListPosts;
use PrismCms\Blog\Filament\Resources\Posts\PostResource;
use PrismCms\Blog\Models\Post;
use PrismCms\Blog\Tests\TestCase;

#[CoversClass(PostResource::class)]
class PostResourceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->signIn();
    }

    #[Test]
    public function it_lists_drafts_and_published_posts(): void
    {
        $posts = [Post::factory()->create(), Post::factory()->draft()->create()];

        Livewire::test(ListPosts::class)->assertCanSeeTableRecords($posts);
    }

    #[Test]
    public function a_post_saved_without_a_date_is_a_draft(): void
    {
        Livewire::test(CreatePost::class)
            ->fillForm(['title' => 'Validating a retort'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertNull(Post::query()->where('slug', 'validating-a-retort')->sole()->published_at);
    }

    #[Test]
    public function the_delete_button_with_the_form_buttons_deletes_the_post(): void
    {
        $post = Post::factory()->create();

        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])
            ->assertActionDoesNotExist('delete')
            ->callAction(TestAction::make('delete')->schemaComponent('form-actions', schema: 'content'));

        $this->assertModelMissing($post);
    }

    #[Test]
    public function the_editor_keeps_an_equation_block(): void
    {
        $post = Post::factory()->withEquation('F_0 = \int_0^t L\,dt')->create();

        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])->call('save')->assertHasNoFormErrors();

        $this->assertTrue($post->refresh()->hasEquations());
    }
}
