<?php

namespace App\DataFixtures;

use App\Entity\Creneau;
use App\Entity\Employe;
use App\Entity\Etiquette;
use App\Entity\Projet;
use App\Entity\Statut;
use App\Entity\Tache;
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
        // Créer des employés
        $employes = [];
        for ($i = 1; $i <= 5; $i++) {
            $employe = new Employe();
            $employe->setPrenom("Prenom$i");
            $employe->setNom("Nom$i");
            $employe->setEmail("user$i@example.com");
            $employe->setContrat("CDI");
            $employe->setDateEntree(new \DateTime('-'.mt_rand(1, 5).' years'));
            $employe->setPassword($this->hasher->hashPassword($employe, 'password'));
            $employe->setRoles($i === 1 ? ['ROLE_ADMIN'] : []);
            $manager->persist($employe);
            $employes[] = $employe;
        }

        // Créer un projet
        $projet = new Projet();
        $projet->setNom('Projet Alpha');
        $projet->setArchive(false);
        $projet->setDateDebut(new \DateTime('-1 month'));
        $projet->setDeadline(new \DateTime('+2 months'));
        foreach ($employes as $employe) {
            $projet->addEmploye($employe);
        }
        $manager->persist($projet);

        // Créer des statuts
        $statuts = [];
        foreach (['To Do', 'Doing', 'Done'] as $nomStatut) {
            $statut = new Statut();
            $statut->setNom($nomStatut);
            $statut->setProjet($projet);
            $manager->persist($statut);
            $statuts[] = $statut;
        }

        // Créer des étiquettes
        $etiquettes = [];
        foreach (['Urgent', 'Bug', 'Amélioration'] as $nomEtiquette) {
            $etiquette = new Etiquette();
            $etiquette->setNom($nomEtiquette);
            $projet->addEtiquette($etiquette);
            $manager->persist($etiquette);
            $etiquettes[] = $etiquette;
        }

        // Créer des tâches
        for ($j = 1; $j <= 10; $j++) {
            $tache = new Tache();
            $tache->setTitre("Tâche $j");
            $tache->setDescription("Description de la tâche $j");
            $tache->setDeadline(new \DateTime("+$j days"));
            $tache->setProjet($projet);
            $tache->setStatut($statuts[array_rand($statuts)]);
            $tache->setEmploye($employes[array_rand($employes)]);
            $manager->persist($tache);

            // Une étiquette au hasard sur chaque tâche
            $tache->addEtiquette($etiquettes[array_rand($etiquettes)]);

            // Un créneau de 2 heures renseigné par l'employé assigné
            $creneau = new Creneau();
            $creneau->setDebut(new \DateTime("+$j days 09:00"));
            $creneau->setFin(new \DateTime("+$j days 11:00"));
            $creneau->setEmploye($tache->getEmploye());
            $creneau->setTache($tache);
            $manager->persist($creneau);
        }

        // Un deuxième projet, sans user2, pour tester les droits d'accès
        $projetBeta = new Projet();
        $projetBeta->setNom('Projet Beta');
        $projetBeta->setDateDebut(new \DateTime());
        $projetBeta->addEmploye($employes[0]); // user1 (chef de projet)
        $projetBeta->addEmploye($employes[2]); // user3
        $manager->persist($projetBeta);

        foreach (['To Do', 'Doing', 'Done'] as $nomStatut) {
            $statut = new Statut();
            $statut->setNom($nomStatut);
            $statut->setProjet($projetBeta);
            $manager->persist($statut);
        }

        $manager->flush();
    }
}