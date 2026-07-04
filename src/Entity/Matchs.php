<?php

namespace App\Entity;

use App\Repository\MatchsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MatchsRepository::class)]
class Matchs
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $dateHeure = null;

    #[ORM\Column(nullable: true)]
    private ?int $scoreEquipe1 = null;

    #[ORM\Column(nullable: true)]
    private ?int $scoreEquipe2 = null;

    #[ORM\Column]
    private ?bool $termine = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateHeure(): ?\DateTime
    {
        return $this->dateHeure;
    }

    public function setDateHeure(\DateTime $dateHeure): static
    {
        $this->dateHeure = $dateHeure;

        return $this;
    }

    public function getScoreEquipe1(): ?int
    {
        return $this->scoreEquipe1;
    }

    public function setScoreEquipe1(?int $scoreEquipe1): static
    {
        $this->scoreEquipe1 = $scoreEquipe1;

        return $this;
    }

    public function getScoreEquipe2(): ?int
    {
        return $this->scoreEquipe2;
    }

    public function setScoreEquipe2(?int $scoreEquipe2): static
    {
        $this->scoreEquipe2 = $scoreEquipe2;

        return $this;
    }

    public function isTermine(): ?bool
    {
        return $this->termine;
    }

    public function setTermine(bool $termine): static
    {
        $this->termine = $termine;

        return $this;
    }
}
