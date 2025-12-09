<?php

namespace App\Domains\Sales\ValueObjects;

use InvalidArgumentException;

class Quantity
{
    private float $value;
    private string $unit;

    public function __construct(float $value, string $unit = 'pcs')
    {
        if ($value < 0) {
            throw new InvalidArgumentException('Quantity cannot be negative');
        }

        $this->value = round($value, 4); // Allow for fractional quantities
        $this->unit = $unit;
    }

    public static function fromFloat(float $value, string $unit = 'pcs'): self
    {
        return new self($value, $unit);
    }

    public static function zero(string $unit = 'pcs'): self
    {
        return new self(0, $unit);
    }

    public function getValue(): float
    {
        return $this->value;
    }

    public function getUnit(): string
    {
        return $this->unit;
    }

    public function add(Quantity $other): Quantity
    {
        $this->ensureSameUnit($other);

        return new Quantity($this->value + $other->value, $this->unit);
    }

    public function subtract(Quantity $other): Quantity
    {
        $this->ensureSameUnit($other);

        if ($other->value > $this->value) {
            throw new InvalidArgumentException('Cannot subtract more than available quantity');
        }

        return new Quantity($this->value - $other->value, $this->unit);
    }

    public function multiply(float $factor): Quantity
    {
        if ($factor < 0) {
            throw new InvalidArgumentException('Multiplication factor cannot be negative');
        }

        return new Quantity($this->value * $factor, $this->unit);
    }

    public function divide(float $divisor): Quantity
    {
        if ($divisor <= 0) {
            throw new InvalidArgumentException('Divisor must be positive');
        }

        return new Quantity($this->value / $divisor, $this->unit);
    }

    public function isGreaterThan(Quantity $other): bool
    {
        $this->ensureSameUnit($other);

        return $this->value > $other->value;
    }

    public function isGreaterThanOrEqual(Quantity $other): bool
    {
        $this->ensureSameUnit($other);

        return $this->value >= $other->value;
    }

    public function isZero(): bool
    {
        return $this->value == 0;
    }

    public function isPositive(): bool
    {
        return $this->value > 0;
    }

    public function equals(Quantity $other): bool
    {
        return $this->value === $other->value && $this->unit === $other->unit;
    }

    public function canFulfill(Quantity $required): bool
    {
        $this->ensureSameUnit($required);

        return $this->value >= $required->value;
    }

    public function __toString(): string
    {
        return $this->value . ' ' . $this->unit;
    }

    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'unit' => $this->unit,
        ];
    }

    public function toFloat(): float
    {
        return $this->value;
    }

    private function ensureSameUnit(Quantity $other): void
    {
        if ($this->unit !== $other->unit) {
            throw new InvalidArgumentException(
                "Cannot operate on quantities with different units: {$this->unit} vs {$other->unit}"
            );
        }
    }
}