<?php

namespace App\Repository;

use App\Entity\Traitement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Traitement>
 */
class TraitementRepository extends ServiceEntityRepository
{
    const ITEMS_PER_PAGE = 10;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Traitement::class);
    }

    public function getTraitementPaginator(int $offset, array $criteria = []): Paginator
    {
        $qb = $this->createQueryBuilder('traitement')
            ->orderBy('traitement.id', 'DESC')
            ->SetMaxResults(self::ITEMS_PER_PAGE)
            ->setFirstResult($offset);

        foreach ($criteria as $field => $value) {
            $qb->andWhere("traitement.$field = :$field")
                ->setParameter($field, $value);
        }

        return new Paginator($qb->getQuery());
    }


    //    /**
    //     * @return Traitement[] Returns an array of Traitement objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('t.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Traitement
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
