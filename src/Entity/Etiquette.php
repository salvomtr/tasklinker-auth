<?php

namespace App\Entity;

use App\Repository\EtiquetteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EtiquetteRepository::class)]
class Etiquette
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'Le nom de l\'étiquette est obligatoire.')]
    #[Assert\Length(max: 50)]
    private ?string $nom = null;

    // Une étiquette appartient à un projet
    #[ORM\ManyToOne(inversedBy: 'etiquettes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Projet $projet = null;

    // Une étiquette peut être posée sur plusieurs tâches (côté inverse)
    #[ORM\ManyToMany(targetEntity: Tache::class, mappedBy: 'etiquettes')]
    private Collection $taches;

    public function __construct()
    {
        $this->taches = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getNom(): ?string { return $this->nom; }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getProjet(): ?Projet { return $this->projet; }

    public function setProjet(?Projet $projet): static
    {
        $this->projet = $projet;
        return $this;
    }

    /** @return Collection<int, Tache> */
    public function getTaches(): Collection { return $this->taches; }

    public function __toString(): string
    {
        return (string) $this->nom;
    }
}