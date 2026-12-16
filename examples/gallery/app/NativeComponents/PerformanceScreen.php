<?php

declare(strict_types=1);

namespace App\NativeComponents;

use App\Support\ThemeSync;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * /gallery/performance — synthetic collections for UI-006/UI-013 benchmarks
 * (100 / 500 / 1000 products in a virtualized grid or list).
 */
final class PerformanceScreen extends NativeComponent
{
    public int $count = 100;

    public string $mode = 'grid';

    public string $lastEvent = 'none';

    public function mount(): void
    {
        ThemeSync::ensure();
    }

    public function goBack(): void
    {
        $this->back();
    }

    public function setCount(int $count): void
    {
        $this->count = max(1, min(1000, $count));
    }

    public function grid(): void
    {
        $this->mode = 'grid';
    }

    public function list(): void
    {
        $this->mode = 'list';
    }

    public function tapItem(int $index): void
    {
        $this->lastEvent = 'perf: tap='.$index;
    }

    /** @return list<array{id: string, title: string, qty: string}> */
    public function items(): array
    {
        $items = [];

        for ($i = 1; $i <= $this->count; $i++) {
            $items[] = [
                'id' => 'p-'.$i,
                'title' => 'Producto '.$i,
                'qty' => (($i % 9) + 1).' ud',
            ];
        }

        return $items;
    }

    public function render(): View
    {
        return view('native.performance', [
            'items' => $this->items(),
        ]);
    }
}
