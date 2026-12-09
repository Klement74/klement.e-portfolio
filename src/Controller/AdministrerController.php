<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdministrerController extends AbstractController
{
    #[Route('/competences/administrer', name: 'app_administrer')]
    public function index(): Response
    {
        return $this->render('competences/administrer.html.twig');
    }
}
