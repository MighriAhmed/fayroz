<?php

namespace App\Controller;

use App\Entity\Reply;
use App\Entity\Ticket;
use App\Form\AssignTicketType;
use App\Form\ReplyType;
use App\Form\TicketType;
use App\Repository\TicketRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/', name: 'app_admin_index', methods: ['GET'])]
    public function index(TicketRepository $ticketRepository): Response
    {
        $tickets = $ticketRepository->findAllOrdered();

        return $this->render('admin/index.html.twig', [
            'tickets' => $tickets,
        ]);
    }

    #[Route('/ticket/{id}', name: 'app_admin_ticket_show', methods: ['GET'])]
    public function show(Ticket $ticket, UserRepository $userRepository): Response
    {
        $technicians = $userRepository->findByRole('ROLE_TECHNICIAN');

        return $this->render('admin/show.html.twig', [
            'ticket' => $ticket,
            'replyForm' => $this->createForm(ReplyType::class, new Reply())->createView(),
            'statusForm' => $this->createForm(TicketType::class, $ticket, [
                'can_edit_status' => true,
            ])->createView(),
            'assignForm' => $this->createForm(AssignTicketType::class, $ticket, [
                'technicians' => $technicians,
            ])->createView(),
            'technicians' => $technicians,
        ]);
    }

    #[Route('/ticket/{id}/assign', name: 'app_admin_ticket_assign', methods: ['POST'])]
    public function assign(Request $request, Ticket $ticket, EntityManagerInterface $entityManager, UserRepository $userRepository): Response
    {
        $technicians = $userRepository->findByRole('ROLE_TECHNICIAN');
        $form = $this->createForm(AssignTicketType::class, $ticket, [
            'technicians' => $technicians,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($ticket->getAssignedTechnician() !== null && $ticket->getStatus() === Ticket::STATUS_OPEN) {
                $ticket->setStatus(Ticket::STATUS_IN_PROGRESS);
            }
            $entityManager->flush();
            $this->addFlash('success', 'Le ticket a été assigné avec succès.');

            return $this->redirectToRoute('app_admin_ticket_show', ['id' => $ticket->getId()]);
        }

        return $this->redirectToRoute('app_admin_ticket_show', ['id' => $ticket->getId()]);
    }

    #[Route('/ticket/{id}/reply', name: 'app_admin_ticket_reply', methods: ['POST'])]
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

            return $this->redirectToRoute('app_admin_ticket_show', ['id' => $ticket->getId()]);
        }

        return $this->redirectToRoute('app_admin_ticket_show', ['id' => $ticket->getId()]);
    }

    #[Route('/ticket/{id}/status', name: 'app_admin_ticket_status', methods: ['POST'])]
    public function updateStatus(Request $request, Ticket $ticket, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TicketType::class, $ticket, [
            'can_edit_status' => true,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Le statut du ticket a été modifié.');

            return $this->redirectToRoute('app_admin_ticket_show', ['id' => $ticket->getId()]);
        }

        return $this->redirectToRoute('app_admin_ticket_show', ['id' => $ticket->getId()]);
    }
}

