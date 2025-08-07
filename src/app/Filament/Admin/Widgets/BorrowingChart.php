<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Borrowing;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class BorrowingChart extends ChartWidget
{
    protected static ?string $heading = 'Statistik Peminjaman Buku';
    protected static ?int $sort = 1; // Urutan di dashboard

    protected function getData(): array
    {
        $data = Borrowing::query()
            ->where('borrowed_at', '>=', Carbon::now()->subDays(7))
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->borrowed_at)->format('Y-m-d');
            });

        $labels = [];
        $values = [];

        $period = Carbon::now()->subDays(6)->startOfDay();
        for ($i = 0; $i < 7; $i++) {
            $date = $period->copy()->addDays($i)->format('Y-m-d');
            $labels[] = $date;
            $values[] = isset($data[$date]) ? count($data[$date]) : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Peminjaman',
                    'data' => $values,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line'; // Bisa diganti 'bar', 'pie', dll
    }
}
