<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/product/{id}', name: 'app_product_details')]
    public function details(int $id, ProductRepository $productRepository, CartHandler $cartHandler): Response
    {
        $product = $productRepository->find($id);
        
        if (!$product) {
            throw $this->createNotFoundException('Produit non trouvé');
        }
        
        return $this->render('pages/product_details.html', [
            'product' => $product,
            'cart' => $cartHandler->getItems(),
        ]);
    }
    
    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function addToCart(int $id, Request $request, CartHandler $cartHandler, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);
        
        if (!$product) {
            throw $this->createNotFoundException('Produit non trouvé');
        }
        
        $quantity = (int) $request->request->get('quantity', 1);
        $cartHandler->addItem($product->getId(), $quantity);
        
        $this->addFlash('success', 'Produit ajouté au panier !');
        return $this->redirectToRoute('app_product_details', ['id' => $product->getId()]);
    }
}