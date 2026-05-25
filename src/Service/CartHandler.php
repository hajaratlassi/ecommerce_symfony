<?php

namespace App\Service;

use App\Entity\Product;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private CartInterface $cartStrategy
    ) {
    }

    public function addProduct(Product $product): void
    {
        $this->cartStrategy->add($product);
    }

    public function getCart(): array
    {
        return $this->cartStrategy->getCart();
    }
}