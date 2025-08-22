<?php

namespace App\Service;

use App\Entity\User;
use App\Entity\Badge;
use Doctrine\ORM\EntityManagerInterface;

class GamificationService
{
    // Points nécessaires pour chaque niveau
    private const LEVEL_THRESHOLDS = [
        2 => 100,   // Niveau 2 à 100 XP
        3 => 250,   // Niveau 3 à 250 XP
        4 => 500,
        5 => 1000,
        // etc.
    ];

    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * Ajoute des points d'expérience à un utilisateur et vérifie s'il monte de niveau.
     */
    public function addXp(User $user, int $points): void
    {
        $user->setXp($user->getXp() + $points);

        $currentLevel = $user->getLevel();
        $nextLevel = $currentLevel + 1;

        // Vérifie si l'utilisateur peut monter de niveau (potentiellement plusieurs fois)
        while (isset(self::LEVEL_THRESHOLDS[$nextLevel]) && $user->getXp() >= self::LEVEL_THRESHOLDS[$nextLevel]) {
            $user->setLevel($nextLevel);
            // Ici, vous pourriez déclencher un événement pour une notification "Niveau supérieur !"
            $nextLevel++;
        }

        $this->entityManager->flush();
    }

    /**
     * Attribue un badge à un utilisateur s'il ne l'a pas déjà.
     */
    public function awardBadge(User $user, string $badgeName): void
    {
        $badge = $this->entityManager->getRepository(Badge::class)->findOneBy(['name' => $badgeName]);

        if ($badge && !$user->getBadges()->contains($badge)) {
            $user->addBadge($badge);
            $this->entityManager->flush();
            // Ici, déclencher un événement pour une notification "Nouveau badge débloqué !"
        }
    }

    /**
     * Logique pour vérifier si des badges doivent être attribués après une action.
     * TODO: This logic is commented out as it requires a UserActivityLog entity to track progress.
     * This would require a new migration, which is currently not possible in the environment.
     * To be implemented in a future iteration.
     */
    // public function checkAndAwardBadgesAfterActivity(User $user, bool $isCorrect): void
    // {
    //     // Exemple simple : Badge "Première bonne réponse"
    //     if ($isCorrect) {
    //         $userActivityLogs = $user->getActivityLogs(); // Suppose une relation pour suivre les activités
    //         $correctAnswersCount = 0;
    //         foreach($userActivityLogs as $log) {
    //             if ($log->getScore() > 0) { // Supposons que score > 0 = bonne réponse
    //                 $correctAnswersCount++;
    //             }
    //         }

    //         if ($correctAnswersCount === 1) {
    //             $this->awardBadge($user, 'Premiers Pas');
    //         }
    //         if ($correctAnswersCount === 10) {
    //             $this->awardBadge($user, 'Apprenti Sage');
    //         }
    //     }
    // }
}
