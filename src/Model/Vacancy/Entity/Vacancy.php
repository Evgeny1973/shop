<?php

declare(strict_types=1);

namespace App\Model\Vacancy\Entity;

use App\Model\Company\Entity\Company;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Entity;

#[Entity]
#[ORM\Table(name: 'vacancies')]
#[ORM\Index(name: 'company_vacancy_idx', columns: ['company_id'])]
class Vacancy
{
    private const int DISABLED = 0;
    private const int PUBLISHED = 1;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $status;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private readonly \DateTimeImmutable $createdAt;

    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: 'vacancy_id_type')]
        private Id $id,

        #[ORM\Column(type: Types::STRING, nullable: false)]
        private string $title,

        #[ORM\ManyToOne(targetEntity: Company::class, inversedBy: 'vacancies')]
        #[ORM\JoinColumn(referencedColumnName: 'id', nullable: false)]
        private Company $company,
    ) {
        $this->createdAt = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Moscow'));
        $this->status = self::DISABLED;
    }

    public function publish(): void
    {
        $this->status = self::PUBLISHED;
    }

    public function disable(): void
    {
        $this->status = self::DISABLED;
    }

    public function isActive(): bool
    {
        return 1 === $this->status;
    }

    public function changeStatus(): void
    {
        if (!$this->isActive() && $this->company->isActive()) {
            $this->publish();
        } else {
            $this->disable();
        }
    }

    public function getId(): Id
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function getCompany(): Company
    {
        return $this->company;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
