<?php
// Name: Reginald Fiifi Osei-Bonsu | Student ID: 22492383 | Question 2

declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return "{$this->name} ({$this->sku}) - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be from 0 to 100.");
        }
        $this->price -= $this->price * $percent / 100;
    }
}
