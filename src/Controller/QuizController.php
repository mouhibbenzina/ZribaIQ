<?php

namespace App\Controller;

use App\Service\QuizGeneratorService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class QuizController extends AbstractController
{
    public function __construct(
        private readonly QuizGeneratorService $quizGenerator
    ) {}

    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
        $topics = [
            'Science'       => ['emoji' => '🔬', 'examples' => 'Elements, Biology, Chemistry'],
            'Mathematics'   => ['emoji' => '📐', 'examples' => 'Algebra, Geometry, Numbers'],
            'World History' => ['emoji' => '🏛️', 'examples' => 'Wars, Empires, Revolutions'],
            'Technology'    => ['emoji' => '💻', 'examples' => 'Coding, Internet, AI'],
            'Geography'     => ['emoji' => '🌍', 'examples' => 'Countries, Capitals, Rivers'],
            'Sports'        => ['emoji' => '⚽', 'examples' => 'Football, Olympics, Records'],
            'Music'         => ['emoji' => '🎵', 'examples' => 'Genres, Instruments, Artists'],
            'Literature'    => ['emoji' => '📚', 'examples' => 'Novels, Authors, Poetry'],
            'Arts & Cinema' => ['emoji' => '🎬', 'examples' => 'Painting, Films, Directors'],
            'Food'          => ['emoji' => '🍜', 'examples' => 'Cuisine, Cooking, Spices'],
            'Languages'     => ['emoji' => '🗣️', 'examples' => 'Alphabets, Grammar, Origins'],
            'Economy'       => ['emoji' => '📈', 'examples' => 'Finance, Markets, Business'],
            'Philosophy'    => ['emoji' => '🧠', 'examples' => 'Ethics, Logic, Thinking'],
            'Biology'       => ['emoji' => '🧬', 'examples' => 'Cells, Evolution, Genetics'],
            'Physics'       => ['emoji' => '⚡', 'examples' => 'Forces, Waves, Relativity'],
            'Chemistry'     => ['emoji' => '⚗️', 'examples' => 'Elements, Reactions, Bonds'],
            'Religion'      => ['emoji' => '🕌', 'examples' => 'Faiths, Mythology, Beliefs'],
            'Space'         => ['emoji' => '🚀', 'examples' => 'Planets, Stars, Universe'],
            'Medicine'      => ['emoji' => '🏥', 'examples' => 'Health, Anatomy, Treatment'],
            'Environment'   => ['emoji' => '🌿', 'examples' => 'Climate, Ecology, Energy'],
            'Video Games'   => ['emoji' => '🎮', 'examples' => 'Consoles, Genres, History'],
            'Inventions'    => ['emoji' => '💡', 'examples' => 'Discoveries, Patents, Pioneers'],
            'Animals'       => ['emoji' => '🐾', 'examples' => 'Wildlife, Species, Behavior'],
            'Politics'      => ['emoji' => '⚖️', 'examples' => 'Government, Law, Democracy'],
            'Psychology'    => ['emoji' => '🧩', 'examples' => 'Mind, Behavior, Emotions'],
            'Archaeology'   => ['emoji' => '🏺', 'examples' => 'Ruins, Artifacts, Civilizations'],
            'Exploration'   => ['emoji' => '🧭', 'examples' => 'Explorers, Voyages, Firsts'],
            'Famous Quotes' => ['emoji' => '💬', 'examples' => 'Speeches, Sayings, Thinkers'],
        ];

        return $this->render('quiz/home.html.twig', [
            'suggested_topics' => $topics,
        ]);
    }

    #[Route('/quiz/generate', name: 'app_quiz_generate', methods: ['POST'])]
    public function generate(Request $request): JsonResponse
    {
        $data       = json_decode($request->getContent(), true) ?? [];
        $topic      = trim($data['topic'] ?? '');
        $count      = (int) ($data['count'] ?? 10);
        $difficulty = $data['difficulty'] ?? 'Medium';
        $playerName = trim($data['playerName'] ?? 'Anonymous');
        $timeLimit  = (int) ($data['timeLimit'] ?? 20); // seconds per question

        if (empty($topic)) {
            return $this->json(['error' => 'Topic is required'], 400);
        }

        // Allow 1 to 1000 questions (no upper clamp — user decides!)
        $count = max(1, min(1000, $count));

        // Time limit: 5 to 60 seconds
        $timeLimit = max(5, min(60, $timeLimit));

        $questions = $this->quizGenerator->generateQuestions($topic, $count, $difficulty);

        $session = $request->getSession();
        $session->set('quiz_questions',  $questions);
        $session->set('quiz_topic',      $topic);
        $session->set('quiz_difficulty', $difficulty);
        $session->set('quiz_score',      0);
        $session->set('quiz_current',    0);
        $session->set('quiz_answers',    []);
        $session->set('quiz_coins',      0);
        $session->set('quiz_player',     $playerName ?: 'Anonymous');
        $session->set('quiz_time_limit', $timeLimit);

        return $this->json([
            'success'   => true,
            'count'     => count($questions),
            'topic'     => $topic,
            'timeLimit' => $timeLimit,
        ]);
    }

    #[Route('/quiz/play', name: 'app_quiz_play')]
    public function play(Request $request): Response
    {
        $session   = $request->getSession();
        $questions = $session->get('quiz_questions', []);

        if (empty($questions)) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('quiz/play.html.twig', [
            'questions'  => $questions,
            'topic'      => $session->get('quiz_topic',      'General'),
            'difficulty' => $session->get('quiz_difficulty', 'Medium'),
            'total'      => count($questions),
            'timeLimit'  => $session->get('quiz_time_limit', 20),
            'playerName' => $session->get('quiz_player',     'Anonymous'),
        ]);
    }

    #[Route('/quiz/submit', name: 'app_quiz_submit', methods: ['POST'])]
    public function submit(Request $request): Response
    {
        $session   = $request->getSession();
        $questions = $session->get('quiz_questions', []);

        if (empty($questions)) {
            return $this->redirectToRoute('app_home');
        }

        $data      = json_decode($request->getContent(), true) ?? [];
        $answers   = $data['answers']   ?? [];
        $timeTaken = $data['timeTaken'] ?? []; // seconds taken per question
        $timeLimit = $session->get('quiz_time_limit', 20);

        $score   = 0;
        $coins   = 0;
        $results = [];

        foreach ($questions as $i => $question) {
            $userAnswer    = isset($answers[$i]) ? (int) $answers[$i] : -1;
            $correctAnswer = (int) $question['correct'];
            $isCorrect     = $userAnswer === $correctAnswer;
            $secTaken      = isset($timeTaken[$i]) ? (float) $timeTaken[$i] : $timeLimit;

            $earnedCoins = 0;
            if ($isCorrect) {
                $score++;
                // Base coins: 100
                // Speed bonus: up to 50 extra coins if answered quickly
                $speedRatio  = max(0, 1 - ($secTaken / $timeLimit));
                $speedBonus  = (int) round($speedRatio * 50);
                $earnedCoins = 100 + $speedBonus;
                $coins      += $earnedCoins;
            }

            $results[] = [
                'question'      => $question['question'],
                'options'       => $question['options'],
                'userAnswer'    => $userAnswer,
                'correctAnswer' => $correctAnswer,
                'isCorrect'     => $isCorrect,
                'explanation'   => $question['explanation'] ?? '',
                'earnedCoins'   => $earnedCoins,
                'timeTaken'     => round($secTaken, 1),
            ];
        }

        $session->set('quiz_results',      $results);
        $session->set('quiz_final_score',  $score);
        $session->set('quiz_final_coins',  $coins);

        // ── Leaderboard (stored in session; replace with DB/file for persistence) ──
        $playerName = $session->get('quiz_player', 'Anonymous');
        $topic      = $session->get('quiz_topic',  'General');
        $total      = count($questions);

        $leaderboard = $session->get('leaderboard', []);
        $leaderboard[] = [
            'name'       => $playerName,
            'topic'      => $topic,
            'score'      => $score,
            'total'      => $total,
            'coins'      => $coins,
            'percentage' => $total > 0 ? round($score / $total * 100) : 0,
            'difficulty' => $session->get('quiz_difficulty', 'Medium'),
            'date'       => date('Y-m-d H:i'),
        ];

        // Sort by coins desc, keep top 20
        usort($leaderboard, fn($a, $b) => $b['coins'] <=> $a['coins']);
        $leaderboard = array_slice($leaderboard, 0, 20);
        $session->set('leaderboard', $leaderboard);

        return $this->json([
            'success' => true,
            'score'   => $score,
            'total'   => $total,
            'coins'   => $coins,
        ]);
    }

    #[Route('/quiz/results', name: 'app_quiz_results')]
    public function results(Request $request): Response
    {
        $session = $request->getSession();
        $results = $session->get('quiz_results', []);

        if (empty($results)) {
            return $this->redirectToRoute('app_home');
        }

        $score       = $session->get('quiz_final_score', 0);
        $coins       = $session->get('quiz_final_coins', 0);
        $total       = count($results);
        $percentage  = $total > 0 ? round(($score / $total) * 100) : 0;
        $leaderboard = $session->get('leaderboard', []);

        $grade = match(true) {
            $percentage >= 90 => ['label' => 'Excellent! 🏆', 'class' => 'grade-excellent'],
            $percentage >= 70 => ['label' => 'Great job! 🎉',  'class' => 'grade-great'],
            $percentage >= 50 => ['label' => 'Good effort! 👍','class' => 'grade-good'],
            default           => ['label' => 'Keep practicing! 💪', 'class' => 'grade-practice'],
        };

        return $this->render('quiz/results.html.twig', [
            'results'     => $results,
            'score'       => $score,
            'total'       => $total,
            'percentage'  => $percentage,
            'coins'       => $coins,
            'topic'       => $session->get('quiz_topic',      'General'),
            'difficulty'  => $session->get('quiz_difficulty', 'Medium'),
            'playerName'  => $session->get('quiz_player',     'Anonymous'),
            'grade'       => $grade,
            'leaderboard' => $leaderboard,
        ]);
    }

    #[Route('/leaderboard', name: 'app_leaderboard')]
    public function leaderboard(Request $request): Response
    {
        $leaderboard = $request->getSession()->get('leaderboard', []);

        return $this->render('quiz/leaderboard.html.twig', [
            'leaderboard' => $leaderboard,
        ]);
    }
}
