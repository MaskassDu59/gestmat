<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Materiel;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $comptes = [
            ['admin@gestmat.fr',   ['ROLE_ADMIN']],
            ['gestion@gestmat.fr', ['ROLE_GESTIONNAIRE']],
            ['eleve@gestmat.fr',   []],
            ['eleve2@gestmat.fr',  []],
        ];

        foreach ($comptes as [$email, $roles]) {
            $user = new User();
            $user->setEmail($email);
            $user->setRoles($roles);
            $user->setPassword($this->hasher->hashPassword($user, 'motdepasse'));
            $manager->persist($user);
        }

        // 4 catégories
        $categories = [];
        foreach (['Informatique', 'Audiovisuel', 'Sport', 'Laboratoire'] as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
            $categories[] = $categorie;
        }

        // 12 matériels : nom, description (ou null), date d'achat (ou null)
        $materiels = [
            ['Ordinateur portable', 'PC portable 15 pouces', '2023-09-01'],
            ['Souris sans fil', null, null],
            ['Vidéoprojecteur', 'Full HD, HDMI', '2022-03-15'],
            ['Caméra', null, '2024-01-10'],
            ['Micro cravate', null, null],
            ['Ballon de basket', null, null],
            ['Raquette de badminton', 'Lot de 2 raquettes', '2023-05-20'],
            ['Chronomètre', null, '2021-11-02'],
            ['Microscope', 'Grossissement x400', '2020-09-30'],
            ['Balance de précision', null, null],
            ['Tablette', 'Tablette 10 pouces', '2024-06-05'],
            ['Enceinte Bluetooth', null, '2023-12-12'],
        ];

        foreach ($materiels as $i => [$nom, $description, $dateAchat]) {
            $materiel = new Materiel();
            $materiel->setNom($nom);
            $materiel->setReference(sprintf('MAT-%04d', $i + 1));
            $materiel->setDescription($description);
            $materiel->setDateAchat($dateAchat ? new \DateTimeImmutable($dateAchat) : null);
            // Répartition en rotation : toutes les catégories sont utilisées
            $materiel->setCategorie($categories[$i % count($categories)]);
            $manager->persist($materiel);
        }

        $manager->flush();
    }
}
