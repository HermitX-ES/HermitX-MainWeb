<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestMessagesWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Mensajes recientes sin leer';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ContactMessage::query()
                    ->where('read', false)
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nombre'),
                Tables\Columns\TextColumn::make('email')->label('Email'),
                Tables\Columns\TextColumn::make('subject')->label('Asunto')->limit(50),
                Tables\Columns\TextColumn::make('created_at')->label('Recibido')->since()->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Ver')
                    ->icon('heroicon-o-eye')
                    ->url(fn (ContactMessage $record) => route('filament.admin.resources.contact-messages.edit', $record)),
                Tables\Actions\Action::make('mark_read')
                    ->label('Leído')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(function (ContactMessage $record) {
                        $record->update(['read' => true, 'read_at' => now()]);
                    }),
            ])
            ->emptyStateHeading('Todo al día')
            ->emptyStateDescription('No hay mensajes sin leer.')
            ->emptyStateIcon('heroicon-o-check-badge')
            ->paginated(false);
    }
}
