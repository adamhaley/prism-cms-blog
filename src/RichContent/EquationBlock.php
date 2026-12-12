<?php

declare(strict_types=1);

namespace PrismCms\Blog\RichContent;

use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Support\Icons\Heroicon;

/**
 * An equation on its own line: the editor stores the LaTeX the writer types, and the page
 * renders it with KaTeX through the <prism-equation> element. The LaTeX is only ever written
 * into an escaped attribute and text, never as HTML.
 */
class EquationBlock extends RichContentCustomBlock
{
    public static function getId(): string
    {
        return 'equation';
    }

    public static function getLabel(): string
    {
        return __('prism-blog::blog.equation.label');
    }

    public static function getIcon(): Heroicon
    {
        return Heroicon::OutlinedVariable;
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalWidth('3xl')
            ->schema([
                Textarea::make('latex')
                    ->label(__('prism-blog::blog.equation.latex'))
                    ->helperText(__('prism-blog::blog.equation.latex_help'))
                    ->required()
                    ->rows(3)
                    ->extraInputAttributes(['style' => 'font-family: ui-monospace, monospace', 'spellcheck' => 'false'])
                    ->live(debounce: 400),
                View::make('prism-blog::filament.equation-preview'),
                Section::make(__('prism-blog::blog.equation.cheat_sheet'))
                    ->collapsible()
                    ->collapsed()
                    ->schema([View::make('prism-blog::filament.latex-cheat-sheet')]),
            ]);
    }

    /** @param  array<string, mixed>  $config */
    public static function getPreviewLabel(array $config): string
    {
        return static::getLabel();
    }

    /** @param  array<string, mixed>  $config */
    public static function toPreviewHtml(array $config): string
    {
        return static::render($config);
    }

    /**
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $data
     */
    public static function toHtml(array $config, array $data): string
    {
        return static::render($config);
    }

    /** @param  array<string, mixed>  $config */
    private static function render(array $config): string
    {
        return view('prism-blog::components.equation', ['latex' => (string) ($config['latex'] ?? '')])->render();
    }
}
