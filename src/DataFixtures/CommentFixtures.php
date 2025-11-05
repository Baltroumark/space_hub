<?php

namespace App\DataFixtures;

use App\Entity\Comment;
use App\Entity\Place;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class CommentFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Récupère tous les lieux déjà existants
        $places = $manager->getRepository(Place::class)->findAll();

        foreach ($places as $place) {
            // Génère entre 3 et 10 commentaires par lieu
            $nbComments = $faker->numberBetween(3, 10);

            for ($i = 0; $i < $nbComments; $i++) {
                $comment = new Comment();
                $comment->setUsername($faker->userName());
                $comment->setRating($faker->numberBetween(1, 5));
                $comment->setContent($faker->paragraph(3));
                $comment->setPlace($place);
                // on laisse Doctrine gérer createdAt via PrePersist
                $manager->persist($comment);
            }
        }

        $manager->flush();
    }
}
