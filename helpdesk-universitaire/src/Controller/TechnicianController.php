<?php

namespace App\Controller;

use App\Entity\Reply;
use App\Entity\Ticket;
use App\Form\ReplyType;
use App\Form\TicketType;
use App\Repository\TicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/technician')]
#[IsGranted('ROLE_TECHNICIAN')]
class TechnicianController extends AbstractController
{
    #[Route('/', name: 'app_technician_index', methods: ['GET'])]
    public function index(TicketRepository $ticketRepository): Response
    {
        $user = $this->getUser();
        $assignedTickets = $ticketRepository->findByTechnician($user);
        $unassignedTickets = $ticketRepository->findUnassigned();

        return $this->render('technician/index.html.twig', [
            'assignedTickets' => $assignedTickets,
            'unassignedTickets' => $unassignedTickets,
        ]);
    }

    #[Route('/ticket/{id}', name: 'app_technician_ticket_show', methods: ['GET'])]
    public function show(Ticket $ticket): Response
    {
        return $this->render('technician/show.html.twig', [
            'ticket' => $ticket,
            'replyForm' => $this->createForm(ReplyType::class, new Reply())->createView(),
            'statusForm' => $this->createForm(TicketType::class, $ticket, [
                'can_edit_status' => true,
            ])->createView(),
        ]);
    }

    #[Route('/ticket/{id}/take', name: 'app_technician_ticket_take', methods: ['POST'])]
    public function take(Ticket $ticket, EntityManagerInterface $entityManager): Response
    {
        if ($ticket->getAssignedTechnician() !== null) {
            $this->addFlash('warning', 'Ce ticket est déjà assigné à un technicien.');
        } else {
            $ticket->setAssignedTechnician($this->getUser());
            if ($ticket->getStatus() === Ticket::STATUS_OPEN) {
                $ticket->setStatus(Ticket::STATUS_IN_PROGRESS);
            }
            $entityManager->flush();
            $this->addFlash('success', 'Vous avez pris en charge ce ticket.');
        }

        return $this->redirectToRoute('app_technician_ticket_show', ['id' => $ticket->getId()]);
    }

    #[Route('/ticket/{id}/reply', name: 'app_technician_ticket_reply', methods: ['POST'])]
    public function reply(Request $request, Ticket $ticket, EntityManagerInterface $entityManager): Response
    {
        $reply = new Reply();
        $reply->setAuthor($this->getUser());
        $reply->setTicket($ticket);

        $form = $this->createForm(ReplyType::class, $reply);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($reply);
            $entityManager->flush();

            $this->addFlash('success', 'Votre réponse a été ajoutée.');

            return $this->redirectToRoute('app_technician_ticket_show', ['id' => $ticket->getId()]);
        }

        return $this->render('technician/show.html.twig', [
            'ticket' => $ticket,
            'replyForm' => $form->createView(),
            'statusForm' => $this->createForm(TicketType::class, $ticket, [
                'can_edit_status' => true,
            ])->createView(),
        ]);
    }

    #[Route('/ticket/{id}/status', name: 'app_technician_ticket_status', methods: ['POST'])]
    public function updateStatus(Request $request, Ticket $ticket, EntityManagerInterface $entityManager): Response
    {
        // Vérifier que le ticket est assigné au technicien
        if ($ticket->getAssignedTechnician() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez modifier que les tickets qui vous sont assignés.');
        }

        $form = $this->createForm(TicketType::class, $ticket, [
            'can_edit_status' => true,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newStatus = $ticket->getStatus();
            if ($ticket->canChangeStatus($newStatus) || $newStatus === $ticket->getStatus()) {
                $entityManager->flush();
                $this->addFlash('success', 'Le statut du ticket a été modifié.');
            } else {
                $this->addFlash('error', 'Transition de statut non autorisée.');
            }

            return $this->redirectToRoute('app_technician_ticket_show', ['id' => $ticket->getId()]);
        }

        return $this->redirectToRoute('app_technician_ticket_show', ['id' => $ticket->getId()]);
    }
}

