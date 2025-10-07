<?php

namespace App\Entity;

use App\Repository\CheckingRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: CheckingRepository::class)]
class Checking
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'checkings')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\Column(nullable: true)]
    private ?int $heure_travail = null; // Stocké en secondes

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $heure_arrivee = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $heure_fin = null;

    // Enregistrement automatique de l'heure d'arrivée au moment du check-in
    #[ORM\PrePersist]
    public function setHeureArriveeValue(): void
    {
        $this->heure_arrivee = new \DateTime();
    }

    // Mise à jour automatique du temps travaillé lors d'un update (check-out)
    #[ORM\PreUpdate]
    public function updateHeureTravail(): void
    {
        if ($this->heure_fin !== null) {
            $this->heure_travail = $this->heure_fin->getTimestamp() - $this->heure_arrivee->getTimestamp();
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): self
    {
        $this->utilisateur = $utilisateur;

        return $this;
    }

    public function getHeureTravail(): ?int
    {
        return $this->heure_travail;
    }

    public function setHeureTravail(?int $heure_travail): self
    {
        $this->heure_travail = $heure_travail;

        return $this;
    }

    public function getHeureArrivee(): ?\DateTimeInterface
    {
        return $this->heure_arrivee;
    }

    public function setHeureArrivee(\DateTimeInterface $heure_arrivee): self
    {
        $this->heure_arrivee = $heure_arrivee;

        return $this;
    }

    public function getHeureFin(): ?\DateTimeInterface
    {
        return $this->heure_fin;
    }

    public function setHeureFin(\DateTimeInterface $heure_fin): self
    {
        $this->heure_fin = $heure_fin;

        // Mise à jour immédiate du temps travaillé
        if ($this->heure_arrivee !== null) {
            $this->heure_travail = $this->heure_fin->getTimestamp() - $this->heure_arrivee->getTimestamp();
        }

        return $this;
    }

    public function getHeureTravailFormatted(): string
    {
        if ($this->heure_travail === null || $this->heure_travail <= 0) {
            return "—";
        }

        $heures = floor($this->heure_travail / 3600);  
        $minutes = floor(($this->heure_travail % 3600) / 60); 

        return sprintf('%dh%02dmin', $heures, $minutes);
    }

}
