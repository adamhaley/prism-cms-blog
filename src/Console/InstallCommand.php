<?php

declare(strict_types=1);

namespace PrismCms\Blog\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Console\Attribute\AsCommand;

/**
 * Sets up the blog on a Prism CMS site: publishes the config and KaTeX, adds posts to the admin
 * panel, lists the package for Laravel Boost and migrates. Safe to run again.
 */
#[AsCommand(name: 'prism:blog-install')]
class InstallCommand extends Command
{
    protected $signature = 'prism:blog-install {--force : Overwrite the config if it already exists}';

    protected $description = 'Install Prism CMS blog: config, KaTeX, posts in the admin and the posts table';

    private const string PackageName = 'adamhaley/prism-cms-blog';

    private const string PluginClass = 'PrismCms\\Blog\\Filament\\PrismBlogPlugin';

    /** The core's plugin call in the panel provider, which the blog plugin follows. */
    private const string CorePluginCall = '->plugin(PrismCmsPlugin::make())';

    public function handle(Filesystem $files): int
    {
        $config = config_path('prism-blog.php');

        if ($files->exists($config) && ! $this->option('force')) {
            $this->components->twoColumnDetail('config/prism-blog.php', '<fg=gray>kept</>');
        } else {
            $files->copy(__DIR__.'/../../config/prism-blog.php', $config);
            $this->components->twoColumnDetail('config/prism-blog.php', '<fg=green>written</>');
        }

        $this->registerPlugin($files);
        $this->connectBoost($files);
        $this->call('vendor:publish', ['--tag' => 'prism-blog-assets', '--force' => true]);
        $this->call('migrate', ['--force' => true]);

        $path = trim(config('prism-blog.path'), '/');
        $this->components->info("Prism CMS blog is installed: the index is at /{$path}.");
        $this->components->bulletList([
            "Add a published page at the path `{$path}`, shown in the nav, for its title, intro and menu entry.",
            'Change the path, title and layout in config/prism-blog.php.',
            'Images go on the public disk: run `php artisan storage:link` if the site hasn\'t.',
        ]);

        return self::SUCCESS;
    }

    private function registerPlugin(Filesystem $files): void
    {
        $path = app_path('Providers/Filament/AdminPanelProvider.php');

        if (! $files->exists($path)) {
            $this->components->warn('No admin panel provider found: add PrismBlogPlugin::make() to your panel.');

            return;
        }

        $contents = $files->get($path);

        if (str_contains($contents, 'PrismBlogPlugin')) {
            return;
        }

        if (! str_contains($contents, self::CorePluginCall)) {
            $this->components->warn('Add ->plugin(PrismBlogPlugin::make()) to your panel in '.$path.'.');

            return;
        }

        $contents = str_replace(self::CorePluginCall, self::CorePluginCall."\n            ->plugin(PrismBlogPlugin::make())", $contents);
        $contents = preg_replace('/^use PrismCms\\\\Filament\\\\PrismCmsPlugin;$/m', "$0\nuse ".str_replace('\\', '\\\\', self::PluginClass).';', $contents, 1);
        $files->put($path, $contents);
        $this->components->twoColumnDetail('app/Providers/Filament/AdminPanelProvider.php', '<fg=green>posts added</>');
    }

    /** On a site with Laravel Boost, lists this package so agents get its guidelines. */
    private function connectBoost(Filesystem $files): void
    {
        $path = base_path('boost.json');

        if (! $files->exists($path)) {
            return;
        }

        $boost = json_decode($files->get($path), true, flags: JSON_THROW_ON_ERROR);
        $packages = $boost['packages'] ?? [];

        if (in_array(self::PackageName, $packages, true)) {
            return;
        }

        $boost['packages'] = [...$packages, self::PackageName];
        $files->put($path, json_encode($boost, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);
        $this->components->twoColumnDetail('boost.json', '<fg=green>blog guidelines enabled</>');
    }
}
