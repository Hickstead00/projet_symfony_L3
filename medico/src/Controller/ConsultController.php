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

        if (!$consultation) {
            throw $this->createNotFoundException('Consultation non trouvée !');
        }

        return $this->render('consult/show.html.twig', [
            'consultation' => $consultation,
        ]);
    }

     #[Route('/consults', name:'app_consult_index' ,methods: ['GET'])]
    public function index(ConsultationRepository $repository): Response
    {
        return $this -> render('consult/index.html.twig', [
            'consult' => $repository->findAll(),
        ]);
    }

    #[Route('/consults/new', name:'app_consult_new', methods: ['GET', 'POST'])]
     public function new(Request $request, EntityManagerInterface $entityManager): Response
     {
        $consultation = new Consultation();
        $form = $this->createForm(ConsultationType::class, $consultation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()){
            $consultation->setDate(new \DateTime());

            $entityManager->persist($consultation);
            $entityManager->flush();

            return $this->redirectToRoute('app_consult_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('consult/new.html.twig',[
            'consultation' => $consultation,
            'form' => $form
        ]);

     }



    
}
