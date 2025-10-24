<?php

namespace App\DataFixtures;

use App\Entity\Equipment;
use App\Entity\Place;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use App\DataFixtures\EquipmentFixtures;

class PlaceFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $projector = $this->getReference('Projecteur', Equipment::class);
        $microphone = $this->getReference('Microphone', Equipment::class);
        $wifi = $this->getReference('Wi-Fi', Equipment::class);

        $today = new \DateTimeImmutable();

        $iia = new Place();
        $iia->setName('Institut d\'Informatique Appliquée');
        $iia->setAddress('5 boulevard de l\'Industrie, 53940 Saint-Berthevin');
        $iia->setCapacity(150);
        $iia->setDescription('L\'Institut d\'Informatique Appliquée (IIA) est une école d\'ingénieurs spécialisée dans les technologies de l\'information et de la communication.');
        $iia->addEquipment($wifi);
        $iia->setCreatedAt($today->modify('-5 days'));
        $manager->persist($iia);

        $castle = new Place();
        $castle->setName('Château de Laval');
        $castle->setAddress('1 Rue du Château, 53000 Laval');
        $castle->setCapacity(300);
        $castle->setDescription('Le Château de Laval est un monument historique situé au cœur de la ville de Laval, offrant une vue imprenable sur la Mayenne.');
        $castle->setCreatedAt($today->modify('-3 days'));
        $manager->persist($castle);

        $stade = new Place();
        $stade->setName('Stade Francis Le Basser');
        $stade->setAddress('Avenue Robert Buron, 53000 Laval');
        $stade->setCapacity(10000);
        $stade->setDescription('Le Stade Francis Le Basser est le principal stade de football de Laval, accueillant les matchs du Stade Lavallois.');
        $stade->addEquipment($projector);
        $stade->addEquipment($microphone);
        $stade->setCreatedAt($today->modify('-25 days'));
        $manager->persist($stade);

        $espace_mayenne = new Place();
        $espace_mayenne->setName('Espace Mayenne');
        $espace_mayenne->setAddress('2 Rue Joséphine Baker, 53000 Laval');
        $espace_mayenne->setCapacity(1500);
        $espace_mayenne->setDescription('L\'Espace Mayenne est un centre culturel et de congrès situé à Laval, offrant des espaces pour des événements variés.');
        $espace_mayenne->addEquipment($projector);
        $espace_mayenne->addEquipment($wifi);
        $espace_mayenne->addEquipment($microphone);
        $manager->persist($espace_mayenne);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            EquipmentFixtures::class, // FQCN (Fully Qualified Class Name) /App/DataFixtures/EquipmentFixtures
        ];
    }
}
