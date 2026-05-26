<?php

namespace App\Cart;

use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private const SESSION_KEY = 'cart';
    private $session;

    public function __construct(RequestStack $requestStack)
    {
        $this->session = $requestStack->getSession();
    }

    public function addItem(int $productId, int $quantity = 1): void
    {
        $cart = $this->session->get(self::SESSION_KEY, []);
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        $this->session->set(self::SESSION_KEY, $cart);
    }

    public function removeItem(int $productId): void
    {
        $cart = $this->session->get(self::SESSION_KEY, []);
        unset($cart[$productId]);
        $this->session->set(self::SESSION_KEY, $cart);
    }

    public function getItems(): array
    {
        return $this->session->get(self::SESSION_KEY, []);
    }

    public function clear(): void
    {
        $this->session->remove(self::SESSION_KEY);
    }

    public function getTotal(): float
    {
        return array_sum($this->getItems());
    }
}