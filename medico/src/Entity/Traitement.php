<?php

namespace App\Entity;

use App\Repository\TraitementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TraitementRepository::class)]
class Traitement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $medicament = null;

    #[ORM\Column]
    private ?int $quantite = null;

    public const CHOIX_CONTENANT = ['Boîte', 'Bouteille', 'Falcon', 'Tube'];
    #[Assert\Choice(choices: self::CHOIX_CONTENANT)]
    #[ORM\Column(length: 255)]
    private ?string $contenant = null;

    #[ORM\Column]
    private ?int $duree = null;

    #[ORM\Column]
    private ?int $dosage = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $instructions_posologie = null;

    #[ORM\ManyToOne(inversedBy: 'traitement')]
    #[ORM\JoinColumn(nullable:false,onDelete:'CASCADE')]
    private ?Consultation $consultation = null;

    #[ORM\ManyToOne(targetEntity: StockMedecin::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?StockMedecin $medocDispo = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMedicament(): ?string
    {
        return $this->medicament;
    }

    public function setMedicament(string $medicament): static
    {
        $this->medicament = $medicament;

        return $this;
    }

    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }

    public function getContenant(): ?string
    {
        return $this->contenant;
    }

    public function setContenant(string $contenant): static
    {
        $this->contenant = $contenant;

        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(int $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getDosage(): ?int
    {
        return $this->dosage;
    }

    public function setDosage(int $dosage): static
    {
        $this->dosage = $dosage;

        return $this;
    }

    public function getInstructionsPosologie(): ?string
    {
        return $this->instructions_posologie;
    }

    public function setInstructionsPosologie(string $instructions_posologie): static
    {
        $this->instructions_posologie = $instructions_posologie;

        return $this;
    }

    public function getConsultation(): ?Consultation
    {
        return $this->consultation;
    }

    public function setConsultation(?Consultation $consultation): static
    {
        $this->consultation = $consultation;

        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        if (!$this->consultation || !$this->consultation->getDate()){
            return null;
        }

        $dateFin = clone $this->consultation->getDate();
        $dateFin->modify('+' . $this->duree . ' months');
        return $dateFin;
    }

    public function isTermine(): bool
    {
        $dateFin = $this->getDateFin();

        if (!$dateFin){
            return false;
        }

        return $dateFin < new \DateTime('today');
    }

    public function isEnCours(): bool
    {
        return !$this->isTermine();
    }

    public function getMedocDispo(): ?StockMedecin
    {
        return $this->medocDispo;
    }

    public function setMedocDispo(?StockMedecin $medocDispo): static
    {
        $this->medocDispo = $medocDispo;

        return $this;
    }
}
