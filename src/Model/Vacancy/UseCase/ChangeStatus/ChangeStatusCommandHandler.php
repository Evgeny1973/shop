<?php

declare(strict_types=1);

namespace App\Model\Vacancy\UseCase\ChangeStatus;

use App\Model\Vacancy\Entity\VacancyRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class ChangeStatusCommandHandler
{
    public function __construct(private VacancyRepository $vacancyRepository, private EntityManagerInterface $em)
    {
    }

    public function handle(ChangeStatusCommand $command): void
    {
        try {
            $vacancy = $this->vacancyRepository->get($command->vacancyId);

            $vacancy->changeStatus();
        } catch (\Throwable $e) {
            throw new \Exception($e->getMessage());
        }

        $this->em->flush();
    }
}
