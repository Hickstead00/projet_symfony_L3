<?php

namespace App\Controller;

use App\Repository\ConsultationRepository;
use App\Entity\Consultation;
use App\Form\ConsultationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

final class ConsultController extends AbstractController
{
    #[Route('/consults/{id}', name: 'consult_show', requirements: ['id' => '\d+'])]
    public function show(int $id, ConsultationRepository $repository): Response
    {
        $consultation = $repository->find($id);
        $user = $this->getUser();


        if (!$consultation) {
            $this->addFlash('danger', 'Consultation non trouvée !');
            return $this->redirectToRoute('app_consult_index', [], Response::HTTP_SEE_OTHER);
        }


        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $isMedecin = ($consultation->getMedecin() === $user);
        $isPatient = ($consultation->getPatient() === $user);


        if (!$isAdmin && !$isMedecin && !$isPatient) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas voir cette consultation.');
            return $this->redirectToRoute('app_consult_index');
        }


        return $this->render('consult/show.html.twig', [
            'consultation' => $consultation,
        ]);
    }

    #[Route('/consults', name:'app_consult_index' ,methods: ['GET'])]
    public function index(ConsultationRepository $repository, Request $request): Response
    {
        $user = $this->getUser();
        $offset = max(0, $request->query->getInt('offset', 0));

        $searchTexte = $request->query->get('q');
        $searchDate = $request->query->get('date');
        $sortBy = $request->query->get('sort', 'date');
        $sortOrder = $request->query->get('order', 'DESC');

        if ($this->isGranted('ROLE_ADMIN')){
            $paginator = $repository->getConsultationPaginator($offset, [], $sortBy, $sortOrder);
        } elseif ($this->isGranted('ROLE_MEDECIN')){
            if ($searchTexte || $searchDate) {
                $paginator = $repository->searchByMedecin($user, $searchTexte, $searchDate);
            } else {
                $paginator = $repository->getConsultationPaginator($offset, ['medecin' => $user], $sortBy, $sortOrder);
            }
        } elseif ($this->isGranted('ROLE_PATIENT')){
            $paginator = $repository->getConsultationPaginator($offset, ['patient' => $user], $sortBy, $sortOrder);
        }

        return $this -> render('consult/index.html.twig', [
            'consult' => $paginator,
            'previous' => $offset - ConsultationRepository::ITEMS_PER_PAGE,
            'next' => min(count($paginator), $offset + ConsultationRepository::ITEMS_PER_PAGE),
            'searchTexte' => $searchTexte,
            'searchDate' => $searchDate,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
        ]);
    }

    #[Route('/consults/new', name:'app_consult_new', methods: ['GET', 'POST'])]
     public function new(Request $request, EntityManagerInterface $entityManager): Response
     {
        $consultation = new Consultation();
        $form = $this->createForm(ConsultationType::class, $consultation);
        $form->handleRequest($request);

        $user = $this->getUser();
        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $isMedecin = $this->isGranted('ROLE_MEDECIN');
        if (!$isAdmin && !$isMedecin) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas creer de consultation.');
            return $this->redirectToRoute('app_consult_index', [], Response::HTTP_SEE_OTHER);
        }

        if ($form->isSubmitted() && $form->isValid()){
            $consultation->setDate(new \DateTime());
            $consultation->setMedecin($user);

            $entityManager->persist($consultation);
            $entityManager->flush();

            return $this->redirectToRoute('app_consult_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('consult/new.html.twig',[
            'consultation' => $consultation,
            'form' => $form
        ]);

     }
    #[Route('/{id}/del', name: 'app_consult_delete', methods: ['POST'])]
    public function delete(Request $request, Consultation $consultation, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$consultation->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($consultation);
            $entityManager->flush();
        }

    return $this->redirectToRoute('app_consult_index', [], Response::HTTP_SEE_OTHER);

    }
    #[Route('/consults/{id}/delete', name: 'app_consult_confirm_delete', methods: ['GET'])]
    public function confirmDelete(Consultation $consultation): Response
    {
        $user = $this->getUser();
        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $isMedecin = $this->isGranted('ROLE_MEDECIN');
        if (!$isAdmin && !$isMedecin) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas supprimmer la consulation.');
            return $this->redirectToRoute('consult_show', ['id' => $consultation->getId()], Response::HTTP_SEE_OTHER);
        }
        return $this->render('consult/confirm_delete.html.twig',[
            'consultation' => $consultation
        ]);

    }

    #[Route('/consults/{id}/edit', name: 'app_consult_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Consultation $consultation, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ConsultationType::class, $consultation);
        $form->handleRequest($request);

        $user = $this->getUser();
        $isAdmin = $this->isGranted('ROLE_ADMIN');
        $isMedecin = $this->isGranted('ROLE_MEDECIN');
        if (!$isAdmin && !$isMedecin) {
            $this->addFlash('danger', 'Accès refusé : Vous ne pouvez pas modifer la consultation.');
            return $this->redirectToRoute('consult_show', ['id' => $consultation->getId()], Response::HTTP_SEE_OTHER);
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_consult_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('consult/edit.html.twig', [
            'consultation' => $consultation,
            'form' => $form
        ]);
    }

}
