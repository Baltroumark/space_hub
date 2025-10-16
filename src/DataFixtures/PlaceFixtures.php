<?php

namespace App\DataFixtures;

use App\Entity\Places;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PlaceFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $iia = new Places();
        $iia->setName('Institut d\'Informatique Appliquée');
        $iia->setAddress('5 boulevard de l\'Industrie, 53940 Saint-Berthevin');
        $iia->setCapacity(100);
        $iia->setDescription('C\'est là où je travaille');
        $iia->setImage('iia.jpg');
        $iia->setPrice(150);
        $manager->persist($iia);

        $castle = new Places();
        $castle->setName('Chateau de Laval');
        $castle->setAddress('Avenue Robert Buron');
        $castle->setCapacity(10000);
        $castle->setDescription('Un beau château historique');
        $castle->setImage('chateau-laval.jpg');
        $castle->setPrice(5000);
        $manager->persist($castle);

        $espaceMayenne = new Places();
        $espaceMayenne->setName('Espace Mayenne');
        $espaceMayenne->setAddress('2 Rue Joséphine Baker, 53000 Laval');
        $espaceMayenne->setCapacity(4500);
        $espaceMayenne->setDescription('Grande salle de spectacles');
        $espaceMayenne->setImage('espace-mayenne.jpg');
        $espaceMayenne->setPrice(3000);
        $manager->persist($espaceMayenne);

        $manager->flush();
    }
}
