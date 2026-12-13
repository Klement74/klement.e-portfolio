<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AC1102Controller extends AbstractController
{
    #[Route('/competences/administrer/ac11-02', name: 'app_ac1102')]
    public function index(): Response
    {
        return $this->render('competences/ac11-02.html.twig');
    }
}
