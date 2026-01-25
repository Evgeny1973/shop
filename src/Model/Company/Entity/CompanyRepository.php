<?php

declare(strict_types=1);

namespace App\Model\Company\Entity;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Doctrine\ORM\EntityRepository;

final class CompanyRepository
{
    private EntityRepository $repository;

    public function __construct(private EntityManagerInterface $em)
    {
        $this->repository = $em->getRepository(Company::class);
    }

    public function get(string $id): Company
    {
        if (!$company = $this->repository->find($id)) {
            throw new EntityNotFoundException('Company not found');
        }

        return $company;
    }

    public function add(Company $company): void
    {
        $this->em->persist($company);
    }
}
