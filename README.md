# 🚀 Laravel CRUD with Redis Cache / Mysql (Combine)




### Explain 🧠 What is Redis?
- Redis (REmote DIctionary Server) is an in-memory data store — meaning:
- 👉 it keeps your data in RAM (not on disk) for extremely fast access.

##### It’s often used as:
```
A cache (to store temporary data)

A message broker (like for queues)

A session store (for logged-in users)

A database (for small, fast data sets)
```
### 🧩 Redis Summary

| ✅ **Pros** | ⚠️ **Cons** |
|-------------|-------------|
| ⚡ Lightning fast (RAM) | 💾 Data lost on crash (if not persisted) |
| 🧠 Reduces database load | 🧍‍♂️ Limited storage (RAM only) |
| 🧩 Supports multiple data types | 🚫 No complex queries |
| 🔁 Perfect for caching, queues, sessions | 📉 Must monitor memory usage |
| 🔌 Easy integration with Laravel | ⚙️ Setup persistence manually |


#### 🧱 Step 1: Create Laravel Project
```
composer create-project laravel/laravel redis-mysql-crud
cd redis-mysql-crud
```

### ⚙️ Step 2: Set Up Database

-  In .env:

```php
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=redis_crud
DB_USERNAME=root
DB_PASSWORD=

CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

```
- Run migration setup:
```
php artisan migrate
```

### 🧩 Step 3: Create Model + Migration

```
php artisan make:model Product -m
```

- Open database/migrations/xxxx_create_products_table.php:

```php
public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->decimal('price', 10, 2);
        $table->timestamps();
    });
}

```
- Run migration:
```
php artisan migrate
```


### 🧩 Step 4: Create Controller
```
php artisan make:controller ProductController
```

### 📜 Step 5: Add Routes

- routes/web.php

```php
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/store', [ProductController::class, 'store'])->name('products.store');
Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
Route::post('/update/{id}', [ProductController::class, 'update'])->name('products.update');
Route::get('/delete/{id}', [ProductController::class, 'destroy'])->name('products.destroy');


```
### 🧠 Step 6: Controller Logic (Redis + MySQL)

- app/Http/Controllers/ProductController.php:
```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class ProductController extends Controller
{
    public function index()
    {
        $cacheKey = 'products:all';

        // 1️⃣ Try to get from Redis
        $cachedProducts = Redis::get($cacheKey);

        if ($cachedProducts) {
            $products = json_decode($cachedProducts, true);
            $source = "Redis Cache 🧠";
        } else {
            // 2️⃣ Get from MySQL and cache it
            $products = Product::all()->toArray();
            Redis::set($cacheKey, json_encode($products));
            Redis::expire($cacheKey, 3600); // cache for 1 hour
            $source = "MySQL 💾";
        }

        return view('products.index', compact('products', 'source'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        Product::create($request->only(['name', 'price']));

        // Clear Redis cache (data changed)
        Redis::del('products:all');

        return redirect()->route('products.index');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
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

```

### 🧾 Step 7: Views

- Create folder resources/views/products/

##### index.blade.php

```php
<!DOCTYPE html>
<html>
<head>
    <title>Products - Redis + MySQL</title>
</head>
<body>
    <h1>Products List (Loaded from: {{ $source }})</h1>
    <a href="{{ route('products.create') }}">Add Product</a>
    <table border="1" cellpadding="5">
        <tr><th>ID</th><th>Name</th><th>Price</th><th>Actions</th></tr>
        @foreach ($products as $p)
            <tr>
                <td>{{ $p['id'] }}</td>
                <td>{{ $p['name'] }}</td>
                <td>{{ $p['price'] }}</td>
                <td>
                    <a href="{{ route('products.edit', $p['id']) }}">Edit</a>
                    <a href="{{ route('products.destroy', $p['id']) }}">Delete</a>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
```

##### create.blade.php
```php
<!DOCTYPE html>
<html>
<head><title>Add Product</title></head>
<body>
    <h1>Add Product</h1>
    <form method="POST" action="{{ route('products.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Product Name" required><br>
        <input type="number" name="price" placeholder="Price" required><br>
        <button type="submit">Save</button>
    </form>
</body>
</html>
```
##### edit.blade.php
```php

<!DOCTYPE html>
<html>
<head><title>Edit Product</title></head>
<body>
    <h1>Edit Product</h1>
    <form method="POST" action="{{ route('products.update', $product->id) }}">
        @csrf
        <input type="text" name="name" value="{{ $product->name }}" required><br>
        <input type="number" name="price" value="{{ $product->price }}" required><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>

```

##### ✅ Step 8: Run Everything

- Start Redis:

- redis-server

- Start Laravel:

- php artisan serve

```
Visit 👉 http://127.0.0.1:8000

```

## 🧱 Redis Setup
##### 🧩 Step 1: Download Redis for Windows

- Go to this link 👇
```
👉 https://github.com/microsoftarchive/redis/releases
```

- Download the latest file (for example):

- Redis-x64-3.2.100.zip

##### 🧩 Step 2: Extract the ZIP

- Extract it anywhere, e.g.
```
C:\Redis
```

- You’ll see files like:
```
redis-server.exe
redis-cli.exe
redis.windows.conf
```
##### 🧩 Step 3: Start Redis Server

- Open Command Prompt (as Administrator)
- Navigate to Redis folder:
```
cd C:\Redis
```

- Then start Redis:

- redis-server.exe

```
✅ You’ll see logs like:

[3248] 28 Oct 12:12:00 # Server started, Redis version 3.2.100
[3248] 28 Oct 12:12:00 * The server is now ready to accept connections on port 6379
```

- Now Redis is running on:
```
127.0.0.1:6379
```

- Keep this window open while working.


### Class not Found 'Redis' Error Solution 

- Install Redis Client for Laravel

###### Laravel can use two types of Redis clients:

- PHP extension (phpredis)

- Predis package (pure PHP)

##### If phpredis is not working, install Predis instead:
```
composer require predis/predis
```

- Then, open .env file and set:
```
REDIS_CLIENT=predis
```
##### To stop Redis Follow Path C:/Redis
- open cmd with Admin
- start command 
```
C:\Redis>redis-server.exe
```
- stop command CTRL + C