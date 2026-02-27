<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Example user
        $user = new User();
        $user->setUsername('john'); // set your username
        $user->setRoles(['ROLE_USER']); // set roles

        // Hash password
        $hashedPassword = $this->passwordHasher->hashPassword($user, 'password123');
        $user->setPassword($hashedPassword);

        $manager->persist($user);

        // Example admin
        $admin = new User();
        $admin->setUsername('admin');
        $admin->setRoles(['ROLE_ADMIN']);

        $hashedPasswordAdmin = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hashedPasswordAdmin);

        $manager->persist($admin);

        $manager->flush();

        echo "Fixtures loaded successfully ✅\n";
    }
}