<?php
// Name: Kingsley Mawuli Torkuebu
// Student ID: 22442654
// Question 4: Abstraction

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
