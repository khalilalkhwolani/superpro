<?php

namespace App\Domains\Purchasing\ValueObjects;

use InvalidArgumentException;

class ContactInfo
{
    private string $contactPerson;
    private string $email;
    private string $phone;
    private ?string $secondaryPhone;

    public function __construct(
        string $contactPerson,
        string $email,
        string $phone,
        ?string $secondaryPhone = null
    ) {
        $this->validateContactInfo($contactPerson, $email, $phone);

        $this->contactPerson = trim($contactPerson);
        $this->email = trim($email);
        $this->phone = trim($phone);
        $this->secondaryPhone = $secondaryPhone ? trim($secondaryPhone) : null;
    }

    private function validateContactInfo(string $contactPerson, string $email, string $phone): void
    {
        if (empty($contactPerson)) {
            throw new InvalidArgumentException('Contact person is required');
        }

        if (empty($email)) {
            throw new InvalidArgumentException('Email is required');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email format');
        }

        if (empty($phone)) {
            throw new InvalidArgumentException('Phone number is required');
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['contact_person'] ?? '',
            $data['email'] ?? '',
            $data['phone'] ?? '',
            $data['secondary_phone'] ?? null
        );
    }

    public function getContactPerson(): string
    {
        return $this->contactPerson;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getSecondaryPhone(): ?string
    {
        return $this->secondaryPhone;
    }

    public function hasSecondaryPhone(): bool
    {
        return !empty($this->secondaryPhone);
    }

    public function updateEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email format');
        }

        $this->email = trim($email);
    }

    public function updatePhone(string $phone): void
    {
        if (empty($phone)) {
            throw new InvalidArgumentException('Phone number is required');
        }

        $this->phone = trim($phone);
    }

    public function updateSecondaryPhone(?string $secondaryPhone): void
    {
        $this->secondaryPhone = $secondaryPhone ? trim($secondaryPhone) : null;
    }

    public function equals(ContactInfo $other): bool
    {
        return $this->contactPerson === $other->contactPerson &&
               $this->email === $other->email &&
               $this->phone === $other->phone &&
               $this->secondaryPhone === $other->secondaryPhone;
    }

    public function __toString(): string
    {
        $contact = $this->contactPerson . ' (' . $this->email . ', ' . $this->phone . ')';

        if ($this->hasSecondaryPhone()) {
            $contact .= ' / ' . $this->secondaryPhone;
        }

        return $contact;
    }

    public function toArray(): array
    {
        return [
            'contact_person' => $this->contactPerson,
            'email' => $this->email,
            'phone' => $this->phone,
            'secondary_phone' => $this->secondaryPhone,
        ];
    }
}