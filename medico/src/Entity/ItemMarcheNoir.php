<?php

namespace App\Entity;

use App\Repository\ItemMarcheNoirRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ItemMarcheNoirRepository::class)]
class ItemMarcheNoir
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?float $prix = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    //Image stockée en dur pour le shop de "base"
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageName = null;

    //Image stockée en blob pour les items uploadés par les médecins
    #[ORM\Column(type: Types::BLOB, nullable: true)]
    private $imageBlob = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $imageMimeType = null;


    // Possibilité d'avoir null pour le vendeur (notamment pour les objets du shop de "base"
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?User $vendeur = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(float $prix): static
    {
        $this->prix = $prix;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getImageName(): ?string
    {
        return $this->imageName;
    }

    public function setImageName(?string $imageName): static
    {
        $this->imageName = $imageName;
        return $this;
    }

    public function getImageBlob()
    {
        return $this->imageBlob;
    }

    public function setImageBlob($imageBlob): static
    {
        $this->imageBlob = $imageBlob;
        return $this;
    }

    public function getImageMimeType(): ?string
    {
        return $this->imageMimeType;
    }

    public function setImageMimeType(?string $imageMimeType): static
    {
        $this->imageMimeType = $imageMimeType;
        return $this;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): static
    {
        $this->quantite = $quantite;
        return $this;
    }

    public function getVendeur(): ?User
    {
        return $this->vendeur;
    }

    public function setVendeur(?User $vendeur): static
    {
        $this->vendeur = $vendeur;
        return $this;
    }

    public function isStatique(): bool
    {
        return $this->vendeur === null;
    }


    public function __toString(): string
    {
        return $this->nom . ' (' . $this->quantite . ' en stock)';
    }

}
