<?php

namespace App\Cart;

class ApiCart implements CartInterface
{
    public function addItem(int $productId, int $quantity = 1): void
    {
        dd("Simulation API - ajout produit $productId x $quantity");
    }

    public function removeItem(int $productId): void
    {
        dd("Simulation API - suppression produit $productId");
    }

    public function getItems(): array
    {
        dd("Simulation API - récupération panier");
        return [];
    }

    public function clear(): void
    {
        dd("Simulation API - vidage panier");
    }

    public function getTotal(): float
    {
        dd("Simulation API - calcul total");
        return 0.0;
    }
}