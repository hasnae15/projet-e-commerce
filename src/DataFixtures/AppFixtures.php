<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Catégorie
        $electronics = new Category();
        $electronics->setName('Électronique');
        $electronics->setSlug('electronique');
        $electronics->setDescription('Produits électroniques');
        $manager->persist($electronics);

        // Produit 1
        $iphone = new Product();
        $iphone->setName('iPhone 15');
        $iphone->setSlug('iphone-15');
        $iphone->setDescription('Le tout nouveau iPhone 15');
        $iphone->setPrice(999.99);
        $iphone->setStock(50);
        $iphone->setCategory($electronics);
        $manager->persist($iphone);

        // Produit 2
        $macbook = new Product();
        $macbook->setName('MacBook Pro');
        $macbook->setSlug('macbook-pro');
        $macbook->setDescription('MacBook Pro puissant');
        $macbook->setPrice(1499.99);
        $macbook->setStock(30);
        $macbook->setCategory($electronics);
        $manager->persist($macbook);

        $manager->flush();
    }
}