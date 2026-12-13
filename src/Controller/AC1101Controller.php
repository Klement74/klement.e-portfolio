<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AC1101Controller extends AbstractController
{
    #[Route('/competences/administrer/ac11-01', name: 'app_ac1101')]
    public function index(): Response
    {
        return $this->render('competences/ac11-01.html.twig');
    }
}
