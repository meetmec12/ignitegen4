<?php

namespace PHPMaker2024\pollparrotapp2023ward\Entity;

use DateTime;
use DateTimeImmutable;
use DateInterval;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;
use Doctrine\ORM\Mapping\SequenceGenerator;
use Doctrine\DBAL\Types\Types;
use PHPMaker2024\pollparrotapp2023ward\AbstractEntity;
use PHPMaker2024\pollparrotapp2023ward\AdvancedSecurity;
use PHPMaker2024\pollparrotapp2023ward\UserProfile;
use function PHPMaker2024\pollparrotapp2023ward\Config;
use function PHPMaker2024\pollparrotapp2023ward\EntityManager;
use function PHPMaker2024\pollparrotapp2023ward\RemoveXss;
use function PHPMaker2024\pollparrotapp2023ward\HtmlDecode;
use function PHPMaker2024\pollparrotapp2023ward\EncryptPassword;

/**
 * Entity class for "totalresult" table
 */
#[Entity]
#[Table(name: "totalresult")]
class Totalresult extends AbstractEntity
{
    #[Id]
    #[Column(type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(name: "party_id", type: "integer")]
    private int $partyId;

    #[Column(name: "candidate_id", type: "integer", nullable: true)]
    private ?int $candidateId;

    #[Column(type: "string")]
    private string $acronym;

    #[Column(type: "integer")]
    private int $totalscore;

    #[Column(type: "integer")]
    private int $dispaystatus;

    public function __construct()
    {
        $this->totalscore = 0;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): static
    {
        $this->id = $value;
        return $this;
    }

    public function getPartyId(): int
    {
        return $this->partyId;
    }

    public function setPartyId(int $value): static
    {
        $this->partyId = $value;
        return $this;
    }

    public function getCandidateId(): ?int
    {
        return $this->candidateId;
    }

    public function setCandidateId(?int $value): static
    {
        $this->candidateId = $value;
        return $this;
    }

    public function getAcronym(): string
    {
        return HtmlDecode($this->acronym);
    }

    public function setAcronym(string $value): static
    {
        $this->acronym = RemoveXss($value);
        return $this;
    }

    public function getTotalscore(): int
    {
        return $this->totalscore;
    }

    public function setTotalscore(int $value): static
    {
        $this->totalscore = $value;
        return $this;
    }

    public function getDispaystatus(): int
    {
        return $this->dispaystatus;
    }

    public function setDispaystatus(int $value): static
    {
        $this->dispaystatus = $value;
        return $this;
    }
}
