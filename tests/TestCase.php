<?php

declare(strict_types=1);

namespace PrismCms\Blog\Tests;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\Concerns\WithLaravelMigrations;
use Orchestra\Testbench\TestCase as Orchestra;
use PrismCms\Blog\PrismBlogServiceProvider;
use PrismCms\Blog\Tests\Fixtures\AdminPanelProvider;
use PrismCms\Blog\Tests\Fixtures\PageTemplate;
use PrismCms\Blog\Tests\Fixtures\User;
use PrismCms\PrismCmsServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;
    use WithLaravelMigrations;

    protected function getPackageProviders($app): array
    {
        return [
            ActionsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            BladeIconsServiceProvider::class,
            FilamentServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            LivewireServiceProvider::class,
            NotificationsServiceProvider::class,
            SchemasServiceProvider::class,
            SupportServiceProvider::class,
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            PrismCmsServiceProvider::class,
            PrismBlogServiceProvider::class,
            AdminPanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('view.paths', [__DIR__.'/Fixtures/views']);
        $app['config']->set('prism.page_template', PageTemplate::class);
        $app['config']->set('prism-blog.path', 'insights');
        $app['config']->set('prism-blog.title', 'Insights');
    }

    protected function signIn(): User
    {
        $user = User::query()->create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
        $this->actingAs($user);

        return $user;
    }
}
