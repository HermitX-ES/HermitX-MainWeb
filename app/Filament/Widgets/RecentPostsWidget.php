<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentPostsWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Posts recientes';

    public function table(Table $table): Table
    {
        return $table
            ->query(Post::latest()->limit(5))
            ->columns([
                Tables\Columns\TextColumn::make('title.es')
                    ->label('Título')
                    ->limit(60),
                Tables\Columns\IconColumn::make('active')
                    ->label('Activo')
                    ->boolean(),
                Tables\Columns\IconColumn::make('featured')
                    ->label('Destacado')
                    ->boolean(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Publicado')
                    ->dateTime('d/m/Y')
                    ->placeholder('Borrador'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Editado')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Editar')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (Post $record) => route('filament.admin.resources.posts.edit', $record)),
            ])
            ->emptyStateHeading('Sin posts')
            ->emptyStateIcon('heroicon-o-newspaper')
            ->paginated(false);
    }
}
