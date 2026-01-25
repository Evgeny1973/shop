<?php

declare(strict_types=1);

namespace App\Model\Company\Entity;

use Ramsey\Uuid\Uuid;
use Webmozart\Assert\Assert;

class Id
{
    private readonly string $value;

    public function __construct(string $value)
    {
        Assert::notEmpty($value);
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    /**
     * @throws \Exception
     */
    public static function next(): self
    {
        return new self(Uuid::uuid4()->toString());
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
