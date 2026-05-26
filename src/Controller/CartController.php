<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(CartHandler $cartHandler, ProductRepository $productRepository): Response
    {
        $cartItems = $cartHandler->getItems();
        $products = [];
        $total = 0;
        
        foreach ($cartItems as $productId => $quantity) {
            $product = $productRepository->find($productId);
            if ($product) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->getPrice() * $quantity
                ];
                $total += $product->getPrice() * $quantity;
            }
        }
        
        return $this->render('pages/cart.html.twig', [
            'items' => $products,
            'total' => $total
        ]);
    }
    
    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id, CartHandler $cartHandler): Response
    {
        $cartHandler->removeItem($id);
        $this->addFlash('success', 'Produit retiré du panier');
        return $this->redirectToRoute('app_cart');
    }
    
    #[Route('/cart/clear', name: 'app_cart_clear')]
    public function clear(CartHandler $cartHandler): Response
    {
        $cartHandler->clear();
        $this->addFlash('success', 'Panier vidé');
        return $this->redirectToRoute('app_cart');
    }
}