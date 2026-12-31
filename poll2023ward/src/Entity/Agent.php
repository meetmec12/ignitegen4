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
 * Entity class for "agents" table
 */
#[Entity]
#[Table(name: "agents")]
class Agent extends AbstractEntity
{
    #[Id]
    #[Column(type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(name: "FullName", type: "string")]
    private string $fullName;

    #[Column(name: "State_id", type: "integer")]
    private int $stateId;

    #[Column(name: "LGA_id", type: "integer", nullable: true)]
    private ?int $lgaId;

    #[Column(name: "Ward_id", type: "integer")]
    private int $wardId;

    #[Column(name: "Unit_id", type: "integer")]
    private int $unitId;

    #[Column(name: "Username", type: "string")]
    private string $username;

    #[Column(name: "Password", type: "string")]
    private string $password;

    #[Column(name: "Phone", type: "string", nullable: true)]
    private ?string $phone;

    #[Column(name: "Email", type: "string")]
    private string $email;

    #[Column(name: "Activated", type: "integer")]
    private int $activated;

    #[Column(name: "Userlevel", type: "integer")]
    private int $userlevel;

    #[Column(name: "Created_on", type: "datetime", nullable: true)]
    private ?DateTime $createdOn;

    #[Column(name: "Location", type: "string", nullable: true)]
    private ?string $location;

    #[Column(type: "integer", nullable: true)]
    private ?int $haslogin;

    public function __construct()
    {
        $this->activated = 0;
        $this->userlevel = 0;
        $this->haslogin = 0;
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

    public function getFullName(): string
    {
        return HtmlDecode($this->fullName);
    }

    public function setFullName(string $value): static
    {
        $this->fullName = RemoveXss($value);
        return $this;
    }

    public function getStateId(): int
    {
        return $this->stateId;
    }

    public function setStateId(int $value): static
    {
        $this->stateId = $value;
        return $this;
    }

    public function getLgaId(): ?int
    {
        return $this->lgaId;
    }

    public function setLgaId(?int $value): static
    {
        $this->lgaId = $value;
        return $this;
    }

    public function getWardId(): int
    {
        return $this->wardId;
    }

    public function setWardId(int $value): static
    {
        $this->wardId = $value;
        return $this;
    }

    public function getUnitId(): int
    {
        return $this->unitId;
    }

    public function setUnitId(int $value): static
    {
        $this->unitId = $value;
        return $this;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $value): static
    {
        $this->username = $value;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $value): static
    {
        $this->password = EncryptPassword(Config("CASE_SENSITIVE_PASSWORD") ? $value : strtolower($value));
        return $this;
    }

    public function getPhone(): ?string
    {
        return HtmlDecode($this->phone);
    }

    public function setPhone(?string $value): static
    {
        $this->phone = RemoveXss($value);
        return $this;
    }

    public function getEmail(): string
    {
        return HtmlDecode($this->email);
    }

    public function setEmail(string $value): static
    {
        $this->email = RemoveXss($value);
        return $this;
    }

    public function getActivated(): int
    {
        return $this->activated;
    }

    public function setActivated(int $value): static
    {
        $this->activated = $value;
        return $this;
    }

    public function getUserlevel(): int
    {
        return $this->userlevel;
    }

    public function setUserlevel(int $value): static
    {
        $this->userlevel = $value;
        return $this;
    }

    public function getCreatedOn(): ?DateTime
    {
        return $this->createdOn;
    }

    public function setCreatedOn(?DateTime $value): static
    {
        $this->createdOn = $value;
        return $this;
    }

    public function getLocation(): ?string
    {
        return HtmlDecode($this->location);
    }

    public function setLocation(?string $value): static
    {
        $this->location = RemoveXss($value);
        return $this;
    }

    public function getHaslogin(): ?int
    {
        return $this->haslogin;
    }

    public function setHaslogin(?int $value): static
    {
        $this->haslogin = $value;
        return $this;
    }

    // Get login arguments
    public function getLoginArguments(): array
    {
        return [
            "userName" => $this->get('Username'),
            "userId" => $this->get('Ward_id'),
            "parentUserId" => null,
            "userLevel" => $this->get('Userlevel') ?? AdvancedSecurity::ANONYMOUS_USER_LEVEL_ID,
            "userPrimaryKey" => $this->get('id'),
        ];
    }
}
