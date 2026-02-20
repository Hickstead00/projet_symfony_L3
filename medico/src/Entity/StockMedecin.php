<?php

namespace App\Entity;

use App\Repository\StockMedecinRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StockMedecinRepository::class)]
#[ORM\UniqueConstraint(name: 'unique_medecin_item', columns: ['medecin_id', 'item_id'])]
class StockMedecin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $medecin = null;

    #[ORM\ManyToOne(targetEntity: ItemMarcheNoir::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?ItemMarcheNoir $item = null;

    #[ORM\Column]
    private int $quantite = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMedecin(): ?User
    {
        return $this->medecin;
    }

    public function setMedecin(User $medecin): static
    {
        $this->medecin = $medecin;
        return $this;
    }

    public function getItem(): ?ItemMarcheNoir
    {
        return $this->item;
    }

    public function setItem(ItemMarcheNoir $item): static
    {
        $this->item = $item;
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

    public function incrementerStock(int $nombre = 1): static
    {
        $this->quantite += $nombre;
        return $this;
    }

    public function decrementerStock(): bool
    {
        if ($this->quantite <= 0) {
            return false;
        }
        $this->quantite--;
        return true;
    }

    public function __toString(): string
    {
        return $this->item->getNom() . ' (' . $this->quantite . ' en stock)';
    }
}
