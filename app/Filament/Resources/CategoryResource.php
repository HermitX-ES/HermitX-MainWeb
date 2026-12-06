<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;
    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'Categorías';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('icon')
                    ->label('Icono (emoji)')
                    ->placeholder('📡'),
            ]),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('name.es')->label('Nombre (ES)')->required(),
                Forms\Components\TextInput::make('name.en')->label('Nombre (EN)')->required(),
            ]),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\Textarea::make('description.es')->label('Descripción (ES)')->rows(2),
                Forms\Components\Textarea::make('description.en')->label('Descripción (EN)')->rows(2),
            ]),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('order')->label('Orden')->numeric()->default(0),
                Forms\Components\Toggle::make('active')->label('Activa')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('icon')->label(''),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->getStateUsing(fn (Category $record): string =>
                        implode(' · ', array_filter([
                            $record->getTranslation('name', 'es', false) ? 'ES: ' . $record->getTranslation('name', 'es', false) : null,
                            $record->getTranslation('name', 'en', false) ? 'EN: ' . $record->getTranslation('name', 'en', false) : null,
                        ]))
                    )
                    ->searchable(query: fn ($query, $search) => $query
                        ->whereRaw("JSON_EXTRACT(name, '$.es') LIKE ?", ["%$search%"])
                        ->orWhereRaw("JSON_EXTRACT(name, '$.en') LIKE ?", ["%$search%"])
                    ),
                Tables\Columns\TextColumn::make('products_count')
                    ->label('Productos')
                    ->counts('products')
                    ->badge(),
                Tables\Columns\TextColumn::make('order')->label('Orden')->sortable(),
                Tables\Columns\IconColumn::make('active')->label('Activa')->boolean(),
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
            'index'  => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit'   => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
