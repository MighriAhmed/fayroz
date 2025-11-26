<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-users',
    description: 'Create default users for testing (Student, Technician, Admin, Manager)',
)]
class CreateUsersCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $users = [
            [
                'email' => 'student@univ.fr',
                'password' => 'student123',
                'firstName' => 'Jean',
                'lastName' => 'Dupont',
                'roles' => ['ROLE_STUDENT'],
            ],
            [
                'email' => 'technician@univ.fr',
                'password' => 'technician123',
                'firstName' => 'Marie',
                'lastName' => 'Martin',
                'roles' => ['ROLE_TECHNICIAN'],
            ],
            [
                'email' => 'admin@univ.fr',
                'password' => 'admin123',
                'firstName' => 'Pierre',
                'lastName' => 'Bernard',
                'roles' => ['ROLE_ADMIN'],
            ],
            [
                'email' => 'manager@univ.fr',
                'password' => 'manager123',
                'firstName' => 'Sophie',
                'lastName' => 'Lefebvre',
                'roles' => ['ROLE_MANAGER'],
            ],
        ];

        foreach ($users as $userData) {
            $existingUser = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $userData['email']]);
            
            if ($existingUser) {
                $io->warning(sprintf('User %s already exists. Skipping...', $userData['email']));
                continue;
            }

            $user = new User();
            $user->setEmail($userData['email']);
            $user->setFirstName($userData['firstName']);
            $user->setLastName($userData['lastName']);
            $user->setRoles($userData['roles']);
            
            $hashedPassword = $this->passwordHasher->hashPassword($user, $userData['password']);
            $user->setPassword($hashedPassword);

            $this->entityManager->persist($user);
            $io->success(sprintf('Created user: %s (%s)', $userData['email'], implode(', ', $userData['roles'])));
        }

        $this->entityManager->flush();

        $io->success('All users have been created successfully!');
        $io->note('Default passwords are: student123, technician123, admin123, manager123');

        return Command::SUCCESS;
    }
}

