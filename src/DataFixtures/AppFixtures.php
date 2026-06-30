<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Etat;
use App\Entity\Responsable;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setEmail('admin@site.local');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $employe1 = new User();
        $employe1->setEmail('employe1@site.local');
        $employe1->setRoles(['ROLE_USER']);
        $employe1->setPassword($this->passwordHasher->hashPassword($employe1, 'employe123'));
        $manager->persist($employe1);

        $employe2 = new User();
        $employe2->setEmail('employe2@site.local');
        $employe2->setRoles(['ROLE_USER']);
        $employe2->setPassword($this->passwordHasher->hashPassword($employe2, 'employe123'));
        $manager->persist($employe2);

        $listeCategories = [
            'Incident',
            'Panne',
            'Évolution',
            'Anomalie',
            'Information',
        ];

        foreach ($listeCategories as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
        }

        $listeEtats = [
            'Nouveau',
            'Ouvert',
            'Résolu',
            'Fermé',
        ];

        foreach ($listeEtats as $nom) {
            $etat = new Etat();
            $etat->setNom($nom);
            $manager->persist($etat);
        }

        $listeResponsables = [
            'Jean Dupont',
            'Marie Martin',
            'Paul Bernard',
        ];

        foreach ($listeResponsables as $nom) {
            $responsable = new Responsable();
            $responsable->setNom($nom);
            $manager->persist($responsable);
        }

        $manager->flush();
    }
}
