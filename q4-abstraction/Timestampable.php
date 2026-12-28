<?php
// Name: Reginald Fiifi Osei-Bonsu | Student ID: 22492383 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
