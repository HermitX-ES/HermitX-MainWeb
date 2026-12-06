<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PurchaseLinkResource\Pages;
use App\Models\PurchaseLink;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PurchaseLinkResource extends Resource
{
    protected static ?string $model = PurchaseLink::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Enlaces de compra';
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(2)->schema([
                Forms\Components\Select::make('linkable_type')
                    ->label('Tipo')
                    ->options([
                        'App\Models\Product' => 'Producto',
                    ])
                    ->required()
                    ->live(),

                Forms\Components\Select::make('linkable_id')
                    ->label('Elemento')
                    ->options(function(Forms\Get $get) {
                        $type = $get('linkable_type');
                        if ($type === 'App\Models\Product') {
                            return Product::all()->pluck('title', 'id');
                        }
                        return [];
                    })
                    ->required()
                    ->searchable(),
            ]),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\Select::make('store')
                    ->label('Tienda')
                    ->options(PurchaseLink::STORES)
                    ->required(),

                Forms\Components\Select::make('locale')
                    ->label('Idioma')
                    ->options([
                        ''   => 'Todos los idiomas',
                        'es' => 'Solo español',
                        'en' => 'Solo inglés',
                    ])
                    ->nullable(),
            ]),

            Forms\Components\TextInput::make('url')
                ->label('URL de compra')
                ->url()
                ->required(),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('label.es')->label('Etiqueta botón (ES)')->placeholder('Comprar en Amazon'),
                Forms\Components\TextInput::make('label.en')->label('Etiqueta botón (EN)')->placeholder('Buy on Amazon'),
            ]),

            Forms\Components\Grid::make(3)->schema([
                Forms\Components\TextInput::make('price_override')
                    ->label('Precio en esta tienda')
                    ->numeric()
                    ->prefix('€'),
                Forms\Components\TextInput::make('order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('active')
                    ->label('Activo')
                    ->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('linkable_type')
                    ->label('Tipo')
                    ->formatStateUsing(fn($state) => $state === 'App\Models\Product' ? '🛍 Producto' : '📖 Módulo')
                    ->badge(),
                Tables\Columns\TextColumn::make('linkable.title')
                    ->label('Elemento')
                    ->searchable(),
                Tables\Columns\TextColumn::make('store')
                    ->label('Tienda')
                    ->badge(),
                Tables\Columns\TextColumn::make('locale')
                    ->label('Idioma')
                    ->badge()
                    ->formatStateUsing(fn($state) => $state ?: 'Todos'),
                Tables\Columns\TextColumn::make('price_override')
                    ->label('Precio')
                    ->money('EUR'),
                Tables\Columns\IconColumn::make('active')->label('Activo')->boolean(),
                Tables\Columns\TextColumn::make('order')->label('Orden')->sortable(),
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
            'index'  => Pages\ListPurchaseLinks::route('/'),
            'create' => Pages\CreatePurchaseLink::route('/create'),
            'edit'   => Pages\EditPurchaseLink::route('/{record}/edit'),
        ];
    }
}
