<?php

declare(strict_types=1);

namespace App\Model\Vacancy\UseCase\ChangeStatus;

use Symfony\Component\Validator\Constraints as Assert;

final class ChangeStatusCommand
{
    public function __construct(
        #[Assert\NotBlank(message: 'Id вакансии не может быть пустым')]
        public string $vacancyId
    ) {
    }

}
