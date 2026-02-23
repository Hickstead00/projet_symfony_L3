<?php

namespace App\Controller;

use App\Repository\ItemMarcheNoirRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\ItemMarcheNoir;
use App\Form\ItemMarcheNoirType;
use App\Entity\StockMedecin;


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
    #[Route('/marche-noir/mes_articles',name:'marche_noir_mes_articles' )]
    public function mesArticles(ItemMarcheNoirRepository $item,Request $request): Response
    {
        $vendeur = $this->getUser()->getId();
        $articlesVendeur = $item -> findByVendeur($vendeur);

        return $this->render('marche_noir/mes_articles.html.twig',[
            'itemVendeurs' => $articlesVendeur,
        ]);
    }
    #[Route('/marche-noir/{id}/delete', name: 'item_marche_delete', methods: ['POST'])]
    public function delete(Request $request, ItemMarcheNoir $item, EntityManagerInterface $entityManager): Response
    {
        if ($item->getVendeur() !== $this->getUser()) {
            throw $this->createAccessDeniedException('ACCESS DENIED : Ce n\'est pas votre article.!');
        }
        if ($this->isCsrfTokenValid('delete'.$item->getId(), $request->request->get('_token')))
            {
                $entityManager->remove($item);
                $entityManager->flush();
                $this->addFlash('success', 'L\'aRTiclE @ éTé suPpri#ée');
    }
        return $this->redirectToRoute('marche_noir_mes_articles');
    }

    #[Route('/marche-noir/{id}/edit', name: 'item_marche_edit',methods: ['GET', 'POST'])]
    public function edit(Request $request, ItemMarcheNoir $item, EntityManagerInterface $entityManager): Response
    {
        if ($item->getVendeur() !== $this->getUser()) {
            throw $this->createAccessDeniedException('ACCESS DENIED : Ce n\'est pas votre article.');
        }
        $form = $this->createForm(ItemMarcheNoirType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('imageFile')->getData();

            if ($imageFile) {
               
                $item->setImageMimeType($imageFile->getMimeType());

                
                $imageContenuBinaire = file_get_contents($imageFile->getPathname());
                $item->setImageBlob($imageContenuBinaire);

                $item->setImageName(null);
            }

            $entityManager->persist($item);
            $entityManager->flush();

            return $this->redirectToRoute('marche_noir_mes_articles', ['item' => $item->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('marche_noir/edit.html.twig', [
            'item' => $item,
            'form' => $form,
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

    #[Route('/marche-noir/new', name: 'app_marche_noir_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $item = new ItemMarcheNoir();
        $form = $this->createForm(ItemMarcheNoirType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            
            $item->setVendeur($this->getUser());

            $imageFile = $form->get('imageFile')->getData();

            if ($imageFile) {
               
                $item->setImageMimeType($imageFile->getMimeType());

                
                $imageContenuBinaire = file_get_contents($imageFile->getPathname());
                $item->setImageBlob($imageContenuBinaire);
            }else {
                $item->setImageName('default_item.jpg'); 
            }

            $entityManager->persist($item);
            $entityManager->flush();

            return $this->redirectToRoute('marche_noir_shop', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('marche_noir/new.html.twig', [
            'item' => $item,
            'form' => $form,
        ]);
    }

    #[Route('/marche-noir/image/{id}', name: 'marche_noir_image', methods: ['GET'])]
    public function showImage(ItemMarcheNoir $item): Response
    {
        
        $blob = $item->getImageBlob();
        
        if (!$blob) {
            throw $this->createNotFoundException('Image introuvable dans la matrice.');
        }
        $imageContent = is_resource($blob) ? stream_get_contents($blob) : $blob;

        $response = new Response($imageContent);

        if ($item->getImageMimeType()) {
            $response->headers->set('Content-Type', $item->getImageMimeType());
        } else {
            $response->headers->set('Content-Type', 'image/jpeg');
        }
        return $response;
    }

    #[Route('/marche-noir/panier/valider', name: 'marche_noir_valider')]
    public function valider(Request $request, EntityManagerInterface $entityManager, ItemMarcheNoirRepository $itemRepository,): Response 
    {
        if($redirect = $this -> checkAccesMarche()) return $redirect;

        $session = $request -> getSession();
        $panier = $session -> get('panier', []);

        if(empty($panier)){
            $this->addFlash('error','Votre panier est vide.');
            return $this->redirectToRoute('marche_noir_panier');
        }

        $acheteur = $this -> getUser();
        $stock = $entityManager -> getRepository(StockMedecin::class);

        foreach ($panier as $itemId => $panierItem) {
            $item = $itemRepository->find((int) $itemId);

            $stockMedecin = $entityManager->getRepository(StockMedecin::class)->findOneBy([
                'medecin' => $this->getUser(),
                'item' => $item,
            ]);

            if ($stockMedecin) {
                $stockMedecin->incrementerStock($panierItem['quantite']);
            } else {
                $stockMedecin = new StockMedecin();
                $stockMedecin->setMedecin($this->getUser());
                $stockMedecin->setItem($item);
                $stockMedecin->setQuantite($panierItem['quantite']);
                $entityManager->persist($stockMedecin);
            }
        }

        $entityManager->flush();
        $session->remove('panier');

        $this->addFlash('success', 'AcHaT v@LiDé !');
        return $this->redirectToRoute('marche_noir_shop');
    }

    #[Route('/marche-noir/panier/incrementer/{id}', name: 'marche_noir_incrementer')]
    public function incrementer(int $id, Request $request): Response
    {
        $session = $request->getSession();
        $panier = $session->get('panier', []);

        if (isset($panier[(string) $id])) {
            $panier[(string) $id]['quantite']++;
        }

        $session->set('panier', $panier);
        return $this->redirectToRoute('marche_noir_panier');
    }

    #[Route('/marche-noir/panier/decrementer/{id}', name: 'marche_noir_decrementer')]
    public function decrementer(int $id, Request $request): Response
    {
        $session = $request->getSession();
        $panier = $session->get('panier', []);

        if (isset($panier[(string) $id])) {
            $panier[(string) $id]['quantite']--;

            if ($panier[(string) $id]['quantite'] <= 0) {
                unset($panier[(string) $id]);
            }
        }

        $session->set('panier', $panier);
        return $this->redirectToRoute('marche_noir_panier');
    }
}
    

