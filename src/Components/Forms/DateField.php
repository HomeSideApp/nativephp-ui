<?php

namespace HomeSide\NativeUi\Components\Forms;

use DateTimeImmutable;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-date-field — calendar date picker (trigger + "Hoy" + overlay calendar),
 * matching the HomeSide datepicker prototype.
 *
 * Props: label, value (YYYY-MM-DD), placeholder, min, max, expanded,
 *        view-year, view-month (1..12)
 * Events: toggle-requested, dismissed, month-changed (int -1/+1),
 *         value-changed (string YYYY-MM-DD)
 */
final class DateField extends NativeComponent
{
    public const MONTHS = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    public const MONTHS_SHORT = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

    public string $label = '';

    public string $value = '';

    public string $placeholder = 'Seleccionar fecha';

    public string $min = '';

    public string $max = '';

    public bool $expanded = false;

    public int $viewYear = 0;

    public int $viewMonth = 0;

    public function requestToggle(): void
    {
        $this->emit('toggle-requested');
    }

    public function dismiss(): void
    {
        $this->emit('dismissed');
    }

    public function monthPrev(): void
    {
        $this->emit('month-changed', -1);
    }

    public function monthNext(): void
    {
        $this->emit('month-changed', 1);
    }

    public function pick(string $date): void
    {
        if (! $this->inRange($date)) {
            return;
        }

        $this->emit('value-changed', $date);
    }

    public function requestToday(): void
    {
        $today = date('Y-m-d');

        if ($this->inRange($today)) {
            $this->emit('value-changed', $today);
        }

        $this->emit('dismissed');
    }

    public function requestYesterday(): void
    {
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        if ($this->inRange($yesterday)) {
            $this->emit('value-changed', $yesterday);
        }

        $this->emit('dismissed');
    }

    public function display(): string
    {
        if (! $this->isDate($this->value)) {
            return '';
        }

        $date = new DateTimeImmutable($this->value);

        return $date->format('j').' '.self::MONTHS_SHORT[$date->format('n') - 1].' '.$date->format('Y');
    }

    /**
     * @return list<list<array{day: int, date: string, selected: bool, today: bool, disabled: bool}|null>>
     */
    public function weeks(): array
    {
        [$year, $month] = $this->resolvedView();

        $first = new DateTimeImmutable(sprintf('%04d-%02d-01', $year, $month));
        $offset = (int) $first->format('N') - 1; // Monday-first
        $daysInMonth = (int) $first->format('t');
        $today = date('Y-m-d');

        $cells = array_fill(0, $offset, null);

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $cells[] = [
                'day' => $day,
                'date' => $date,
                'selected' => $date === $this->value,
                'today' => $date === $today,
                'disabled' => ! $this->inRange($date),
            ];
        }

        while (count($cells) % 7 !== 0) {
            $cells[] = null;
        }

        return array_chunk($cells, 7);
    }

    public function monthLabel(): string
    {
        [$year, $month] = $this->resolvedView();

        return ucfirst(self::MONTHS[$month - 1]).' '.$year;
    }

    /** @return array{0: int, 1: int} */
    private function resolvedView(): array
    {
        $year = $this->viewYear > 0 ? $this->viewYear : (int) date('Y');
        $month = $this->viewMonth >= 1 && $this->viewMonth <= 12 ? $this->viewMonth : (int) date('n');

        return [$year, $month];
    }

    private function isDate(string $value): bool
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1
            && checkdate((int) substr($value, 5, 2), (int) substr($value, 8, 2), (int) substr($value, 0, 4));
    }

    private function inRange(string $date): bool
    {
        if ($this->min !== '' && $date < $this->min) {
            return false;
        }

        if ($this->max !== '' && $date > $this->max) {
            return false;
        }

        return true;
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.date-field', [
            'display' => $this->display(),
            'weeks' => $this->weeks(),
            'monthLabel' => $this->monthLabel(),
            'weekdays' => ['L', 'M', 'X', 'J', 'V', 'S', 'D'],
        ]);
    }
}
