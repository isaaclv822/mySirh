<?php

namespace App\Controller;

use App\Entity\Activite;
use App\Form\ActiviteType;
use App\Repository\ActiviteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/activite')]
final class ActiviteController extends AbstractController
{
    #[IsGranted('ROLE_SUPER_USER', statusCode: 403)]
    #[Route(name: 'app_activite_index', methods: ['GET'])]
    public function index(ActiviteRepository $activiteRepository): Response
    {
        return $this->render('activite/index.html.twig', [
            'activites' => $activiteRepository->findAll(),
        ]);
    }

    // Affichage des activités liées à l'utilisateur connecté
    #[Route('/moi', name: 'app_activite_index_user', methods: ['GET'])]
    public function index_user(ActiviteRepository $activiteRepository): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }
        
        return $this->render('activite/current_user_activite.html.twig', [
            'activites' => $activiteRepository->findBy(['utilisateur' => $this->getUser()]),
        ]);
    }

    #[Route('/new', name: 'app_activite_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        $activite = new Activite();
        $form = $this->createForm(ActiviteType::class, $activite);
        $form->handleRequest($request);

        $activite->setCreatedAt(new \DateTimeImmutable());
        $activite->setUtilisateur($this->getUser());

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($activite);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Activité ajoutée !',
            );

            return $this->redirectToRoute('app_activite_index_user', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('activite/new.html.twig', [
            'activite' => $activite,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_SUPER_USER', statusCode: 403)]
    #[Route('/{id}', name: 'app_activite_show', methods: ['GET'])]
    public function show(Activite $activite): Response
    {
        return $this->render('activite/show.html.twig', [
            'activite' => $activite,
        ]);
    }
    
    #[Route('/{id}/show', name: 'app_activite_show_2', methods: ['GET'])]
    public function show_2(Activite $activite): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        if ($this->getUser() !== $activite->getUtilisateur()) {
            throw $this->createAccessDeniedException("Vous n'avez pas accès à cette ressource.");
        }

        return $this->render('activite/show_current_user.html.twig', [
            'activite' => $activite,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_activite_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Activite $activite, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        if ($this->getUser() !== $activite->getUtilisateur()) {
            throw $this->createAccessDeniedException("Vous n'avez pas accès à cette ressource.");
        }
        
        $form = $this->createForm(ActiviteType::class, $activite);
        $form->handleRequest($request);
        
        $activite->setUpdateAt(new \DateTimeImmutable());

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Activité mise à jour',
            );

            return $this->redirectToRoute('app_activite_index_user', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('activite/edit.html.twig', [
            'activite' => $activite,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_SUPER_USER', statusCode: 403)]
    #[Route('/{id}', name: 'app_activite_delete', methods: ['POST'])]
    public function delete(Request $request, Activite $activite, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$activite->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($activite);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Suppression effectuée',
            );
        }

        return $this->redirectToRoute('app_activite_index', [], Response::HTTP_SEE_OTHER);
    }
}
