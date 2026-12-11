<?php

namespace App\Filament\Widgets;

use App\Models\Message;
use App\Models\Visit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Schema;

class NewsStatsOverview extends BaseWidget
{
    protected static bool $isLazy = false;

    protected static ?string $pollingInterval = '3s';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $hasVisits = Schema::hasTable('visits');
        $totalOverall = $hasVisits ? Visit::count() : 0;
        $todayVisits = $hasVisits ? Visit::whereDate('visited_at', today())->count() : 0;
        $monthVisits = $hasVisits
            ? Visit::whereYear('visited_at', now()->year)
                ->whereMonth('visited_at', now()->month)
                ->count()
            : 0;

        $hasMessages = Schema::hasTable('messages');
        $ratingCount = $hasMessages ? Message::whereNotNull('rating')->count() : 0;
        $avgRating = ($hasMessages && $ratingCount > 0)
            ? number_format((float) Message::whereNotNull('rating')->avg('rating'), 1)
            : '0.0';

        // Real-time 7-hour trend for today
        $todayTrend = [];
        if ($hasVisits) {
            for ($h = 6; $h >= 0; $h--) {
                $from = now()->subHours($h)->startOfHour();
                $to = now()->subHours($h)->endOfHour();
                $todayTrend[] = Visit::whereBetween('visited_at', [$from, $to])->count();
            }
        } else {
            $todayTrend = [0, 0, 0, 0, 0, 0, 0];
        }

        // Real-time 7-day trend for overall / monthly
        $dailyTrend = [];
        if ($hasVisits) {
            for ($d = 6; $d >= 0; $d--) {
                $dailyTrend[] = Visit::whereDate('visited_at', now()->subDays($d)->toDateString())->count();
            }
        } else {
            $dailyTrend = [0, 0, 0, 0, 0, 0, 0];
        }

        $ratingTrend = $ratingCount > 0
            ? [0, 0, 0, 0, 0, (float) $avgRating, (float) $avgRating]
            : [0, 0, 0, 0, 0, 0, 0];

        return [
            Stat::make('Total Pengunjung (Keseluruhan)', number_format($totalOverall))
                ->description('Total klik / akumulasi pengunjung web')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('danger')
                ->chart($dailyTrend),

            Stat::make('Total Pengunjung Hari Ini', number_format($todayVisits))
                ->description('Jumlah klik menu hari ini')
                ->descriptionIcon('heroicon-m-clock')
                ->color('success')
                ->chart($todayTrend),

            Stat::make('Total Pengunjung Bulan Ini', number_format($monthVisits))
                ->description('Jumlah klik menu bulan ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('danger')
                ->chart($dailyTrend),

            Stat::make('Total Rating Aplikasi', "{$avgRating} / 5.0")
                ->description(number_format($ratingCount) . ' Ulasan Kepuasan Pembaca')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning')
                ->chart($ratingTrend),
        ];
    }
}
