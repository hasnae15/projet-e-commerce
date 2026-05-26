<?php

namespace App\Cart;

class CartHandler
{
    private CartInterface $cartStrategy;

    public function __construct(CartInterface $cartStrategy)
    {
        $this->cartStrategy = $cartStrategy;
    }

    public function addItem(int $productId, int $quantity = 1): void
    {
        $this->cartStrategy->addItem($productId, $quantity);
    }

    public function removeItem(int $productId): void
    {
        $this->cartStrategy->removeItem($productId);
    }

    public function getItems(): array
    {
        return $this->cartStrategy->getItems();
    }

    public function clear(): void
    {
        $this->cartStrategy->clear();
    }

    public function getTotal(): float
    {
        return $this->cartStrategy->getTotal();
    }
}