<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'Blog';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make()->tabs([

                Forms\Components\Tabs\Tab::make('Contenido')->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('category')
                            ->label('Categoría')
                            ->options([
                                'tutorial' => 'Tutorial',
                                'news'     => 'Noticias',
                                'project'  => 'Proyecto',
                                'tip'      => 'Tip',
                            ]),
                    ]),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('title.es')->label('Título (ES)')->required(),
                        Forms\Components\TextInput::make('title.en')->label('Título (EN)')->required(),
                    ]),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Textarea::make('excerpt.es')->label('Extracto (ES)')->rows(3),
                        Forms\Components\Textarea::make('excerpt.en')->label('Extracto (EN)')->rows(3),
                    ]),

                    Forms\Components\Repeater::make('blocks')
                        ->label('Contenido')
                        ->addActionLabel('Añadir bloque')
                        ->collapsible()
                        ->cloneable()
                        ->orderColumn(false)
                        ->itemLabel(fn (array $state): string => match ($state['type'] ?? '') {
                            'text'  => '📝 Texto',
                            'image' => '🖼️ Imagen',
                            'code'  => '💻 Código — ' . ($state['language'] ?? ''),
                            'video' => '🎥 Vídeo',
                            default => 'Bloque',
                        })
                        ->schema([
                            Forms\Components\Select::make('type')
                                ->label('Tipo')
                                ->options([
                                    'text'  => '📝 Texto',
                                    'image' => '🖼️ Imagen',
                                    'code'  => '💻 Código',
                                    'video' => '🎥 Vídeo',
                                ])
                                ->required()
                                ->default('text')
                                ->live()
                                ->columnSpanFull(),

                            // ── TEXTO ─────────────────────────────────────
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\RichEditor::make('es')
                                        ->label('Texto (ES)')
                                        ->toolbarButtons(['bold','italic','underline','strike','link','bulletList','orderedList','blockquote','h2','h3']),
                                    Forms\Components\RichEditor::make('en')
                                        ->label('Texto (EN)')
                                        ->toolbarButtons(['bold','italic','underline','strike','link','bulletList','orderedList','blockquote','h2','h3']),
                                ])
                                ->visible(fn (Forms\Get $get) => $get('type') === 'text'),

                            // ── IMAGEN ────────────────────────────────────
                            Forms\Components\FileUpload::make('file')
                                ->label('Subir imagen')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('blog-images')
                                ->visibility('public')
                                ->columnSpanFull()
                                ->helperText('Sube una imagen o usa la URL de abajo. La imagen subida tiene prioridad.')
                                ->visible(fn (Forms\Get $get) => $get('type') === 'image'),
                            Forms\Components\TextInput::make('url')
                                ->label('URL de imagen externa (opcional)')
                                ->url()
                                ->placeholder('https://...')
                                ->columnSpanFull()
                                ->visible(fn (Forms\Get $get) => $get('type') === 'image'),
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\TextInput::make('caption_es')->label('Pie de foto (ES)'),
                                    Forms\Components\TextInput::make('caption_en')->label('Pie de foto (EN)'),
                                ])
                                ->visible(fn (Forms\Get $get) => $get('type') === 'image'),

                            // ── VÍDEO ─────────────────────────────────────
                            Forms\Components\TextInput::make('url')
                                ->label('URL del vídeo (YouTube o Vimeo)')
                                ->url()
                                ->placeholder('https://youtube.com/watch?v=... o https://vimeo.com/...')
                                ->columnSpanFull()
                                ->visible(fn (Forms\Get $get) => $get('type') === 'video'),

                            // ── CÓDIGO ────────────────────────────────────
                            Forms\Components\Select::make('language')
                                ->label('Lenguaje')
                                ->options([
                                    'arduino'    => 'Arduino',
                                    'cpp'        => 'C++',
                                    'c'          => 'C',
                                    'python'     => 'Python',
                                    'javascript' => 'JavaScript',
                                    'typescript' => 'TypeScript',
                                    'php'        => 'PHP',
                                    'bash'       => 'Bash / Shell',
                                    'json'       => 'JSON',
                                    'yaml'       => 'YAML',
                                    'html'       => 'HTML',
                                    'css'        => 'CSS',
                                    'sql'        => 'SQL',
                                    'text'       => 'Texto plano',
                                ])
                                ->default('php')
                                ->columnSpanFull()
                                ->visible(fn (Forms\Get $get) => $get('type') === 'code'),
                            Forms\Components\Textarea::make('code')
                                ->label('Código')
                                ->rows(12)
                                ->extraAttributes(['style' => 'font-family: monospace; font-size: 13px;'])
                                ->columnSpanFull()
                                ->visible(fn (Forms\Get $get) => $get('type') === 'code'),
                        ])
                        ->columnSpanFull(),
                ]),

                Forms\Components\Tabs\Tab::make('Imagen y tags')->schema([
                    SpatieMediaLibraryFileUpload::make('cover')
                        ->label('Imagen de portada')
                        ->collection('cover')
                        ->image()
                        ->imageEditor(),

                    Forms\Components\TagsInput::make('tags')
                        ->label('Tags')
                        ->separator(','),
                ]),

                Forms\Components\Tabs\Tab::make('SEO')->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('meta_title.es')->label('Meta título (ES)'),
                        Forms\Components\TextInput::make('meta_title.en')->label('Meta título (EN)'),
                    ]),
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Textarea::make('meta_description.es')->label('Meta descripción (ES)')->rows(2),
                        Forms\Components\Textarea::make('meta_description.en')->label('Meta descripción (EN)')->rows(2),
                    ]),
                ]),

                Forms\Components\Tabs\Tab::make('Opciones')->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\Toggle::make('active')->label('Activo')->default(true),
                        Forms\Components\Toggle::make('featured')->label('Destacado'),
                        Forms\Components\DateTimePicker::make('published_at')->label('Fecha publicación'),
                    ]),
                ]),

            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')
                    ->label('')->collection('cover')->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Título')
                    ->getStateUsing(fn (Post $record): string =>
                        implode(' · ', array_filter([
                            $record->getTranslation('title', 'es', false) ? 'ES: ' . $record->getTranslation('title', 'es', false) : null,
                            $record->getTranslation('title', 'en', false) ? 'EN: ' . $record->getTranslation('title', 'en', false) : null,
                        ]))
                    )
                    ->searchable(query: fn ($query, $search) => $query
                        ->whereRaw("JSON_EXTRACT(title, '$.es') LIKE ?", ["%$search%"])
                        ->orWhereRaw("JSON_EXTRACT(title, '$.en') LIKE ?", ["%$search%"])
                    ),
                Tables\Columns\TextColumn::make('category')
                    ->label('Categoría')->badge(),
                Tables\Columns\IconColumn::make('active')->label('Activo')->boolean(),
                Tables\Columns\IconColumn::make('featured')->label('Destacado')->boolean(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Publicado')->date()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options([
                    'tutorial' => 'Tutorial',
                    'news'     => 'Noticias',
                    'project'  => 'Proyecto',
                    'tip'      => 'Tip',
                ]),
                Tables\Filters\TernaryFilter::make('active')->label('Activo'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('published_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit'   => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
