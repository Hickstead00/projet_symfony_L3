<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UserRepository;


final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(UserRepository $u): Response
    {
        $user = $this->getUser();
        $consultations = $user->getConsultationsMed();
        $patients = [];
        $patientAdmin = $u->findByRole('ROLE_PATIENT');
        foreach ($consultations as $c)
        {
            $patients[]=$c->getPatient();
        }
        $patientList= array_unique($patients);
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'patients'=>$patientList,
            'patientsAdmin'=>$patientAdmin,

        ]);
    }
}
