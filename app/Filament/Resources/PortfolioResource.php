<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioResource\Pages;
use App\Models\Portfolio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'Portfolio';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make()->tabs([

                Forms\Components\Tabs\Tab::make('General')->schema([
                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true),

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

                Forms\Components\Tabs\Tab::make('Detalles')->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('client')->label('Cliente'),
                        Forms\Components\DatePicker::make('project_date')->label('Fecha del proyecto'),
                    ]),

                    Forms\Components\Toggle::make('show_client')
                        ->label('Mostrar nombre del cliente públicamente')
                        ->default(false),

                    Forms\Components\TextInput::make('url')
                        ->label('URL del proyecto (si es público)')
                        ->url(),

                    Forms\Components\TagsInput::make('services')
                        ->label('Servicios prestados')
                        ->separator(',')
                        ->placeholder('Diseño electrónico, PCB, Firmware...'),

                    Forms\Components\TagsInput::make('tags')
                        ->label('Tags técnicos')
                        ->separator(',')
                        ->placeholder('ESP32, NFC, Laravel...'),
                ]),

                Forms\Components\Tabs\Tab::make('Imágenes')->schema([
                    SpatieMediaLibraryFileUpload::make('cover')
                        ->label('Imagen principal')
                        ->collection('cover')
                        ->image()
                        ->imageEditor(),

                    SpatieMediaLibraryFileUpload::make('gallery')
                        ->label('Galería')
                        ->collection('gallery')
                        ->image()
                        ->multiple()
                        ->reorderable(),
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
                SpatieMediaLibraryImageColumn::make('cover')
                    ->label('')->collection('cover')->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Título')
                    ->getStateUsing(fn (Portfolio $record): string =>
                        implode(' · ', array_filter([
                            $record->getTranslation('title', 'es', false) ? 'ES: ' . $record->getTranslation('title', 'es', false) : null,
                            $record->getTranslation('title', 'en', false) ? 'EN: ' . $record->getTranslation('title', 'en', false) : null,
                        ]))
                    )
                    ->searchable(query: fn ($query, $search) => $query
                        ->whereRaw("JSON_EXTRACT(title, '$.es') LIKE ?", ["%$search%"])
                        ->orWhereRaw("JSON_EXTRACT(title, '$.en') LIKE ?", ["%$search%"])
                    ),
                Tables\Columns\TextColumn::make('client')
                    ->label('Cliente')->toggleable(),
                Tables\Columns\IconColumn::make('active')->label('Activo')->boolean(),
                Tables\Columns\IconColumn::make('featured')->label('Destacado')->boolean(),
                Tables\Columns\TextColumn::make('project_date')->label('Fecha')->date()->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('active')->label('Activo'),
                Tables\Filters\TernaryFilter::make('featured')->label('Destacado'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('order');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit'   => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
}
