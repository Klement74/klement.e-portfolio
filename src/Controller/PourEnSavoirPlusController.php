<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PourEnSavoirPlusController extends AbstractController
{
    #[Route('/pour-en-savoir-plus', name: 'app_pour_en_savoir_plus')]
    public function index(): Response
    {
        return $this->render('pour_en_savoir_plus/index.html.twig');
    }
}
