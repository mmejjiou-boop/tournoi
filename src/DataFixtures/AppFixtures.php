<?php

namespace App\DataFixtures;

use App\Entity\Equipe;
use App\Entity\Matchs;
use App\Entity\Tournoi;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setEmail('admin@tournoi.fr');
        $admin->setName('Admin');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $orga = new User();
        $orga->setEmail('orga@tournoi.fr');
        $orga->setName('Organisateur');
        $orga->setRoles(['ROLE_ORGANISATEUR']);
        $orga->setPassword($this->hasher->hashPassword($orga, 'orga123'));
        $manager->persist($orga);

        $donneesEquipes = [
            ['Les Aigles', 'Paris', 'Senior'],
            ['Les Lions', 'Lyon', 'Senior'],
            ['Les Tigres', 'Marseille', 'Senior'],
            ['Les Panthères', 'Bordeaux', 'Junior'],
            ['Les Loups', 'Lille', 'Junior'],
            ['Les Faucons', 'Nantes', 'Senior'],
            ['Les Ours', 'Strasbourg', 'Junior'],
            ['Les Requins', 'Nice', 'Senior'],
            ['Les Renards', 'Toulouse', 'Junior'],
            ['Les Dragons', 'Rennes', 'Senior'],
        ];

        $equipes = [];
        foreach ($donneesEquipes as $d) {
            $equipe = new Equipe();
            $equipe->setNom($d[0]);
            $equipe->setVille($d[1]);
            $equipe->setCategorie($d[2]);
            $equipe->setDateInscription(new \DateTime());
            $manager->persist($equipe);
            $equipes[] = $equipe;
        }

        $donneesTournois = [
            ['Coupe de Printemps', 'Paris', '2025-04-01', '2025-04-15'],
            ['Challenge d\'Été', 'Lyon', '2025-07-01', '2025-07-20'],
            ['Trophée d\'Automne', 'Marseille', '2025-10-01', '2025-10-18'],
        ];

        $tournois = [];
        foreach ($donneesTournois as $d) {
            $tournoi = new Tournoi();
            $tournoi->setNom($d[0]);
            $tournoi->setLieu($d[1]);
            $tournoi->setDateDebut(new \DateTime($d[2]));
            $tournoi->setDateFin(new \DateTime($d[3]));
            $manager->persist($tournoi);
            $tournois[] = $tournoi;
        }

        $donneesMatchs = [
            [0, 0, 1, '2025-04-02 10:00', true, 3, 1],
            [0, 2, 3, '2025-04-02 14:00', true, 2, 2],
            [0, 4, 5, '2025-04-03 10:00', true, 0, 1],
            [1, 6, 7, '2025-07-02 10:00', true, 4, 2],
            [1, 8, 9, '2025-07-02 14:00', true, 1, 3],
            [1, 0, 2, '2025-07-03 10:00', true, 2, 0],
            [1, 1, 3, '2025-07-10 10:00', false, null, null],
            [1, 4, 6, '2025-07-10 14:00', false, null, null],
            [2, 5, 7, '2025-10-02 10:00', false, null, null],
            [2, 8, 0, '2025-10-02 14:00', false, null, null],
            [2, 9, 1, '2025-10-03 10:00', false, null, null],
            [2, 2, 4, '2025-10-03 14:00', false, null, null],
        ];

        foreach ($donneesMatchs as $d) {
            $match = new Matchs();
            $match->setTournoi($tournois[$d[0]]);
            $match->setEquipe1($equipes[$d[1]]);
            $match->setEquipe2($equipes[$d[2]]);
            $match->setDateHeure(new \DateTime($d[3]));
            $match->setTermine($d[4]);
            $match->setScoreEquipe1($d[5]);
            $match->setScoreEquipe2($d[6]);
            $manager->persist($match);
        }

        $manager->flush();
    }
}