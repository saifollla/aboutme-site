<?php
declare(strict_types=1);

/**
 * Graduation countdown + study progress (DD-25). Pure logic, no HTML — easy to test.
 * Grammar per language comes from I18n::plural (ru: год/года/лет, kk: no plural).
 */
final class Countdown
{
    private DateTimeImmutable $start;
    private DateTimeImmutable $end;
    private DateTimeImmutable $today;

    public function __construct(string $start, string $end, ?DateTimeImmutable $today = null)
    {
        $this->start = new DateTimeImmutable($start);
        $this->end = new DateTimeImmutable($end);
        $this->today = $today ?? new DateTimeImmutable('today');
    }

    public static function fromConfig(): self
    {
        return new self((string) config('studies_start', '2024-09-01'), (string) config('graduation_date', '2028-06-30'));
    }

    public function isDone(): bool
    {
        return $this->today >= $this->end;
    }

    /** e.g. "1 year 6 months" — days are shown only in the last year. Empty when done. */
    public function remaining(): string
    {
        if ($this->isDone()) {
            return '';
        }
        $d = $this->today->diff($this->end);
        $parts = [];
        if ($d->y > 0) {
            $parts[] = I18n::plural('unit.year', $d->y);
        }
        if ($d->m > 0) {
            $parts[] = I18n::plural('unit.month', $d->m);
        }
        if ($d->y === 0 && $d->d > 0) {
            $parts[] = I18n::plural('unit.day', $d->d);
        }
        return implode(' ', $parts);
    }

    /** 0–100: how much of the study period has passed. */
    public function percent(): int
    {
        $total = max(1, $this->end->getTimestamp() - $this->start->getTimestamp());
        $passed = $this->today->getTimestamp() - $this->start->getTimestamp();
        return (int) max(0, min(100, round($passed / $total * 100)));
    }
}
