<?php

declare(strict_types=1);

namespace App\Model\Vacancy\Entity;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Doctrine\ORM\EntityRepository;

final readonly class VacancyRepository
{
    private EntityRepository $repository;

    public function __construct(private EntityManagerInterface $em)
    {
        $this->repository = $em->getRepository(Vacancy::class);
    }

    public function get(string $id): Vacancy
    {
        if (!$vacancy = $this->repository->find($id)) {
            throw new EntityNotFoundException('Vacancy not found');
        }

        return $vacancy;
    }

    public function findAll(): array
    {
        return $this->repository->findAll();
    }
}
