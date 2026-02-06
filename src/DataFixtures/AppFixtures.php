<?php

namespace App\DataFixtures;

use App\Entity\Prestation;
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
        // ==============================
        // Utilisateurs
        // ==============================
        for ($i = 1; $i <= 5; $i++) {
            $user = new User();
            $user->setEmail("user$i@test.com");
            $user->setFirstName("Prénom$i");
            $user->setLastName("Nom$i");
            $user->setRegisteredAt(
                new \DateTimeImmutable("-$i days")
            );
            $user->setRoles(['ROLE_USER']);

            $hashedPassword = $this->passwordHasher->hashPassword(
                $user,
                'password'
            );
            $user->setPassword($hashedPassword);

            $manager->persist($user);
        }

        // ==============================
        // Prestations
        // ==============================
        for ($i = 1; $i <= 10; $i++) {
            $prestation = new Prestation();
            $prestation->setName("Prestation $i");
            $prestation->setExcerpt("Extrait de la prestation $i");
            $prestation->setDescription("Description complète de la prestation $i");
            $prestation->setPrice(mt_rand(50, 300));
            $prestation->setPhone('0601020304');
            $prestation->setCreatedAt(
                new \DateTimeImmutable("-$i days")
            );

            $manager->persist($prestation);
        }

        $manager->flush();
    }
}