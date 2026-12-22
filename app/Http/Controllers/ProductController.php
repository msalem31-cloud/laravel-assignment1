<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{

    private function products()
    {

        return [
            ['id' => 1, 'name' => 'هاتف سامسونج', 'price' => 120, 'category' => 'phones', 'description' => 'هاتف بشاشة كبيرة'],

            ['id' => 2, 'name' => 'سماعات', 'price' => 35, 'category' => 'accessories', 'description' => 'سماعات بلوتوث'],

            ['id' => 3, 'name' => 'لابتوب', 'price' => 450, 'category' => 'laptops', 'description' => 'لابتوب للدراسة'],

            ['id' => 4, 'name' => 'شاحن سريع', 'price' => 15, 'category' => 'accessories', 'description' => 'شاحن سريع'],

            ['id' => 5, 'name' => 'هاتف آيفون', 'price' => 300, 'category' => 'phones', 'description' => 'هاتف بكاميرا ممتازة'],
        ];
    }


    public function index()
    {

        $products = $this->products();

        return view('products.index', compact('products'));
    }


    public function show($id)
    {

        foreach ($this->products() as $product) {

            if ($product['id'] == $id) {

                return view('products.show', compact('product'));
            }
        }

        abort(404);
    }


    public function category($name)
    {

        $products = array_filter($this->products(), function ($product) use ($name) {

            return $product['category'] == $name;
        });

        return view('products.index', compact('products'));
    }
}
