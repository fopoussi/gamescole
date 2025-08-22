<?php

namespace App\Controller;

use App\Entity\Activity;
use App\Entity\Answer;
use App\Service\GamificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/activity')]
#[IsGranted('ROLE_USER')]
class ActivityController extends AbstractController
{
    #[Route('/{id}', name: 'app_activity_play', methods: ['GET'])]
    public function play(Activity $activity): Response
    {
        // For now, we just get the first question.
        // A real implementation would track user progress and find the next unanswered question.
        $question = $activity->getQuestions()->first();

        if (!$question) {
            // No questions in this activity, maybe show a result screen or redirect.
            return $this->redirectToRoute('app_activity_results', ['id' => $activity->getId()]);
        }

        return $this->render('activity/play_qcm.html.twig', [
            'activity' => $activity,
            'question' => $question,
        ]);
    }

    #[Route('/{id}/submit', name: 'app_activity_submit', methods: ['POST'])]
    public function submit(Activity $activity, Request $request, EntityManagerInterface $em, GamificationService $gamificationService): Response
    {
        $submittedToken = $request->request->get('token');
        if (!$this->isCsrfTokenValid('submit' . $activity->getId(), $submittedToken)) {
            // Invalid CSRF token
            return $this->redirectToRoute('app_activity_play', ['id' => $activity->getId()]);
        }

        $answerId = $request->request->get('answer');
        $answer = $em->getRepository(Answer::class)->find($answerId);

        if ($answer && $answer->isIsCorrect()) {
            /** @var \App\Entity\User $user */
            $user = $this->getUser();
            $gamificationService->addXp($user, 10); // Award 10 XP for a correct answer
            // $gamificationService->checkAndAwardBadgesAfterActivity($user, true); // TODO: Re-enable when badge logic is fixed
        }

        // In a real app, we would redirect to the next question.
        // For now, we redirect to a generic results page.
        return $this->redirectToRoute('app_activity_results', ['id' => $activity->getId()]);
    }

    #[Route('/{id}/results', name: 'app_activity_results', methods: ['GET'])]
    public function results(Activity $activity): Response
    {
        // This is a placeholder results page.
        return $this->render('activity/results.html.twig', [
            'activity' => $activity,
        ]);
    }
}
