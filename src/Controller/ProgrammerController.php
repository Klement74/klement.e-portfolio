<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProgrammerController extends AbstractController
{
    #[Route('/competences/programmer', name: 'app_programmer')]
    public function index(): Response
    {
        return $this->render('competences/programmer.html.twig');
    }

    #[Route('/competences/programmer/ac13-01', name: 'app_ac1301')]
    public function ac1301(): Response
    {
        return $this->render('competences/ac13-01.html.twig');
    }

    #[Route('/competences/programmer/ac13-02', name: 'app_ac1302')]
    public function ac1302(): Response
    {
        return $this->render('competences/ac13-02.html.twig');
    }

    #[Route('/competences/programmer/ac13-05', name: 'app_ac1305')]
    public function ac1305(): Response
    {
        return $this->render('competences/ac13-05.html.twig');
    }
}
