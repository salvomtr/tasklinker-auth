<?php

namespace App\Entity;

use App\Repository\CreneauRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CreneauRepository::class)]
class Creneau
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotNull]
    private ?\DateTimeInterface $debut = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotNull]
    #[Assert\GreaterThan(propertyPath: 'debut', message: 'La fin doit être après le début.')]
    private ?\DateTimeInterface $fin = null;

    // Un créneau est renseigné par un employé
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Employe $employe = null;

    // Un créneau concerne une tâche
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Tache $tache = null;

    public function getId(): ?int { return $this->id; }

    public function getDebut(): ?\DateTimeInterface { return $this->debut; }

    public function setDebut(?\DateTimeInterface $debut): static
    {
        $this->debut = $debut;
        return $this;
    }

    public function getFin(): ?\DateTimeInterface { return $this->fin; }

    public function setFin(?\DateTimeInterface $fin): static
    {
        $this->fin = $fin;
        return $this;
    }

    public function getEmploye(): ?Employe { return $this->employe; }

    public function setEmploye(?Employe $employe): static
    {
        $this->employe = $employe;
        return $this;
    }

    public function getTache(): ?Tache { return $this->tache; }

    public function setTache(?Tache $tache): static
    {
        $this->tache = $tache;
        return $this;
    }
}
