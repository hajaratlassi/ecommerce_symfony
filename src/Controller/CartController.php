<?php

namespace App\Controller;

use App\Entity\Product;
use App\Service\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(
        CartHandler $cartHandler
    ): Response {

        $cart = $cartHandler->getCart();

        return $this->render('cart/index.html.twig', [
            'cart' => $cart,
        ]);
    }

    #[Route('/add-to-cart/{id}', name: 'app_add_to_cart')]
    public function addToCart(
        Product $product,
        CartHandler $cartHandler
    ): Response {

        $cartHandler->addProduct($product);

        return $this->redirectToRoute('app_cart');
    }
}