<?php

namespace App\Command;

use App\Entity\Activity;
use App\Entity\Answer;
use App\Entity\Question;
use App\Service\AIQuestionGeneratorService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:generate-questions',
    description: 'Generates questions for an activity using an AI service.',
)]
class GenerateQuestionsCommand extends Command
{
    private AIQuestionGeneratorService $aiGenerator;
    private EntityManagerInterface $entityManager;

    public function __construct(AIQuestionGeneratorService $aiGenerator, EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->aiGenerator = $aiGenerator;
        $this->entityManager = $entityManager;
    }

    protected function configure(): void
    {
        $this
            ->addArgument('activity_id', InputArgument::REQUIRED, 'The ID of the activity')
            ->addArgument('count', InputArgument::OPTIONAL, 'Number of questions to generate', 1);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $activityId = $input->getArgument('activity_id');
        $count = (int) $input->getArgument('count');

        $activity = $this->entityManager->getRepository(Activity::class)->find($activityId);

        if (!$activity) {
            $io->error(sprintf('Activity with ID "%s" not found.', $activityId));
            return Command::FAILURE;
        }

        $io->info(sprintf('Generating %d questions for activity: %s', $count, $activity->getTitle()));

        $topic = $activity->getTitle(); // Use activity title as topic for simplicity
        $generatedCount = 0;

        for ($i = 0; $i < $count; $i++) {
            $data = $this->aiGenerator->generateQcmQuestion($topic, 3); // Using a medium difficulty

            if ($data) {
                $question = new Question();
                $question->setText($data['question']);
                $question->setDifficulty(3);
                $question->setActivity($activity);

                foreach ($data['answers'] as $index => $answerText) {
                    $answer = new Answer();
                    $answer->setText($answerText);
                    $answer->setIsCorrect($index === $data['correct_answer_index']);
                    $question->addAnswer($answer);
                }

                $this->entityManager->persist($question);
                $generatedCount++;
                $io->write('.');
            } else {
                $io->write('x');
            }
        }

        $this->entityManager->flush();

        $io->newLine(2);
        $io->success(sprintf('Successfully generated and saved %d new questions!', $generatedCount));

        return Command::SUCCESS;
    }
}
