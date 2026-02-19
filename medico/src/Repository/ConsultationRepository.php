<?php

namespace App\Repository;

use App\Entity\Consultation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Tools\Pagination\Paginator;

/**
 * @extends ServiceEntityRepository<Consultation>
 */
class ConsultationRepository extends ServiceEntityRepository
{
    const ITEMS_PER_PAGE = 10;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Consultation::class);
    }

    public function getConsultationPaginator(int $offset, array $criteria = [], string $sortBy = 'date', string $sortOrder = 'DESC'): Paginator
    {
        $qb = $this->createQueryBuilder('consultation')
            ->leftJoin('consultation.medecin', 'medecin')
            ->SetMaxResults(self::ITEMS_PER_PAGE)
            ->setFirstResult($offset);

        foreach ($criteria as $field => $value) {
            $qb->andWhere("consultation.$field = :$field")
                ->setParameter($field, $value);
        }

        if ($sortBy == 'medecin') {
            $qb->orderBy('medecin.nom', $sortOrder);
        } else {
            $qb->orderBy('consultation.date', $sortOrder);
        }

        return new Paginator($qb->getQuery());
    }

    public function searchByMedecin($medecin, ?string $texte = null, ?string $date = null)
       {
        $qb = $this->createQueryBuilder('c')
            ->leftJoin('c.patient', 'p')
            ->where('c.medecin = :medecin')
            ->setParameter('medecin', $medecin)
            ->orderBy('c.date', 'DESC');

            if ($texte) {
                $qb->andWhere('p.nom LIKE :val OR p.prenom LIKE :val OR p.ssn LIKE :val')
                ->setParameter('val', '%' . $texte . '%');
            }
            if ($date) {

                $qb->andWhere('c.date LIKE :dateVal')
                ->setParameter('dateVal', $date . '%');
            }
            return $qb->getQuery()->getResult();
        }


    //    /**
    //     * @return Consultation[] Returns an array of Consultation objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Consultation
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
