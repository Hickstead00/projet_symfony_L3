<?php

namespace App\Repository;

use App\Entity\ItemMarcheNoir;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ItemMarcheNoirRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ItemMarcheNoir::class);
    }
    public function findAllVisibles(): array
    {
        return $this->createQueryBuilder('i')
            ->orderBy('i.vendeur', 'ASC')
            ->addOrderBy('i.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByVendeur(int $vendeurId): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.vendeur = :vendeur')
            ->setParameter('vendeur', $vendeurId)
            ->orderBy('i.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
