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
 * Entity class for "candidates" table
 */
#[Entity]
#[Table(name: "candidates")]
class Candidate extends AbstractEntity
{
    #[Id]
    #[Column(type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(name: "Name", type: "string")]
    private string $name;

    #[Column(type: "string")]
    private string $picture;

    #[Column(name: "party_id", type: "integer")]
    private int $partyId;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): static
    {
        $this->id = $value;
        return $this;
    }

    public function getName(): string
    {
        return HtmlDecode($this->name);
    }

    public function setName(string $value): static
    {
        $this->name = RemoveXss($value);
        return $this;
    }

    public function getPicture(): string
    {
        return HtmlDecode($this->picture);
    }

    public function setPicture(string $value): static
    {
        $this->picture = RemoveXss($value);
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
}
