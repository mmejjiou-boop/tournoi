<?php

namespace App\Repository;

use App\Entity\Matchs;
use App\Entity\Equipe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Matchs>
 */
class MatchsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Matchs::class);
    }

    public function findConflitsHoraire(Equipe $equipe1, Equipe $equipe2, \DateTimeInterface $dateHeure): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.dateHeure = :dateHeure')
            ->andWhere('m.equipe1 IN (:equipes) OR m.equipe2 IN (:equipes)')
            ->setParameter('dateHeure', $dateHeure)
            ->setParameter('equipes', [$equipe1, $equipe2])
            ->getQuery()
            ->getResult();
    }
}