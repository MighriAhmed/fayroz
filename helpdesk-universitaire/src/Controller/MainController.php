<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        $user = $this->getUser();

        // Rediriger selon le rôle
        if ($user->isManager()) {
            return $this->redirectToRoute('app_manager_index');
        } elseif ($user->isAdmin()) {
            return $this->redirectToRoute('app_admin_index');
        } elseif ($user->isTechnician()) {
            return $this->redirectToRoute('app_technician_index');
        } elseif ($user->isStudent()) {
            return $this->redirectToRoute('app_student_index');
        }

        return $this->render('main/index.html.twig');
    }
}

