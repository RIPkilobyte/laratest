<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductProperty;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Настольный светильник Classic',
                'price' => 2500.00,
                'quantity' => 15,
                'properties' => [
                    'цвет плафона' => 'белый',
                    'цвет арматуры' => 'черный',
                    'бренд' => 'IKEA',
                ]
            ],
            [
                'name' => 'Настольный светильник Modern',
                'price' => 3200.00,
                'quantity' => 8,
                'properties' => [
                    'цвет плафона' => 'черный',
                    'цвет арматуры' => 'серебристый',
                    'бренд' => 'IKEA',
                ]
            ],
            [
                'name' => 'Настольный светильник Vintage',
                'price' => 4500.00,
                'quantity' => 12,
                'properties' => [
                    'цвет плафона' => 'бежевый',
                    'цвет арматуры' => 'бронзовый',
                    'бренд' => 'Philips',
                ]
            ],
            [
                'name' => 'Настольный светильник LED',
                'price' => 1800.00,
                'quantity' => 25,
                'properties' => [
                    'цвет плафона' => 'прозрачный',
                    'цвет арматуры' => 'белый',
                    'бренд' => 'Philips',
                ]
            ],
            [
                'name' => 'Настольный светильник Premium',
                'price' => 6500.00,
                'quantity' => 5,
                'properties' => [
                    'цвет плафона' => 'хрустальный',
                    'цвет арматуры' => 'золотой',
                    'бренд' => 'Artemide',
                ]
            ],
        ];

        foreach ($products as $productData) {
            $properties = $productData['properties'];
            unset($productData['properties']);

            $product = Product::create($productData);

            foreach ($properties as $propertyName => $propertyValue) {
                ProductProperty::create([
                    'product_id' => $product->id,
                    'property_name' => $propertyName,
                    'property_value' => $propertyValue,
                ]);
            }
        }
    }
}
