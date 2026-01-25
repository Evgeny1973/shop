<?php

declare(strict_types=1);

namespace App\Model\Company\UseCase\Create;

use App\Model\Company\Entity\Company;
use App\Model\Company\Entity\Id;
use Doctrine\ORM\EntityManagerInterface;

final readonly class CreateCompanyCommandHandler
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function handle(CreateCompanyCommand $command): void
    {
        $company = Company::fromBlank(
            Id::next(),
            $command->name,
        );

        $this->em->persist($company);
        $this->em->flush();
    }
}
