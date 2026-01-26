<?php

declare(strict_types=1);

namespace App\Model\Vacancy\UseCase\ChangeStatus;

use Symfony\Component\Validator\Constraints as Assert;

class ChangeStatusCommand
{
    #[Assert\NotBlank(message: 'Id вакансии не может быть пустым')]
    public string $vacancyId;

}
