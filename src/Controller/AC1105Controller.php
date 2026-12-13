<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AC1105Controller extends AbstractController
{
    #[Route('/competences/administrer/ac11-05', name: 'app_ac1105')]
    public function index(): Response
    {
        return $this->render('competences/ac11-05.html.twig');
    }
}
