<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity(fields: ['email'], message: 'Email déjà utilisé !')]
#[UniqueEntity(fields: ['telephone'], message: 'Téléphone déjà utilisé !')]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\Column(length: 50)]
    private ?string $prenom = null;

    #[ORM\Column(nullable: true)]
    private ?int $telephone = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $poste = null;

    #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: Checking::class)]
    private Collection $checkings;

    #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: DemandeAbsence::class)]
    private Collection $demandeAbsences;

    #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: Activite::class)]
    private Collection $activites;

    public function __construct()
    {
        $this->checkings = new ArrayCollection();
        $this->demandeAbsences = new ArrayCollection();
        $this->activites = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getTelephone(): ?int
    {
        return $this->telephone;
    }

    public function setTelephone(?int $telephone): self
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getPoste(): ?string
    {
        return $this->poste;
    }

    public function setPoste(?string $poste): self
    {
        $this->poste = $poste;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     *
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        // $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    /**
     * @return Collection<int, Checking>
     */
    public function getCheckings(): Collection
    {
        return $this->checkings;
    }

    public function addChecking(Checking $checking): self
    {
        if (!$this->checkings->contains($checking)) {
            $this->checkings->add($checking);
            $checking->setUtilisateur($this);
        }

        return $this;
    }

    public function removeChecking(Checking $checking): self
    {
        if ($this->checkings->removeElement($checking)) {
            // set the owning side to null (unless already changed)
            if ($checking->getUtilisateur() === $this) {
                $checking->setUtilisateur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, DemandeAbsence>
     */
    public function getDemandeAbsences(): Collection
    {
        return $this->demandeAbsences;
    }

    public function addDemandeAbsence(DemandeAbsence $demandeAbsence): self
    {
        if (!$this->demandeAbsences->contains($demandeAbsence)) {
            $this->demandeAbsences->add($demandeAbsence);
            $demandeAbsence->setUtilisateur($this);
        }

        return $this;
    }

    public function removeDmAbsence(DemandeAbsence $demandeAbsence): self
    {
        if ($this->demandeAbsences->removeElement($demandeAbsence)) {
            // set the owning side to null (unless already changed)
            if ($demandeAbsence->getUtilisateur() === $this) {
                $demandeAbsence->setUtilisateur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Activite>
     */
    public function getActivites(): Collection
    {
        return $this->activites;
    }

    public function addActivite(Activite $activite): self
    {
        if (!$this->activites->contains($activite)) {
            $this->activites->add($activite);
            $activite->setUtilisateur($this);
        }

        return $this;
    }

    public function removeActivite(Activite $activite): self
    {
        if ($this->activites->removeElement($activite)) {
            // set the owning side to null (unless already changed)
            if ($activite->getUtilisateur() === $this) {
                $activite->setUtilisateur(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->id;
    }
}
