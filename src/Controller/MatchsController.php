<?php

namespace App\Controller;

use App\Entity\Matchs;
use App\Exception\BusinessException;
use App\Repository\EquipeRepository;
use App\Repository\MatchsRepository;
use App\Repository\TournoiRepository;
use App\Service\MatchsManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/match')]
class MatchWebController extends AbstractController
{
    #[Route('', name: 'app_match_web_index', methods: ['GET'])]
    public function index(MatchsRepository $repository): Response
    {
        return $this->render('match/index.html.twig', [
            'matchs' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_match_web_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        MatchsManager $manager,
        TournoiRepository $tournoiRepository,
        EquipeRepository $equipeRepository,
    ): Response {
        $erreur = null;

        if ($request->isMethod('POST')) {
            $tournoi = $tournoiRepository->find($request->request->get('tournoi'));
            $equipe1 = $equipeRepository->find($request->request->get('equipe1'));
            $equipe2 = $equipeRepository->find($request->request->get('equipe2'));
            $dateHeure = $request->request->get('dateHeure');

            if (!$tournoi || !$equipe1 || !$equipe2 || !$dateHeure) {
                $erreur = 'Tous les champs sont obligatoires.';
            } else {
                try {
                    $manager->creerMatch($tournoi, $equipe1, $equipe2, new \DateTime($dateHeure));
                    return $this->redirectToRoute('app_match_web_index');
                } catch (BusinessException $e) {
                    $erreur = $e->getMessage();
                }
            }
        }

        return $this->render('match/new.html.twig', [
            'tournois' => $tournoiRepository->findAll(),
            'equipes' => $equipeRepository->findAll(),
            'erreur' => $erreur,
        ]);
    }

    #[Route('/{id}/resultat', name: 'app_match_web_resultat', methods: ['GET', 'POST'])]
    public function resultat(?Matchs $match, Request $request, MatchsManager $manager): Response
    {
        if (!$match) {
            throw $this->createNotFoundException('Match introuvable.');
        }

        $erreur = null;

        if ($request->isMethod('POST')) {
            $score1 = $request->request->get('scoreEquipe1');
            $score2 = $request->request->get('scoreEquipe2');

            if ($score1 === null || $score1 === '' || $score2 === null || $score2 === '') {
                $erreur = 'Les deux scores sont obligatoires.';
            } else {
                try {
                    $manager->enregistrerResultat($match, (int) $score1, (int) $score2);
                    return $this->redirectToRoute('app_match_web_index');
                } catch (BusinessException $e) {
                    $erreur = $e->getMessage();
                }
            }
        }

        return $this->render('match/resultat.html.twig', [
            'match' => $match,
            'erreur' => $erreur,
        ]);
    }
}