<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ConnecterController extends AbstractController
{
    #[Route('/competences/connecter', name: 'app_connecter')]
    public function index(): Response
    {
        return $this->render('competences/connecter.html.twig');
    }

    #[Route('/competences/connecter/ac12-01', name: 'app_ac1201')]
    public function ac1201(): Response
    {
        return $this->render('competences/ac12-01.html.twig');
    }

    #[Route('/competences/connecter/ac12-05', name: 'app_ac1205')]
    public function ac1205(): Response
    {
        return $this->render('competences/ac12-05.html.twig');
    }
}
