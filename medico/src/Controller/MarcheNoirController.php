<?php

namespace App\Controller;

use App\Repository\ItemMarcheNoirRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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
    public function shop(ItemMarcheNoirRepository $itemsRepository, Request $request): Response
    {
        if ($redirect = $this->checkAccesMarche()) return $redirect;

        $items = $itemsRepository->findAllVisibles();
        $panier = $request->getSession()->get('panier', []);
        $nbArticles = array_sum(array_column($panier, 'quantite'));

        return $this->render('marche_noir/shop.html.twig', [
            'items' => $items,
            'panier_nombre_articles' => $nbArticles,
        ]);
    }

    #[Route('/marche-noir/panier', name: 'marche_noir_panier')]
    public function panier(Request $request): Response
    {
        if ($redirect = $this->checkAccesMarche()) return $redirect;

        $panier = $request->getSession()->get('panier', []);

        $total = 0;
        $nbArticles = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
            $nbArticles += $item['quantite'];
        }

        return $this->render('marche_noir/panier.html.twig', [
            'panier' => $panier,
            'total' => $total,
            'nombre_articles' => $nbArticles,
        ]);
    }

    #[Route('/marche-noir/panier/ajouter/{id}', name: 'marche_noir_ajouter')]
    public function ajouterAuPanier(int $id, ItemMarcheNoirRepository $itemRepository, Request $request): Response
    {
        if ($redirect = $this->checkAccesMarche()) return $redirect;

        $item = $itemRepository->find($id);
        if (!$item) {
            return $this->redirectToRoute('marche_noir_shop');
        }

        $session = $request->getSession();
        $panier = $session->get('panier', []);

        $idStr = (string) $id;

        if (isset($panier[$idStr])) {
            $panier[$idStr]['quantite']++;
        } else {
            $panier[$idStr] = [
                'nom' => $item->getNom(),
                'prix' => $item->getPrix(),
                'quantite' => 1,
                'imageName' => $item->getImageName(),
            ];
        }

        $session->set('panier', $panier);

        return $this->redirectToRoute('marche_noir_shop');
    }

    #[Route('/marche-noir/panier/retirer/{id}', name: 'marche_noir_retirer')]
    public function retirer(int $id, Request $request): Response
    {
        if ($redirect = $this->checkAccesMarche()) return $redirect;

        $session = $request->getSession();
        $panier = $session->get('panier', []);

        unset($panier[(string) $id]);

        $session->set('panier', $panier);

        return $this->redirectToRoute('marche_noir_panier');
    }

    #[Route('/marche-noir/panier/vider', name: 'marche_noir_vider')]
    public function vider(Request $request): Response
    {
        if ($redirect = $this->checkAccesMarche()) return $redirect;

        $request->getSession()->remove('panier');

        return $this->redirectToRoute('marche_noir_panier');
    }

    private function checkAccesMarche(): ?Response
    {
        if (!$this->isGranted('ROLE_MEDECIN') && !$this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_home');
        }
        return null;
    }

}
