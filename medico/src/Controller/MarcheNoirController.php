<?php

namespace App\Controller;

use App\Repository\ItemMarcheNoirRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class MarcheNoirController extends AbstractController
{
    #[Route('/marche-noir/confirm', name: 'marche_noir_confirm')]
    public function confirm(): Response
    {
        if ($redirect = $this->checkAccesMarche()) return $redirect;

        return $this->render('marche_noir/confirm_access.html.twig');
    }

    #[Route('/marche-noir', name: 'marche_noir_shop')]
    public function shop(ItemMarcheNoirRepository $itemsRepository): Response
    {
        if ($redirect = $this->checkAccesMarche()) return $redirect;

        $items = $itemsRepository->findAllVisibles();

        return $this->render('marche_noir/shop.html.twig', [
            'items' => $items,
        ]);
    }

    private function checkAccesMarche(): ?Response
    {
        if (!$this->isGranted('ROLE_MEDECIN') && !$this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_home');
        }
        return null;
    }

}
