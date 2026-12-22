<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 4: Abstraction

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
