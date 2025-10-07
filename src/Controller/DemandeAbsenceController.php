<?php

namespace App\Controller;

use App\Entity\DemandeAbsence;
use App\Form\DemandeAbsenceType;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\DemandeAbsenceRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/demande/absence')]
final class DemandeAbsenceController extends AbstractController
{
    #[IsGranted('ROLE_SUPER_USER', statusCode: 403)]
    #[Route(name: 'app_demande_absence_index', methods: ['GET'])]
    public function index(DemandeAbsenceRepository $demandeAbsenceRepository): Response
    {
        return $this->render('demande_absence/index.html.twig', [
            'demande_absences' => $demandeAbsenceRepository->findAll(),
        ]);
    }
    
    #[Route('/moi', name: 'app_demande_absence_index_user', methods: ['GET'])]
    public function index_user(DemandeAbsenceRepository $demandeAbsenceRepository): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        return $this->render('demande_absence/current_user_absence.html.twig', [
            'demande_absences' => $demandeAbsenceRepository->findBy(['utilisateur' => $this->getUser()]),
        ]);
    }

    #[Route('/new', name: 'app_demande_absence_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        $demandeAbsence = new DemandeAbsence();
        $form = $this->createForm(DemandeAbsenceType::class, $demandeAbsence);
        $form->handleRequest($request);

        $demandeAbsence->setUtilisateur($this->getUser());

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($demandeAbsence);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Demande ajoutée !',
            );

            return $this->redirectToRoute('app_demande_absence_index_user', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('demande_absence/new.html.twig', [
            'demande_absence' => $demandeAbsence,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_SUPER_USER', statusCode: 403)]
    #[Route('/{id}', name: 'app_demande_absence_show', methods: ['GET'])]
    public function show(DemandeAbsence $demandeAbsence): Response
    {
        return $this->render('demande_absence/show.html.twig', [
            'demande_absence' => $demandeAbsence,
        ]);
    }
    
    #[Route('/{id}/show', name: 'app_demande_absence_show_2', methods: ['GET'])]
    public function show_2(DemandeAbsence $demandeAbsence): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        if ($this->getUser() !== $demandeAbsence->getUtilisateur()) {
            throw $this->createAccessDeniedException("Vous n'avez pas accès à cette ressource.");
        }

        return $this->render('demande_absence/show_current_user.html.twig', [
            'demande_absence' => $demandeAbsence,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_demande_absence_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, DemandeAbsence $demandeAbsence, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        if ($this->getUser() !== $demandeAbsence->getUtilisateur()) {
            throw $this->createAccessDeniedException("Vous n'avez pas accès à cette ressource.");
        }

        $form = $this->createForm(DemandeAbsenceType::class, $demandeAbsence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Demande modifiée',
            );

            return $this->redirectToRoute('app_demande_absence_index_user', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('demande_absence/edit.html.twig', [
            'demande_absence' => $demandeAbsence,
            'form' => $form,
        ]);
    }
    
    #[IsGranted('ROLE_SUPER_USER', statusCode: 403)]
    #[Route('/{id}/answer', name: 'app_demande_absence_answer', methods: ['GET', 'POST'])]
    public function answer(Request $request, DemandeAbsence $demandeAbsence, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DemandeAbsenceType::class, $demandeAbsence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash(
                'success',
                'La réponse a été soumise',
            );

            return $this->redirectToRoute('app_demande_absence_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('demande_absence/edit_reponse.html.twig', [
            'demande_absence' => $demandeAbsence,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_SUPER_USER', statusCode: 403)]
    #[Route('/{id}', name: 'app_demande_absence_delete', methods: ['POST'])]
    public function delete(Request $request, DemandeAbsence $demandeAbsence, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$demandeAbsence->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($demandeAbsence);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Suppression effectuée',
            );
        }

        return $this->redirectToRoute('app_demande_absence_index', [], Response::HTTP_SEE_OTHER);
    }
}
