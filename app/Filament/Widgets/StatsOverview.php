<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalPosts = \App\Models\Post::count(); 
        $totalPages = \App\Models\Page::count(); 
        $totalDocuments = \App\Models\Document::count(); 

        return [
            Stat::make('Total Berita', number_format($totalPosts)),
            Stat::make('Total Halaman', number_format($totalPages)),
            Stat::make('Total Dokumen', number_format($totalDocuments)),
        ];
    }
}
