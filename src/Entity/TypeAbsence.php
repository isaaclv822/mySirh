<?php

namespace App\Entity;

use App\Repository\TypeAbsenceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeAbsenceRepository::class)]
class TypeAbsence
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $libelle = null;

    #[ORM\OneToMany(mappedBy: 'type', targetEntity: DemandeAbsence::class)]
    private Collection $dmAbsences;

    public function __construct()
    {
        $this->dmAbsences = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): self
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * @return Collection<int, DmAbsence>
     */
    public function getDmAbsences(): Collection
    {
        return $this->dmAbsences;
    }

    public function addDmAbsence(DemandeAbsence $dmAbsence): self
    {
        if (!$this->dmAbsences->contains($dmAbsence)) {
            $this->dmAbsences->add($dmAbsence);
            $dmAbsence->setType($this);
        }

        return $this;
    }

    public function removeDmAbsence(DemandeAbsence $dmAbsence): self
    {
        if ($this->dmAbsences->removeElement($dmAbsence)) {
            // set the owning side to null (unless already changed)
            if ($dmAbsence->getType() === $this) {
                $dmAbsence->setType(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->libelle;
    }
}
