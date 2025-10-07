<?php

namespace App\Entity;

use App\Repository\PrestationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrestationRepository::class)]
class Prestation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom_client = null;

    #[ORM\Column(length: 50)]
    private ?string $prenom_client = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $email_client = null;

    #[ORM\Column]
    private ?int $telephone_client = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $date_prestation = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $cout_prestation = null;

    #[ORM\ManyToOne(inversedBy: 'prestations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?StatutLivraison $livraison = null;

    #[ORM\ManyToOne(inversedBy: 'prestations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypePrestation $type = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomClt(): ?string
    {
        return $this->nom_client;
    }

    public function setNomClt(string $nom_clt): self
    {
        $this->nom_client = $nom_clt;

        return $this;
    }

    public function getPrenomClt(): ?string
    {
        return $this->prenom_client;
    }

    public function setPrenomClt(string $prenom): self
    {
        $this->prenom_client = $prenom;

        return $this;
    }

    public function getEmailClt(): ?string
    {
        return $this->email_client;
    }

    public function setEmailClt(?string $email): self
    {
        $this->email_client = $email;

        return $this;
    }

    public function getTelelephoneClt(): ?int
    {
        return $this->telephone_client;
    }

    public function setTelephoneClt(int $tel): self
    {
        $this->telephone_client = $tel;

        return $this;
    }

    public function getDatePrestation(): ?\DateTimeInterface
    {
        return $this->date_prestation;
    }

    public function setDatePrestation(\DateTimeInterface $date_prestation): self
    {
        $this->date_prestation = $date_prestation;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getCoutPrestation(): ?int
    {
        return $this->cout_prestation;
    }

    public function setCoutPrestation(int $cout_prestation): self
    {
        $this->cout_prestation = $cout_prestation;

        return $this;
    }

    public function getLivraison(): ?StatutLivraison
    {
        return $this->livraison;
    }

    public function setLivraison(?StatutLivraison $livraison): self
    {
        $this->livraison = $livraison;

        return $this;
    }

    public function getType(): ?TypePrestation
    {
        return $this->type;
    }

    public function setType(?TypePrestation $type): self
    {
        $this->type = $type;

        return $this;
    }
}
