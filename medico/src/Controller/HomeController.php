<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\Request;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(UserRepository $u, Request $request): Response
    {
        $user = $this->getUser();
        $q = $request->query->get('q');
        $patients = [];
        $allUsers = [];

        if ($this->isGranted('ROLE_ADMIN')) {
            $allUsers = $u->searchAllUsers($q);
        } else {
            $consultations = $user->getConsultationsMed();

            foreach ($consultations as $c) {
                $p = $c->getPatient();

                if ($q) {
                    $match = stripos($p->getNom(), $q) !== false || stripos($p->getPrenom(), $q) !== false || stripos($p->getSsn(), $q) !== false;
                    if (!$match) continue;
                }

                $patients[] = $p;
            }

            $patients = array_unique($patients);
        }

        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'patients' => $patients,
            'patientsAdmin' => $allUsers,
        ]);
    }
}