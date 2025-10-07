<?php

namespace App\Controller;

use App\Entity\Checking;
use App\Repository\CheckingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/checking')]
class CheckingController extends AbstractController
{
    #[Route('/', name: 'app_checking', methods: ['GET'])]
    public function index(): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        return $this->render('checking/index.html.twig');
    }

    #[IsGranted('ROLE_SUPER_USER', statusCode: 403)]
    #[Route('/history/all', name: 'app_checking_all_history', methods: ['GET'])]
    public function allHistories(CheckingRepository $checkingRepository): Response
    {
        return $this->render('checking/all_histories.html.twig', [
            'checkings' => $checkingRepository->findAll(),
        ]);
    }

    #[Route('/history/moi', name: 'app_checking_history', methods: ['GET'])]
    public function history(CheckingRepository $checkingRepository): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        return $this->render('checking/history.html.twig', [
            'checkings' => $checkingRepository->findBy(['utilisateur' => $this->getUser()], ['heure_arrivee' => 'DESC']),
        ]);
    }

    #[Route('/check-in', name: 'app_check_in', methods: ['POST'])]
    public function checkIn(EntityManagerInterface $entityManager): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        $user = $this->getUser();

        if (!$user) {
            $this->addFlash('danger', 'Vous devez être connecté.');
            return $this->redirectToRoute('app_checking');
        }

        $checking = new Checking();
        $checking->setUtilisateur($user);
        $checking->setHeureArrivee(new \DateTime());

        $entityManager->persist($checking);
        $entityManager->flush();

        $this->addFlash('success', 'Check-in effectué !');
        return $this->redirectToRoute('app_checking');
    }

    #[Route('/check-out', name: 'app_check_out', methods: ['POST'])]
    public function checkOut(EntityManagerInterface $entityManager, CheckingRepository $checkingRepository): Response
    {
        if (!$this->isGranted('ROLE_USER') && !$this->isGranted('ROLE_SUPER_USER')) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        $user = $this->getUser();
        $lastChecking = $checkingRepository->findOneBy(['utilisateur' => $user, 'heure_fin' => null]);

        if (!$lastChecking) {
            $this->addFlash('warning', 'Aucun check-in en cours.');
            return $this->redirectToRoute('app_checking');
        }

        $lastChecking->setHeureFin(new \DateTime());
        $lastChecking->setHeureTravail($lastChecking->getHeureFin()->getTimestamp() - $lastChecking->getHeureArrivee()->getTimestamp());

        $entityManager->flush();

        $this->addFlash('success', 'Check-out effectué !');
        return $this->redirectToRoute('app_checking');
    }
}
