<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Mensajes';
    protected static ?int $navigationSort = 10;

    public static function getNavigationBadge(): ?string
    {
        $unread = ContactMessage::where('read', false)->count();
        return $unread > 0 ? (string) $unread : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('name')->label('Nombre')->disabled(),
                Forms\Components\TextInput::make('email')->label('Email')->disabled(),
            ]),
            Forms\Components\TextInput::make('subject')->label('Asunto')->disabled()->columnSpanFull(),
            Forms\Components\Textarea::make('message')->label('Mensaje')->disabled()->rows(6)->columnSpanFull(),
            Forms\Components\Grid::make(3)->schema([
                Forms\Components\TextInput::make('locale')->label('Idioma')->disabled(),
                Forms\Components\TextInput::make('type')->label('Tipo')->disabled(),
                Forms\Components\Toggle::make('read')->label('Leído'),
            ]),
            Forms\Components\Textarea::make('notes')->label('Notas internas')->rows(3)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\IconColumn::make('read')
                    ->label('')
                    ->boolean()
                    ->trueIcon('heroicon-s-envelope-open')
                    ->falseIcon('heroicon-s-envelope')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->width('40px'),
                Tables\Columns\TextColumn::make('name')->label('Nombre')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('subject')->label('Asunto')->limit(40)->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Tipo')->badge(),
                Tables\Columns\TextColumn::make('locale')->label('Lang')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\Filter::make('unread')
                    ->label('Sin leer')
                    ->query(fn ($query) => $query->where('read', false))
                    ->default(),
            ])
            ->actions([
                Tables\Actions\Action::make('mark_read')
                    ->label('Marcar leído')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (ContactMessage $record) => ! $record->read)
                    ->action(function (ContactMessage $record) {
                        $record->update(['read' => true, 'read_at' => now()]);
                    }),
                Tables\Actions\EditAction::make()->label('Ver/editar'),
                Tables\Actions\DeleteAction::make()->label('Borrar'),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('mark_all_read')
                    ->label('Marcar como leídos')
                    ->icon('heroicon-o-check-badge')
                    ->action(fn ($records) => $records->each->update(['read' => true, 'read_at' => now()]))
                    ->deselectRecordsAfterCompletion(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'edit'  => Pages\EditContactMessage::route('/{record}/edit'),
        ];
    }
}
