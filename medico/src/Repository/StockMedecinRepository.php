<?php

namespace App\Repository;

use App\Entity\StockMedecin;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class StockMedecinRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StockMedecin::class);
    }

    public function findDisponiblesByMedecin(User $medecin): array
    {
        return $this->createQueryBuilder('s')
            ->join('s.item', 'i')
            ->where('s.medecin = :medecin')
            ->andWhere('s.quantite > 0')
            ->setParameter('medecin', $medecin)
            ->orderBy('i.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findOneByMedecinAndItem(User $medecin, int $itemId): ?StockMedecin
    {
        return $this->createQueryBuilder('s')
            ->where('s.medecin = :medecin')
            ->andWhere('s.item = :item')
            ->setParameter('medecin', $medecin)
            ->setParameter('item', $itemId)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
