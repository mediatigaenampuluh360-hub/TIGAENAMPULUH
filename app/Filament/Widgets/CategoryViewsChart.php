<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class CategoryViewsChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Kunjungan per Kategori (Top 10)';

    protected static ?string $description = 'Distribusi pembaca aktif berdasarkan kategori berita paling populer di TIGAENAMPULUH.ONLINE.';

    protected static bool $isLazy = false;

    protected static ?string $pollingInterval = '5s';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $categories = Category::withSum('posts', 'views_count')
            ->orderByDesc('posts_sum_views_count')
            ->take(10)
            ->get();

        $labels = $categories->pluck('name')->all();
        $values = $categories->map(fn ($cat) => (int) ($cat->posts_sum_views_count ?? 0))->all();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pembaca',
                    'data' => $values,
                    'backgroundColor' => '#DC2626',
                    'hoverBackgroundColor' => '#B91C1C',
                    'borderColor' => '#DC2626',
                    'borderRadius' => 6,
                    'borderSkipped' => 'bottom',
                    'maxBarThickness' => 72,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(156, 163, 175, 0.18)',
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }
}
