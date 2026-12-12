<?php

declare(strict_types=1);

namespace PrismCms\Blog\Filament\Resources\Posts;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use PrismCms\Blog\Filament\Resources\Posts\Pages\CreatePost;
use PrismCms\Blog\Filament\Resources\Posts\Pages\EditPost;
use PrismCms\Blog\Filament\Resources\Posts\Pages\ListPosts;
use PrismCms\Blog\Models\Post;
use PrismCms\Blog\RichContent\EquationBlock;

/**
 * Posts: write in the rich editor (with an Equation block when equations are on), give a
 * publish date to publish, leave it empty for a draft.
 */
class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationLabel(): string
    {
        return __('prism-blog::blog.admin.navigation');
    }

    public static function getModelLabel(): string
    {
        return __('prism-blog::blog.admin.model');
    }

    public static function getPluralModelLabel(): string
    {
        return __('prism-blog::blog.admin.models');
    }

    public static function form(Schema $schema): Schema
    {
        $disk = config('prism-blog.disk');
        $directory = config('prism-blog.directory');

        return $schema->columns(3)->components([
            Group::make([
                Section::make(__('prism-blog::blog.admin.content'))->schema([
                    TextInput::make('title')
                        ->label(__('prism-blog::blog.fields.title'))
                        ->required()
                        ->maxLength(255),
                    Textarea::make('excerpt')
                        ->label(__('prism-blog::blog.fields.excerpt'))
                        ->helperText(__('prism-blog::blog.fields.excerpt_help'))
                        ->rows(2)
                        ->maxLength(500),
                    RichEditor::make('body')
                        ->label(__('prism-blog::blog.fields.body'))
                        ->json()
                        ->fileAttachmentsDisk($disk)
                        ->fileAttachmentsDirectory($directory)
                        ->fileAttachmentsVisibility('public')
                        ->customBlocks(config('prism-blog.equations') ? [EquationBlock::class] : [])
                        ->extraInputAttributes(['style' => 'min-height: 24rem']),
                ]),
            ])->columnSpan(['lg' => 2]),
            Group::make([
                Section::make(__('prism-blog::blog.admin.publishing'))->schema([
                    DateTimePicker::make('published_at')
                        ->label(__('prism-blog::blog.fields.published_at'))
                        ->helperText(__('prism-blog::blog.fields.published_at_help'))
                        ->seconds(false),
                    TextInput::make('slug')
                        ->label(__('prism-blog::blog.fields.slug'))
                        ->prefix(trim(config('prism-blog.path'), '/').'/')
                        ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? Str::slug($state) : null)
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),
                ]),
                Section::make(__('prism-blog::blog.fields.cover_image'))->schema([
                    FileUpload::make('cover_image')
                        ->hiddenLabel()
                        ->image()
                        ->disk($disk)
                        ->directory($directory)
                        ->visibility('public'),
                    TextInput::make('cover_image_alt')
                        ->label(__('prism-blog::blog.fields.cover_image_alt'))
                        ->helperText(__('prism-blog::blog.fields.cover_image_alt_help')),
                ]),
                Section::make(__('prism-blog::blog.admin.search'))->collapsible()->collapsed()->schema([
                    TextInput::make('meta_title')->label(__('prism-blog::blog.fields.meta_title'))->maxLength(255),
                    Textarea::make('meta_description')
                        ->label(__('prism-blog::blog.fields.meta_description'))
                        ->helperText(__('prism-blog::blog.fields.meta_description_help'))
                        ->rows(3)
                        ->maxLength(500),
                ]),
            ])->columnSpan(['lg' => 1]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort(fn ($query) => $query->orderByRaw('published_at is null desc')->orderByDesc('published_at'))
            ->columns([
                TextColumn::make('title')->label(__('prism-blog::blog.fields.title'))->searchable()->wrap(),
                TextColumn::make('status')
                    ->label(__('prism-blog::blog.admin.status'))
                    ->badge()
                    ->state(fn (Post $record): string => match (true) {
                        $record->published_at === null => __('prism-blog::blog.admin.draft'),
                        $record->isPublished() => __('prism-blog::blog.admin.published'),
                        default => __('prism-blog::blog.admin.scheduled'),
                    })
                    ->color(fn (Post $record): string => match (true) {
                        $record->published_at === null => 'gray',
                        $record->isPublished() => 'success',
                        default => 'warning',
                    }),
                TextColumn::make('published_at')->label(__('prism-blog::blog.fields.published_at'))->date()->sortable()->placeholder('—'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label(__('prism-blog::blog.admin.view'))
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Post $record): string => $record->url(), shouldOpenInNewTab: true),
                EditAction::make(),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
