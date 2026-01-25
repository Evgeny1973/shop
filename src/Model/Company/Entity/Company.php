<?php

declare(strict_types=1);

namespace App\Model\Company\Entity;

use App\Model\Vacancy\Entity\Vacancy;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'companies')]
#[ORM\Index(columns: ['id'])]
#[ORM\Index(columns: ['status'])]
class Company
{
    #[ORM\Id]
    #[ORM\Column(type: 'company_id_type')]
    private Id $id;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(type: 'company_status_type', length: 255, nullable: false)]
    private ?Status $status = null;

    #[ORM\OneToMany(targetEntity: Vacancy::class, mappedBy: 'company')]
    #[ORM\JoinColumn(referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $vacancies;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private readonly \DateTimeImmutable $createdAt;

    public static function fromBlank(Id $id, string $name): self
    {
        $company = new self();
        $company->id = $id;
        $company->name = $name;
        $company->status = Status::ACTIVE();
        $company->vacancies = new ArrayCollection();
        $company->createdAt = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Moscow'));

        return $company;
    }

    public function isActive(): bool
    {
        return Status::ACTIVE === $this->status->getValue();
    }

    public function getId(): Id
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getVacancies(): Collection
    {
        return $this->vacancies;
    }

    public function getStatus(): ?Status
    {
        return $this->status;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}

