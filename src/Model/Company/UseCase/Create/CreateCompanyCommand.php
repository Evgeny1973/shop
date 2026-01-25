<?php

declare(strict_types=1);

namespace App\Model\Company\UseCase\Create;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateCompanyCommand
{
    /**
     * @var string
     */
    #[Assert\NotBlank(message: 'Название компании не может быть пустым.')]
    public $name;

}
