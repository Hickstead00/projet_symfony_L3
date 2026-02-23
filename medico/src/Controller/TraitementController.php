<?php

namespace App\Controller;

use App\Entity\Traitement;
use App\Entity\Consultation;
use App\Form\TraitementType;
use App\Repository\TraitementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\StockMedecin;

#[Route('/consults/{n}/traitements')]
final class TraitementController extends AbstractController
{
    #[Route(name: 'app_traitement_index', methods: ['GET'])]
    public function index(Consultation $n, Request $request, TraitementRepository $traitementRepository): Response
    {
        $user = $this->getUser();

        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $isMedecin = ($n->getMedecin() === $user);
        $isPatient = ($n->getPatient() === $user);

        if (!$isAdmin && !$isMedecin && !$isPatient) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas accéder aux traitements de cette consultation.');
            return $this->redirectToRoute('app_consult_index');
        }

        $offset = max(0, $request->query->getInt('offset', 0));
        $filtre = $request->query->get('filtre', 'tous');
        $paginator = $traitementRepository->getTraitementPaginator($offset, ['consultation' => $n]);

        if ($isPatient && $filtre !== 'tous') {
            $traitementsFiltres = [];
            foreach ($paginator as $traitement) {
                if ($filtre === 'encours' && $traitement->isEnCours()) {
                    $traitementsFiltres[] = $traitement;
                } elseif ($filtre === 'termines' && $traitement->isTermine()) {
                    $traitementsFiltres[] = $traitement;
                }
            }
            $traitements = $traitementsFiltres;
        } else {
            $traitements = $paginator;
        }

        return $this->render('traitement/index.html.twig', [
            'traitements' => $traitements,
            'consultation' => $n,
            'filtre' => $filtre,
            'isPatient' => $isPatient,
            'previous' => $offset - TraitementRepository::ITEMS_PER_PAGE,
            'next' => min(count($paginator), $offset + TraitementRepository::ITEMS_PER_PAGE),
        ]);
    }

    #[Route('/new', name: 'app_traitement_new', methods: ['GET', 'POST'])]
    public function new(Request $request,Consultation $n, EntityManagerInterface $entityManager): Response
    {
        $traitement = new Traitement();
        $traitement->setConsultation($n);

        $user = $this->getUser();
        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $isMedecin = ($n->getMedecin() === $user);

        if (!$isAdmin && !$isMedecin) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas ajouter de traitement à cette consultation.');
            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
        }

        $stock = $entityManager->getRepository(StockMedecin::class)->findBy(['medecin' => $this->getUser()]);

        $form = $this->createForm(TraitementType::class, $traitement,['stock_medecin' => $stock]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $medocDispo = $traitement->getMedocDispo();

            if ($medocDispo) {
                $medocDispo->decrementerStock();
            }

            $entityManager->persist($traitement);
            $entityManager->flush();

            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('traitement/new.html.twig', [
            'traitement' => $traitement,
            'consultation' => $n,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_traitement_show', methods: ['GET'])]
    public function show(Consultation $n, Traitement $traitement): Response
    {
        if ($traitement->getConsultation() !== $n) {
            $this->addFlash('danger', "Erreur : Ce traitement n'appartient pas à la consultation demandée.");
            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
        }

        $user = $this->getUser();
        $isAdmin = $this->isGranted('ROLE_ADMIN');


        $isMedecin = ($n->getMedecin() === $user);
        $isPatient = ($n->getPatient() === $user);


        if (!$isAdmin && !$isMedecin && !$isPatient) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas voir ce traitement.');
            return $this->redirectToRoute('app_consult_index');
        }

        return $this->render('traitement/show.html.twig', [
            'traitement' => $traitement,
            'consultation' => $n,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_traitement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request,Consultation $n, Traitement $traitement, EntityManagerInterface $entityManager): Response
    {
        if ($traitement->getConsultation() !== $n) {
            $this->addFlash('danger', "Erreur : Ce traitement n'appartient pas à la consultation indiquée.");
            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
        }

        $user = $this->getUser();
        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $isMedecin = ($n->getMedecin() === $user);

        if (!$isAdmin && !$isMedecin) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas modifier ce traitement.');
            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
        }

        $stock = $entityManager->getRepository(StockMedecin::class)->findBy(['medecin' => $this->getUser()]);

        $form = $this->createForm(TraitementType::class, $traitement,['stock_medecin' => $stock]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('traitement/edit.html.twig', [
            'traitement' => $traitement,
            'consultation' => $n,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/del', name: 'app_traitement_delete', methods: ['POST'])]
    public function delete(Request $request, Consultation $n, Traitement $traitement, EntityManagerInterface $entityManager): Response
    {
        if ($traitement->getConsultation() !== $n) {
            $this->addFlash('danger', "Erreur : Ce traitement n'appartient pas à la consultation indiquée.");
            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
        }
        $user = $this->getUser();
        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $isMedecin = ($n->getMedecin() === $user);

        if (!$isAdmin && !$isMedecin) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas supprimer ce traitement.');
            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
        }

        if ($this->isCsrfTokenValid('delete'.$traitement->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($traitement);
            $entityManager->flush();

        }

        return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
    }

    #[Route('/{id}/delete', name: 'app_traitement_confirm_delete', methods: ['GET'])]
    public function confirmDelete(Consultation $n, Traitement $traitement): Response
    {
        if ($traitement->getConsultation() !== $n) {
            $this->addFlash('danger', "Erreur : Ce traitement n'appartient pas à la consultation indiquée.");
            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
        }

        $user = $this->getUser();
        $isAdmin = $this->isGranted('ROLE_ADMIN');

        $isMedecin = ($n->getMedecin() === $user);

        if (!$isAdmin && !$isMedecin) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas supprimer ce traitement.');
            return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
        }

        return $this->render('traitement/confirm_delete.html.twig', [
            'traitement' => $traitement,
            'consultation' => $n,
        ]);
    }
}
