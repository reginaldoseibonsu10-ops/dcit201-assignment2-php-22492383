<?php
// Name: Reginald Fiifi Osei-Bonsu | Student ID: 22492383 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
