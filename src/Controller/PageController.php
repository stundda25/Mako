<?php
declare(strict_types=1);

namespace Stundda25\Controller;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
class PageController extends AbstractController{
    #[Route("/", "home")]
    public function home():Response{
        return $this->render("home.html.twig", []);
    }

    #[Route('/games', name: 'games')]
    public function games(): Response
    {
        $games = [
            [
                'name' => 'Dice',
                'route' => 'dice',
                'image' => 'images/game-dice.png',
                'category' => 'originals',
                'players' => null,
            ],
            [
                'name' => 'Coinflip',
                'route' => 'coinflip',
                'image' => 'images/game-coinflip.png',
                'category' => 'originals',
                'players' => null,
            ],
        ];

        return $this->render('games.html.twig', ['games' => $games]);
    }

    #[Route("/coinflip", "coinflip", methods: ["GET", "POST"])]
    public function coinflip(Request $request, HttpClientInterface $client): Response
    {
        $session = $request->getSession();
        if ($request->isMethod('POST')) {
            $bet = (float) $request->request->get('bet', 0);
            $choice = (string) $request->request->get('choice', 'heads');

            $session->set('coinflip_last_bet', $bet);
            $session->set('coinflip_last_choice', $choice);

            $response = $client->request('POST', 'http://127.0.0.1:8080/games/coinflip', [
                'json' => [
                    'bet' => $bet,
                    'choice' => $choice,
                ],
            ]);
            $this->addFlash('coinflip_result', $response->toArray());
            return $this->redirectToRoute('coinflip');
        }
        return $this->render('coinflip.html.twig', [
            'last_bet' => $session->get('coinflip_last_bet', 5),
            'last_choice' => $session->get('coinflip_last_choice', 'heads'),
        ]);
    }

    #[Route("/dice", "dice", methods: ["GET", "POST"])]
    public function dice(Request $request, HttpClientInterface $client): Response
    {
        $session = $request->getSession();

        if ($request->isMethod('POST')) {
            $bet = (float) $request->request->get('bet', 5);
            $choice = (int) $request->request->get('choice', 1);

            $session->set('dice_last_bet', $bet);
            $session->set('dice_last_choice', $choice);

            $response = $client->request('POST', 'http://127.0.0.1:8080/games/dice', [
                'json' => [
                    'bet' => $bet,
                    'choice' => $choice,
                ],
            ]);

            $this->addFlash('dice_result', $response->toArray());

            return $this->redirectToRoute('dice');
        }

        return $this->render('dice.html.twig', [
            'last_bet' => $session->get('dice_last_bet', 5),
            'last_choice' => $session->get('dice_last_choice', 1),
        ]);
    }
}