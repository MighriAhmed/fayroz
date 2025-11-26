<?php

namespace App\Controller;

use App\Repository\TicketRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/manager')]
#[IsGranted('ROLE_MANAGER')]
class ManagerController extends AbstractController
{
    #[Route('/', name: 'app_manager_index', methods: ['GET'])]
    public function index(
        Request $request,
        TicketRepository $ticketRepository,
        UserRepository $userRepository
    ): Response {
        $tickets = $ticketRepository->findAllOrdered();
        $students = $userRepository->findByRole('ROLE_STUDENT');
        $technicians = $userRepository->findByRole('ROLE_TECHNICIAN');

        // Filtrage par étudiant
        $studentFilter = $request->query->get('student');
        if ($studentFilter) {
            $student = $userRepository->find($studentFilter);
            if ($student) {
                $tickets = $ticketRepository->findByStudent($student);
            }
        }

        // Filtrage par technicien
        $technicianFilter = $request->query->get('technician');
        if ($technicianFilter) {
            $technician = $userRepository->find($technicianFilter);
            if ($technician) {
                $tickets = $ticketRepository->findByTechnician($technician);
            }
        }

        return $this->render('manager/index.html.twig', [
            'tickets' => $tickets,
            'students' => $students,
            'technicians' => $technicians,
            'selectedStudent' => $studentFilter,
            'selectedTechnician' => $technicianFilter,
        ]);
    }

    #[Route('/ticket/{id}', name: 'app_manager_ticket_show', methods: ['GET'])]
    public function show(int $id, TicketRepository $ticketRepository): Response
    {
        $ticket = $ticketRepository->find($id);

        if (!$ticket) {
            throw $this->createNotFoundException('Ticket non trouvé.');
        }

        return $this->render('manager/show.html.twig', [
            'ticket' => $ticket,
        ]);
    }

    #[Route('/export', name: 'app_manager_export', methods: ['GET'])]
    public function export(
        Request $request,
        TicketRepository $ticketRepository,
        UserRepository $userRepository
    ): Response {
        $tickets = $ticketRepository->findAllOrdered();

        // Appliquer les mêmes filtres que dans l'index si présents
        $studentFilter = $request->query->get('student');
        if ($studentFilter) {
            $student = $userRepository->find($studentFilter);
            if ($student) {
                $tickets = $ticketRepository->findByStudent($student);
            }
        }

        $technicianFilter = $request->query->get('technician');
        if ($technicianFilter) {
            $technician = $userRepository->find($technicianFilter);
            if ($technician) {
                $tickets = $ticketRepository->findByTechnician($technician);
            }
        }

        // Créer un fichier CSV simple
        $csvData = [];
        $csvData[] = ['ID', 'Titre', 'Description', 'Statut', 'Étudiant', 'Technicien', 'Date de création', 'Nombre de réponses'];

        foreach ($tickets as $ticket) {
            $csvData[] = [
                $ticket->getId(),
                $ticket->getTitle(),
                substr($ticket->getDescription(), 0, 100) . '...',
                $ticket->getStatusLabel(),
                $ticket->getStudent() ? $ticket->getStudent()->getFullName() : 'N/A',
                $ticket->getAssignedTechnician() ? $ticket->getAssignedTechnician()->getFullName() : 'Non assigné',
                $ticket->getCreatedAt()->format('Y-m-d H:i:s'),
                $ticket->getReplies()->count(),
            ];
        }

        // Créer la réponse CSV
        $filename = 'tickets_' . date('Y-m-d_His') . '.csv';
        $response = new Response();
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', $response->headers->makeDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            $filename
        ));

        // Ajouter BOM UTF-8 pour Excel
        $output = "\xEF\xBB\xBF";
        foreach ($csvData as $row) {
            $output .= '"' . implode('","', array_map(function($field) {
                return str_replace('"', '""', $field);
            }, $row)) . '"' . "\n";
        }

        $response->setContent($output);

        return $response;
    }
}

