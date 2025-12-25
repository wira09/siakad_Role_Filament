<?php

namespace App\Filament\Resources\AdminPanelResource\Widgets;

use App\Models\Nilai;
use App\Models\MataPelajaran;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        if (auth()->user()->hasRole('guru')) {
            $matpelCount = MataPelajaran::where('guru_id', auth()->id())->count();
            $siswaCount = Nilai::whereHas('mataPelajaran', fn($q) => $q->where('guru_id', auth()->id()))
                ->distinct('siswa_id')->count();

            return [
                Stat::make('Mata Pelajaran', $matpelCount),
                Stat::make('Siswa Dinilai', $siswaCount),
            ];
        }

        return [];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
