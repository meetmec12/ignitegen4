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
 * Entity class for "parties" table
 */
#[Entity]
#[Table(name: "parties")]
class Party extends AbstractEntity
{
    #[Id]
    #[Column(type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(type: "string")]
    private string $partylogo;

    #[Column(type: "string")]
    private string $partyname;

    #[Column(type: "string")]
    private string $acronym;

    #[Column(type: "integer")]
    private int $status;

    #[Column(name: "is_main", type: "boolean")]
    private bool $isMain;

    public function __construct()
    {
        $this->status = 1;
        $this->isMain = false;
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

    public function getPartylogo(): string
    {
        return HtmlDecode($this->partylogo);
    }

    public function setPartylogo(string $value): static
    {
        $this->partylogo = RemoveXss($value);
        return $this;
    }

    public function getPartyname(): string
    {
        return HtmlDecode($this->partyname);
    }

    public function setPartyname(string $value): static
    {
        $this->partyname = RemoveXss($value);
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

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $value): static
    {
        $this->status = $value;
        return $this;
    }

    public function getIsMain(): bool
    {
        return $this->isMain;
    }

    public function setIsMain(bool $value): static
    {
        $this->isMain = $value;
        return $this;
    }
}
