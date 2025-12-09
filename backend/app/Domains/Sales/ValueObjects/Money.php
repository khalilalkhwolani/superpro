<?php

namespace App\Domains\Sales\ValueObjects;

use InvalidArgumentException;

class Money
{
    private float $amount;
    private string $currency;

    public function __construct(float $amount, string $currency = 'SAR')
    {
        if ($amount < 0) {
            throw new InvalidArgumentException('Amount cannot be negative');
        }

        $this->amount = round($amount, 2);
        $this->currency = strtoupper($currency);
    }

    public static function fromFloat(float $amount, string $currency = 'SAR'): self
    {
        return new self($amount, $currency);
    }

    public static function zero(string $currency = 'SAR'): self
    {
        return new self(0, $currency);
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function add(Money $other): Money
    {
        $this->ensureSameCurrency($other);

        return new Money($this->amount + $other->amount, $this->currency);
    }

    public function subtract(Money $other): Money
    {
        $this->ensureSameCurrency($other);

        if ($other->amount > $this->amount) {
            throw new InvalidArgumentException('Cannot subtract more than available amount');
        }

        return new Money($this->amount - $other->amount, $this->currency);
    }

    public function multiply(float $factor): Money
    {
        if ($factor < 0) {
            throw new InvalidArgumentException('Multiplication factor cannot be negative');
        }

        return new Money($this->amount * $factor, $this->currency);
    }

    public function applyDiscount(float $discountPercent): Money
    {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new InvalidArgumentException('Discount percentage must be between 0 and 100');
        }

        $discountAmount = ($this->amount * $discountPercent) / 100;
        return new Money($this->amount - $discountAmount, $this->currency);
    }

    public function applyTax(float $taxPercent): Money
    {
        if ($taxPercent < 0) {
            throw new InvalidArgumentException('Tax percentage cannot be negative');
        }

        $taxAmount = ($this->amount * $taxPercent) / 100;
        return new Money($this->amount + $taxAmount, $this->currency);
    }

    public function isGreaterThan(Money $other): bool
    {
        $this->ensureSameCurrency($other);

        return $this->amount > $other->amount;
    }

    public function isGreaterThanOrEqual(Money $other): bool
    {
        $this->ensureSameCurrency($other);

        return $this->amount >= $other->amount;
    }

    public function isZero(): bool
    {
        return $this->amount == 0;
    }

    public function isPositive(): bool
    {
        return $this->amount > 0;
    }

    public function equals(Money $other): bool
    {
        return $this->amount === $other->amount && $this->currency === $other->currency;
    }

    public function __toString(): string
    {
        return number_format($this->amount, 2) . ' ' . $this->currency;
    }

    public function toArray(): array
    {
        return [
            'amount' => $this->amount,
            'currency' => $this->currency,
        ];
    }

    public function toFloat(): float
    {
        return $this->amount;
    }

    private function ensureSameCurrency(Money $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException(
                "Cannot operate on money with different currencies: {$this->currency} vs {$other->currency}"
            );
        }
    }
}