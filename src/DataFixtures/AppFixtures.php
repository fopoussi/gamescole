<?php

namespace App\DataFixtures;

use App\Entity\Activity;
use App\Entity\Answer;
use App\Entity\Badge;
use App\Entity\LearningPath;
use App\Entity\Question;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // --- Create Badges ---
        $badge1 = new Badge();
        $badge1->setName('Détective Anti-Phishing');
        $badge1->setDescription('Décerné pour avoir identifié 5 tentatives de phishing.');
        $badge1->setIcon('/images/badges/phishing-detective.svg');
        $manager->persist($badge1);

        $badge2 = new Badge();
        $badge2->setName('Gardien des Mots de Passe');
        $badge2->setDescription('Décerné pour avoir choisi 5 mots de passe forts.');
        $badge2->setIcon('/images/badges/password-guardian.svg');
        $manager->persist($badge2);

        // --- Create Learning Path ---
        $cyberPath = new LearningPath();
        $cyberPath->setName('Cybersécurité pour Adolescents');
        $cyberPath->setDescription('Apprends les bases de la sécurité en ligne pour te protéger.');
        $manager->persist($cyberPath);

        // --- Create Activity ---
        $phishingActivity = new Activity();
        $phishingActivity->setTitle('Quiz Phishing');
        $phishingActivity->setType('QCM');
        $phishingActivity->setLearningPath($cyberPath);
        $manager->persist($phishingActivity);

        // --- Create Questions and Answers ---
        $q1 = new Question();
        $q1->setText('Vous recevez un email de "votre banque" vous demandant de cliquer sur un lien pour vérifier vos informations. Que faites-vous ?');
        $q1->setDifficulty(2);
        $q1->setActivity($phishingActivity);

        $a1_1 = new Answer(); $a1_1->setText('Je clique sur le lien, c\'est ma banque après tout.'); $a1_1->setIsCorrect(false); $q1->addAnswer($a1_1);
        $a1_2 = new Answer(); $a1_2->setText('Je supprime l\'email et je vais sur le site de ma banque via mon navigateur.'); $a1_2->setIsCorrect(true); $q1->addAnswer($a1_2);
        $a1_3 = new Answer(); $a1_3->setText('Je réponds à l\'email avec mon mot de passe.'); $a1_3->setIsCorrect(false); $q1->addAnswer($a1_3);
        $manager->persist($q1);

        $q2 = new Question();
        $q2->setText('Lequel de ces mots de passe est le plus sécurisé ?');
        $q2->setDifficulty(1);
        $q2->setActivity($phishingActivity); // Re-using activity for simplicity

        $a2_1 = new Answer(); $a2_1->setText('123456'); $a2_1->setIsCorrect(false); $q2->addAnswer($a2_1);
        $a2_2 = new Answer(); $a2_2->setText('motdepasse'); $a2_2->setIsCorrect(false); $q2->addAnswer($a2_2);
        $a2_3 = new Answer(); $a2_3->setText('Tr0ub@dour&3'); $a2_3->setIsCorrect(true); $q2->addAnswer($a2_3);
        $manager->persist($q2);

        // --- Create a User ---
        $user = new User();
        $user->setEmail('test.user@gamescole.com');
        $user->setRoles(['ROLE_USER']);
        $user->setPassword($this->passwordHasher->hashPassword(
            $user,
            'password'
        ));
        $user->setLearningPath($cyberPath);
        $user->addBadge($badge2); // Give one badge already
        $manager->persist($user);

        // --- Flush all objects to the DB ---
        $manager->flush();
    }
}
