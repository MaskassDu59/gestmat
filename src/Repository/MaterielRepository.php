<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Materiel>
 */
class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    public function findAvecCategorie(?string $q = null): array
    {
        $qb = $this->createQueryBuilder('m')
            ->addSelect('c')
            ->innerJoin('m.categorie', 'c')
            ->orderBy('m.nom', 'ASC');

        if ($q !== null && $q !== '') {
            $qb->andWhere('m.nom LIKE :q')
            ->setParameter('q', '%' . addcslashes($q, '%_\\') . '%');
        }

        return $qb->getQuery()->getResult();
    }

//    public function findOneBySomeField($value): ?Materiel
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
