<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use App\Models\StockItem;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = json_decode(file_get_contents(__DIR__.'/data/categories.json'), true);

        foreach ($categories as $data) {
            $category = Category::firstOrCreate(['name' => $data['name']]);

            foreach ($data['subcategories'] as $name) {
                Subcategory::firstOrCreate([
                    'category_id' => $category->id,
                    'name' => $name,
                ]);
            }
        }

        foreach (json_decode(file_get_contents(__DIR__.'/data/sizes.json'), true) as $value) {
            Size::firstOrCreate(['value' => $value]);
        }

        $products = json_decode(file_get_contents(__DIR__.'/data/products.json'), true);

        foreach ($products as $data) {
            $category = Category::where('name', $data['category'])->firstOrFail();
            $subcategory = Subcategory::where('category_id', $category->id)
                ->where('name', $data['subcategory'])
                ->firstOrFail();

            $product = Product::updateOrCreate(
                [
                    'name' => $data['name'],
                    'manufacturer' => $data['manufacturer'],
                ],
                [
                    'category_id' => $category->id,
                    'subcategory_id' => $subcategory->id,
                    'image' => $data['image'],
                    'description' => $data['description'],
                    'composition' => $data['composition'],
                    'price' => $data['price'],
                ]
            );

            foreach ($data['stock'] as $stock) {
                $size = Size::where('value', $stock['size'])->firstOrFail();

                StockItem::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'size_id' => $size->id,
                    ],
                    ['quantity' => $stock['quantity']]
                );
            }
        }
    }
}
