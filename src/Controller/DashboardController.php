<?php
// src/Controller/DashboardController.php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        $user = $this->getUser();


        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $isUser = $this->isGranted('ROLE_USER');

        if (!$isAdmin && !$isUser) {
            throw $this->createAccessDeniedException();
        }
        return $this->render('dashboard/index.html.twig', [
            'IsUser' => $user,
            'isAdmin' => $isAdmin,
        ]);
      }
}