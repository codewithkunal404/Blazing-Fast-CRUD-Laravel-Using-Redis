<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
class ProductController extends Controller
{



    public function show()
    {
        $cacheKey = 'products:all';
        $cachedProducts = Redis::get($cacheKey);
        if ($cachedProducts) {
            $source = "Redis Cache 🧠";
            $products = json_decode($cachedProducts, true);
        } else {
            $products = Product::all()->toArray();
            Redis::set($cacheKey, json_encode($products));
            Redis::expire($cacheKey, 3600); // cache for 1 hour
            $source = "MySQL 💾";
        }
        return view('index', compact('products', 'source'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => "required",
            "price" => "required"
        ]);
        Product::create($request->only(['name', 'price']));
        Redis::del('products:all');
        return redirect()->route('products.index');

    }

    public function edit($id){
        $product=Product::findOrFail($id);
        return view('edit',compact('product'));
    }
       public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->only(['name', 'price']));

        // Clear Redis cache
        Redis::del('products:all');

        return redirect()->route('products.index');
    }
      public function destroy($id)
    {
        Product::destroy($id);
        Redis::del('products:all');

        return redirect()->route('products.index');
    }
}
