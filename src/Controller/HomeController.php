<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        // Instead of returning plain text, render a Twig template
        return $this->render('home/index.html.twig', [
            'brandName' => 'Crestline Jewelry',
            'tagline'   => 'Elegance in Every Detail',
        ]);
    }
}
