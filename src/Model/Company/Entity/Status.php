<?php

declare(strict_types=1);

namespace App\Model\Company\Entity;

use Webmozart\Assert\Assert;

class Status
{
    public const string BLOCKED = 'blocked';
    public const string ACTIVE = 'active';

    private readonly string $value;

    public function __construct(string $value)
    {
        Assert::oneOf($value, [
            self::ACTIVE,
            self::BLOCKED,
        ]);

        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public static function active(): Status
    {
        return new self(self::ACTIVE);
    }

    public static function block(): Status
    {
        return new self(self::BLOCKED);
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
