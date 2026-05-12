<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Product;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
       $products = [
            [
                'name' => 'Ноутбук Apple MacBook Air',
                'description' => '13.3" Retina, M1, 8GB RAM, 256GB SSD',
                'price' => 999.99
            ],
            [
                'name' => 'Смартфон Samsung Galaxy S23',
                'description' => '6.1" Dynamic AMOLED, 8GB RAM, 256GB',
                'price' => 799.99
            ],
            [
                'name' => 'Беспроводные наушники Sony WH-1000XM5',
                'description' => 'Шумоподавление, 30 часов работы',
                'price' => 349.99
            ],
            [
                'name' => 'Монитор Dell UltraSharp',
                'description' => '27" 4K USB-C Hub, IPS',
                'price' => 649.99
            ],
            [
                'name' => 'Клавиатура Logitech MX Keys',
                'description' => 'Беспроводная, подсветка',
                'price' => 99.99
            ],
            [
                'name' => 'Мышь Logitech MX Master 3S',
                'description' => 'Беспроводная, 8000 DPI',
                'price' => 89.99
            ],
            [
                'name' => 'Внешний SSD Samsung T7',
                'description' => '1TB, USB 3.2, до 1050 MB/s',
                'price' => 129.99
            ]
        ];

        foreach ($products as $item) {
            $product = new Product();
            $product->setName($item['name']);
            $product->setDescription($item['description']);
            $product->setPrice($item['price']);
            
            $manager->persist($product);
        }

        $manager->flush();
    }
}
