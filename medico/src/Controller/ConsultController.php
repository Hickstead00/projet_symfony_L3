<?php

namespace App\Controller;

use App\Repository\ConsultationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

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

     #[Route('/consults', methods: ['GET'])]
    public function index(ConsultationRepository $repository): Response
    {
        return $this -> render('consult/index.html.twig', [
            'consult' => $repository->findAll(),
        ]);
    }
    
}
