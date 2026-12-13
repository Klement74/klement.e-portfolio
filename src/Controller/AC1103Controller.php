<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AC1103Controller extends AbstractController
{
    #[Route('/competences/administrer/ac11-03', name: 'app_ac1103')]
    public function index(): Response
    {
        return $this->render('competences/ac11-03.html.twig');
    }
}
