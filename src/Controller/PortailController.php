<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/portail', name: 'app_portail')]
    public function index(): Response
    {
        return $this->render('portail/index.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }

     #[Route('/portail/CV', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig', [
            'title' => 'Mon CV',
        ]);
    }
     #[Route('/portail/Loisirs', name: 'app_Loisirs')]
    public function Loisirs(): Response
    {
        return $this->render('portail/Loisirs.html.twig', [
            'title' => 'Loisirs',
        ]);
    }
    #[Route('/telecharger-mon-cv', name: 'app_demande_cv')]
    public function demandeCv(): Response
    {
          return $this->render('portail/demande_cv.html.twig');
    }

    #[Route('/portail/competence', name: 'app_competences')]
    public function competences(): Response
    {
          return $this->render('portail/competence.html.twig');
    }
    #[Route('/portail/portfolio/{code}', name: 'app_portfolio_ac')]
    public function portfolioAc(string $code): Response
    {
          return $this->render('portail/portfolio_ac.html.twig', [
            'code' => $code,
        ]);
    }

    #[Route('/portail/analyse/{code}', name: 'app_analyse_ac')]
    public function analyseAc(string $code): Response
    {
          return $this->render('portail/analyse_ac.html.twig', [
            'code' => $code,
        ]);
    }


    

}
