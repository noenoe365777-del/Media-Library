<?php
declare(strict_types=1);
namespace App\Modules\Catalog\Domain\ValueObjects;
class Category
{
    private const ALLOWED = [
        'books',
        'movies',
        'music'
    ];

    public function __construct(
        private string $value
    ) {
        if (!in_array($value, self::ALLOWED, true)) {
            throw new InvalidArgumentException(
                'Invalid category'
            );
        }
    }

    public function value(): string
    {
        return $this->value;
    }
}
?>