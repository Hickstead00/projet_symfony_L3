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

#[Route('/consults/{n}/traitements')]
final class TraitementController extends AbstractController
{
    #[Route(name: 'app_traitement_index', methods: ['GET'])]
    public function index(Consultation $n): Response
    {
        return $this->render('traitement/index.html.twig', [
            'traitements' => $n->getTraitement(),
            'consultation' => $n,
        ]);
    }

    #[Route('/new', name: 'app_traitement_new', methods: ['GET', 'POST'])]
    public function new(Request $request,Consultation $n, EntityManagerInterface $entityManager): Response
    {
        $traitement = new Traitement();
        $traitement->setConsultation($n);

        $form = $this->createForm(TraitementType::class, $traitement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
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
        return $this->render('traitement/show.html.twig', [
            'traitement' => $traitement,
            'consultation' => $n,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_traitement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request,Consultation $n, Traitement $traitement, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TraitementType::class, $traitement);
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
        if ($this->isCsrfTokenValid('delete'.$traitement->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($traitement);
            $entityManager->flush();
           
        }

        return $this->redirectToRoute('app_traitement_index', ['n' => $n->getId()]);
    }

    #[Route('/{id}/delete', name: 'app_traitement_confirm_delete', methods: ['GET'])]
    public function confirmDelete(Consultation $n, Traitement $traitement): Response
    {
        return $this->render('traitement/confirm_delete.html.twig', [
            'traitement' => $traitement,
            'consultation' => $n,
        ]);
    }
}
