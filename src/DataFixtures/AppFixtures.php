<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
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