<?php

declare(strict_types=1);

namespace App\Model\Vacancy\UseCase\Create;

use App\Model\Company\Entity\CompanyRepository;
use App\Model\Vacancy\Entity\Id;
use App\Model\Vacancy\Entity\Vacancy;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;

final readonly class CreateVacancyCommandHandler
{
    public function __construct(
        private CompanyRepository $companies,
        private EntityManagerInterface $em
    ) {
    }

    public function handle(CreateVacancyCommand $command): void
    {
        try {
            $company = $this->companies->get($command->companyId);
        } catch (EntityNotFoundException) {
            throw new \DomainException('Такой компании не существует');
        }

        $vacancy = new Vacancy(
            Id::next(),
            $command->title,
            $company
        );

        $this->em->persist($vacancy);
        $this->em->flush();
    }
}
