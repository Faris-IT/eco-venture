<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Team;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EcoStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Products', Product::count())
                ->description('Total products')
                ->icon('heroicon-o-shopping-bag'),

            Stat::make('Categories', Category::count())
                ->description('Total categories')
                ->icon('heroicon-o-tag'),

            Stat::make('Gallery', Gallery::count())
                ->description('Total gallery images')
                ->icon('heroicon-o-photo'),

            Stat::make('Team', Team::count())
                ->description('Total team members')
                ->icon('heroicon-o-user-group'),

            Stat::make('Unread Contacts', Contact::where('status', 'unread')->count())
                ->description('Messages need attention')
                ->icon('heroicon-o-envelope'),

            Stat::make('Featured Products', Product::where('is_featured', true)->count())
                ->description('Featured products')
                ->icon('heroicon-o-star'),
        ];
    }
}