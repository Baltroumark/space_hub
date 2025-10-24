<?php

namespace App\DataFixtures;

use App\Entity\Equipment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EquipmentFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $equipment_names = [
            'Projecteur',
            'Microphone',
            'Haut-parleur',
            'Tableau blanc',
            'Ordinateur portable',
            'Caméra',
            'Écran de projection',
            'Système de sonorisation',
            'Wi-Fi'
        ];

        $equipment_emojis = [
            '📽️',
            '🎤',
            '🔊',
            '🧑‍🏫',
            '💻',
            '📷',
            '🖥️',
            '🔈',
            '📶'
        ];

        foreach ($equipment_names as $index => $name) {
            $equipment = new Equipment();
            $equipment->setName($name);
            $equipment->setIcon($equipment_emojis[$index]);
            $manager->persist($equipment);
            $this->addReference($name, $equipment);
        }

        $manager->flush();
    }
}
