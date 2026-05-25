<?php

namespace App\Service;

use App\Entity\Product;

interface CartInterface
{
    public function add(Product $product): void;

    public function remove(int $productId): void;

    public function getCart(): array;

    public function clearCart(): void;
}