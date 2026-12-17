<?php
declare(strict_types=1);

namespace Stundda25\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
class PageController extends AbstractController{

    #[Route("/", "home")]
    public function home():Response{
        return $this->render("base.html.twig", []);
    }

    #[Route("/ahoj", "ahoj")]
    public function ahoj():Response{
        return $this->render("test.html.twig", ['x'=> "Hello World!" ]); 
    }
}