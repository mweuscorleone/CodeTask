<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   $electronics = fake()->randomElement(['Hp laptop','Sean Piano Subwoofer','Dell laptop','lenovo laptop','Hicense Tv','Haier Tv','LG Tv','Bulb']);
        $foods = fake()->randomElement(['Rice','Bread','Birian','Pilau','Pizza','Hotdog','Soup']);
        $drinks = fake()->randomElement(['Soda','Beer','Water','Tea','Milk','Coffee','Juice']);
        $clothes = fake()->randomElement(['T-shirt','Blouse','Trouser','Pullover','Gown','Skirt','Bikin','Socks']);
        $productType = fake()->randomElement(['electronics','foods','drinks','clothes']);

        return [
            'name' => $productType == 'electronics' ? $electronics :
             ( $productType == 'foods' ? $foods : 
             ( $productType == 'drinks' ? $drinks : $clothes)),
             'product_type' =>$productType,
             'price' => fake()->numberBetween(100, 10000),
             'balance' => fake()->numberBetween(1, 300)
             
            
        ];
    }
}
