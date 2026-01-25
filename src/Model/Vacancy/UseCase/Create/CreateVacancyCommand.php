<?php

declare(strict_types=1);

namespace App\Model\Vacancy\UseCase\Create;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateVacancyCommand
{
    /**
     * @var string
     */
    #[Assert\NotBlank(message: 'Не выбрано название вакансии')]
    public $title;

    /**
     * @var string
     */
    #[Assert\NotBlank(message: 'Не выбрана компания')]
    public $companyId;
}
