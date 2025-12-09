<?php

namespace App\Domains\Purchasing\ValueObjects;

use InvalidArgumentException;

class Address
{
    private string $street;
    private string $city;
    private string $state;
    private string $postalCode;
    private string $country;

    public function __construct(
        string $street,
        string $city,
        string $state = '',
        string $postalCode = '',
        string $country = 'Saudi Arabia'
    ) {
        $this->validateAddress($street, $city, $country);

        $this->street = trim($street);
        $this->city = trim($city);
        $this->state = trim($state);
        $this->postalCode = trim($postalCode);
        $this->country = trim($country);
    }

    private function validateAddress(string $street, string $city, string $country): void
    {
        if (empty($street)) {
            throw new InvalidArgumentException('Street address is required');
        }

        if (empty($city)) {
            throw new InvalidArgumentException('City is required');
        }

        if (empty($country)) {
            throw new InvalidArgumentException('Country is required');
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['street'] ?? '',
            $data['city'] ?? '',
            $data['state'] ?? '',
            $data['postal_code'] ?? '',
            $data['country'] ?? 'Saudi Arabia'
        );
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function getFullAddress(): string
    {
        $parts = [$this->street];

        if (!empty($this->city)) {
            $parts[] = $this->city;
        }

        if (!empty($this->state)) {
            $parts[] = $this->state;
        }

        if (!empty($this->postalCode)) {
            $parts[] = $this->postalCode;
        }

        $parts[] = $this->country;

        return implode(', ', $parts);
    }

    public function equals(Address $other): bool
    {
        return $this->street === $other->street &&
               $this->city === $other->city &&
               $this->state === $other->state &&
               $this->postalCode === $other->postalCode &&
               $this->country === $other->country;
    }

    public function __toString(): string
    {
        return $this->getFullAddress();
    }

    public function toArray(): array
    {
        return [
            'street' => $this->street,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
        ];
    }
}