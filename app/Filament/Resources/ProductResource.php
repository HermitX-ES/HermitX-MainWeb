<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Category;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Productos';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make()->tabs([

                Forms\Components\Tabs\Tab::make('General')->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->helperText('URL amigable: nfc-reader-esp32'),
                        Forms\Components\Select::make('category_id')
                            ->label('Categoría')
                            ->options(Category::all()->pluck('name', 'id'))
                            ->searchable(),
                    ]),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('title.es')->label('Título (ES)')->required(),
                        Forms\Components\TextInput::make('title.en')->label('Título (EN)')->required(),
                    ]),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Textarea::make('short_description.es')->label('Descripción corta (ES)')->rows(2),
                        Forms\Components\Textarea::make('short_description.en')->label('Descripción corta (EN)')->rows(2),
                    ]),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\RichEditor::make('description.es')->label('Descripción completa (ES)'),
                        Forms\Components\RichEditor::make('description.en')->label('Descripción completa (EN)'),
                    ]),
                ]),

                Forms\Components\Tabs\Tab::make('Precio y stock')->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('price')->label('Precio')->numeric()->prefix('€'),
                        Forms\Components\TextInput::make('currency')->label('Moneda')->default('EUR')->maxLength(3),
                        Forms\Components\TextInput::make('sku')->label('SKU')->unique(ignoreRecord: true),
                    ]),
                ]),

                Forms\Components\Tabs\Tab::make('Imágenes')->schema([
                    SpatieMediaLibraryFileUpload::make('main')
                        ->label('Imagen principal')
                        ->collection('main')
                        ->image()->imageEditor(),
                    SpatieMediaLibraryFileUpload::make('gallery')
                        ->label('Galería')
                        ->collection('gallery')
                        ->image()->multiple()->reorderable(),
                ]),

                Forms\Components\Tabs\Tab::make('Documentación')->schema([
                    Forms\Components\Repeater::make('docSections')
                        ->relationship('docSections')
                        ->label('Secciones de documentación')
                        ->orderColumn('order')
                        ->collapsible()
                        ->cloneable()
                        ->addActionLabel('Añadir sección')
                        ->itemLabel(fn(array $state) => $state['title']['es'] ?? 'Nueva sección')
                        ->schema([

                            Forms\Components\Grid::make(3)->schema([
                                Forms\Components\Select::make('type')
                                    ->label('Tipo de sección')
                                    ->options([
                                        'overview' => '💡 Descripción general',
                                        'assembly' => '⚙️ Guía de montaje',
                                        'code' => '💻 Programación',
                                        'downloads' => '📦 Descargas',
                                        'projects' => '🚀 Proyectos',
                                        'faq' => '❓ FAQ',
                                        'changelog' => '📋 Changelog',
                                        'custom' => '📄 Personalizado',
                                    ])
                                    ->required()
                                    ->default('custom'),
                                Forms\Components\TextInput::make('title.es')->label('Título (ES)')->required(),
                                Forms\Components\TextInput::make('title.en')->label('Título (EN)')->required(),
                            ]),

                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\Textarea::make('description.es')->label('Intro sección (ES)')->rows(2),
                                Forms\Components\Textarea::make('description.en')->label('Intro sección (EN)')->rows(2),
                            ]),

                            Forms\Components\Toggle::make('active')->label('Sección activa')->default(true)->inline(),

                            Forms\Components\Repeater::make('blocks')
                                ->relationship('blocks')
                                ->label('Bloques de contenido')
                                ->orderColumn('order')
                                ->collapsible()
                                ->cloneable()
                                ->addActionLabel('Añadir bloque')
                                ->itemLabel(fn(array $state) => match ($state['type'] ?? '') {
                                    'text' => '📝 Texto',
                                    'code' => '💻 Código — ' . ($state['language'] ?? ''),
                                    'step' => '🔢 Paso — ' . ($state['content']['es']['title'] ?? ''),
                                    'warning' => '⚠️ Aviso',
                                    'video' => '🎥 Vídeo',
                                    'image' => '🖼️ Imagen',
                                    'download' => '📦 Descarga',
                                    default => 'Nuevo bloque',
                                })
                                ->schema([

                                    Forms\Components\Select::make('type')
                                        ->label('Tipo de bloque')
                                        ->options([
                                            'text' => '📝 Texto',
                                            'code' => '💻 Código',
                                            'step' => '🔢 Paso numerado',
                                            'warning' => '⚠️ Aviso / nota',
                                            'video' => '🎥 Vídeo',
                                            'image' => '🖼️ Imagen',
                                            'download' => '📦 Descarga',
                                        ])
                                        ->required()
                                        ->default('text')
                                        ->live()
                                        ->columnSpanFull(),

                                    // TEXTO
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\RichEditor::make('content.es')
                                            ->label('Contenido (ES)')
                                            ->toolbarButtons(['bold', 'italic', 'underline', 'strike', 'link', 'bulletList', 'orderedList', 'blockquote', 'h2', 'h3']),
                                        Forms\Components\RichEditor::make('content.en')
                                            ->label('Contenido (EN)')
                                            ->toolbarButtons(['bold', 'italic', 'underline', 'strike', 'link', 'bulletList', 'orderedList', 'blockquote', 'h2', 'h3']),
                                    ])->visible(fn(Forms\Get $get) => $get('type') === 'text'),

                                    // AVISO
                                    Forms\Components\Select::make('alert_level')
                                        ->label('Nivel')
                                        ->options([
                                            'info' => 'ℹ️ Info',
                                            'tip' => '💡 Tip',
                                            'warning' => '⚠️ Aviso',
                                            'danger' => '🚨 Peligro',
                                        ])
                                        ->default('info')
                                        ->visible(fn(Forms\Get $get) => $get('type') === 'warning'),
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\Textarea::make('content.es')->label('Texto aviso (ES)')->rows(3),
                                        Forms\Components\Textarea::make('content.en')->label('Texto aviso (EN)')->rows(3),
                                    ])->visible(fn(Forms\Get $get) => $get('type') === 'warning'),

                                    // PASO
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\TextInput::make('content.es.title')->label('Título paso (ES)'),
                                        Forms\Components\TextInput::make('content.en.title')->label('Título paso (EN)'),
                                    ])->visible(fn(Forms\Get $get) => $get('type') === 'step'),
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\Textarea::make('content.es.body')->label('Cuerpo paso (ES)')->rows(3),
                                        Forms\Components\Textarea::make('content.en.body')->label('Cuerpo paso (EN)')->rows(3),
                                    ])->visible(fn(Forms\Get $get) => $get('type') === 'step'),

                                    // CÓDIGO
                                    Forms\Components\Select::make('language')
                                        ->label('Lenguaje')
                                        ->options([
                                            'arduino' => 'Arduino',
                                            'cpp' => 'C++',
                                            'c' => 'C',
                                            'python' => 'Python',
                                            'javascript' => 'JavaScript',
                                            'typescript' => 'TypeScript',
                                            'php' => 'PHP',
                                            'bash' => 'Bash / Shell',
                                            'json' => 'JSON',
                                            'yaml' => 'YAML',
                                            'xml' => 'XML',
                                            'html' => 'HTML',
                                            'css' => 'CSS',
                                            'text' => 'Texto plano',
                                        ])
                                        ->default('arduino')
                                        ->visible(fn(Forms\Get $get) => $get('type') === 'code'),
                                    Forms\Components\Textarea::make('content.code')
                                        ->label('Código fuente')
                                        ->rows(12)
                                        ->extraAttributes(['style' => 'font-family: monospace; font-size: 13px;'])
                                        ->visible(fn(Forms\Get $get) => $get('type') === 'code'),
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\Textarea::make('content.caption.es')->label('Descripción código (ES)')->rows(2),
                                        Forms\Components\Textarea::make('content.caption.en')->label('Descripción código (EN)')->rows(2),
                                    ])->visible(fn(Forms\Get $get) => $get('type') === 'code'),

                                    // VÍDEO
                                    Forms\Components\TextInput::make('content.url')
                                        ->label('URL del vídeo (YouTube o Vimeo)')
                                        ->url()
                                        ->placeholder('https://youtube.com/watch?v=...')
                                        ->visible(fn(Forms\Get $get) => $get('type') === 'video'),
                                    // IMAGEN
                                    Forms\Components\TextInput::make('meta.url')
                                        ->label('URL de la imagen')
                                        ->url()
                                        ->placeholder('https://...')
                                        ->visible(fn(Forms\Get $get) => $get('type') === 'image'),
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\TextInput::make('meta.caption.es')->label('Pie de foto (ES)'),
                                        Forms\Components\TextInput::make('meta.caption.en')->label('Pie de foto (EN)'),
                                    ])->visible(fn(Forms\Get $get) => $get('type') === 'image'),
                                    // DESCARGA
                                    Forms\Components\Grid::make(2)->schema([
                                        Forms\Components\TextInput::make('content.es')->label('Etiqueta descarga (ES)'),
                                        Forms\Components\TextInput::make('content.en')->label('Etiqueta descarga (EN)'),
                                    ])->visible(fn(Forms\Get $get) => $get('type') === 'download'),
                                    Forms\Components\TextInput::make('meta.url')
                                        ->label('URL del archivo (enlace directo o ruta)')
                                        ->placeholder('https://... o /storage/...')
                                        ->visible(fn(Forms\Get $get) => $get('type') === 'download'),
                                    Forms\Components\Select::make('meta.type')
                                        ->label('Tipo de archivo')
                                        ->options([
                                            'schematics' => 'Esquemáticos (KiCad/PDF)',
                                            'models3d' => 'Modelos 3D (STL/STEP)',
                                            'libraries' => 'Librería Arduino',
                                            'firmware' => 'Firmware (.hex/.bin)',
                                            'other' => 'Otro',
                                        ])
                                        ->visible(fn(Forms\Get $get) => $get('type') === 'download'),

                                    Forms\Components\Toggle::make('active')
                                        ->label('Bloque activo')
                                        ->default(true)
                                        ->inline(),
                                ]),
                        ]),
                ]),

                Forms\Components\Tabs\Tab::make('Opciones')->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\Toggle::make('active')->label('Activo')->default(true),
                        Forms\Components\Toggle::make('featured')->label('Destacado'),
                        Forms\Components\TextInput::make('order')->label('Orden')->numeric()->default(0),
                    ]),
                ]),

            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('main')
                    ->label('')->collection('main')->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Nombre')
                    ->getStateUsing(fn (Product $record): string =>
                        implode(' · ', array_filter([
                            $record->getTranslation('title', 'es', false) ? 'ES: ' . $record->getTranslation('title', 'es', false) : null,
                            $record->getTranslation('title', 'en', false) ? 'EN: ' . $record->getTranslation('title', 'en', false) : null,
                        ]))
                    )
                    ->searchable(query: fn ($query, $search) => $query
                        ->whereRaw("JSON_EXTRACT(title, '$.es') LIKE ?", ["%$search%"])
                        ->orWhereRaw("JSON_EXTRACT(title, '$.en') LIKE ?", ["%$search%"])
                    ),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Categoría')->badge(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Precio')->money('EUR')->sortable(),
                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')->copyable(),
                Tables\Columns\IconColumn::make('active')->label('Activo')->boolean(),
                Tables\Columns\IconColumn::make('featured')->label('Destacado')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('active')->label('Activo'),
                Tables\Filters\TernaryFilter::make('featured')->label('Destacado'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('order');
    }

    public static function getRelationManagers(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
