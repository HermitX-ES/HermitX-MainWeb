<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalProducts  = Product::count();
        $activeProducts = Product::where('active', true)->count();

        $totalPosts     = Post::count();
        $publishedPosts = Post::where('active', true)->whereNotNull('published_at')->count();

        $totalPortfolio  = Portfolio::count();
        $activePortfolio = Portfolio::where('active', true)->count();

        $unreadMessages = ContactMessage::where('read', false)->count();
        $totalMessages  = ContactMessage::count();

        return [
            Stat::make('Productos', $activeProducts . ' / ' . $totalProducts)
                ->description($totalProducts - $activeProducts . ' inactivos')
                ->descriptionIcon('heroicon-m-cube')
                ->color($activeProducts < $totalProducts ? 'warning' : 'success')
                ->url(route('filament.admin.resources.products.index')),

            Stat::make('Posts publicados', $publishedPosts . ' / ' . $totalPosts)
                ->description($totalPosts - $publishedPosts . ' borradores')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color($totalPosts - $publishedPosts > 0 ? 'warning' : 'success')
                ->url(route('filament.admin.resources.posts.index')),

            Stat::make('Portfolio', $activePortfolio . ' / ' . $totalPortfolio)
                ->description($totalPortfolio - $activePortfolio . ' ocultos')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary')
                ->url(route('filament.admin.resources.portfolios.index')),

            Stat::make('Mensajes sin leer', $unreadMessages)
                ->description($totalMessages . ' mensajes en total')
                ->descriptionIcon('heroicon-m-envelope')
                ->color($unreadMessages > 0 ? 'danger' : 'success')
                ->url(route('filament.admin.resources.contact-messages.index')),
        ];
    }
}
