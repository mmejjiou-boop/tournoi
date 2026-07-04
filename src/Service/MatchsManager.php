<?php

namespace App\Service;

use App\Entity\Equipe;
use App\Entity\Matchs;
use App\Entity\Tournoi;
use App\Exception\BusinessException;
use App\Repository\MatchsRepository;
use Doctrine\ORM\EntityManagerInterface;

class MatchsManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private MatchsRepository $matchsRepository,
    ) {
    }

    public function creerMatch(
        Tournoi $tournoi,
        Equipe $equipe1,
        Equipe $equipe2,
        \DateTime $dateHeure,
    ): Matchs {
        if ($equipe1->getId() === $equipe2->getId()) {
            throw new BusinessException('Une équipe ne peut pas jouer contre elle-même.');
        }

        $conflits = $this->matchsRepository->findConflitsHoraire($equipe1, $equipe2, $dateHeure);
        if (count($conflits) > 0) {
            throw new BusinessException('Une des deux équipes a déjà un match programmé à cette date et heure.');
        }

        $match = new Matchs();
        $match->setTournoi($tournoi);
        $match->setEquipe1($equipe1);
        $match->setEquipe2($equipe2);
        $match->setDateHeure($dateHeure);
        $match->setTermine(false);

        $this->em->persist($match);
        $this->em->flush();

        return $match;
    }

    public function enregistrerResultat(Matchs $match, int $scoreEquipe1, int $scoreEquipe2): Matchs
    {
        if ($match->isTermine()) {
            throw new BusinessException('Le résultat de ce match a déjà été enregistré.');
        }

        $match->setScoreEquipe1($scoreEquipe1);
        $match->setScoreEquipe2($scoreEquipe2);
        $match->setTermine(true);

        $this->em->flush();

        return $match;
    }
}