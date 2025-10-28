<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>
    <h1>Add Product</h1>

    <form method="POST" action="{{ route('products.store') }}">
        @csrf

        <!-- Product Name -->
        <input 
            type="text" 
            name="name" 
            placeholder="Product Name" 
            value="{{ old('name') }}" 
            required
        >
        @error('name')
            <span style="color: red;">{{ $message }}</span>
        @enderror
        <br><br>

        <!-- Product Price -->
        <input 
            type="number" 
            name="price" 
            placeholder="Price" 
            value="{{ old('price') }}" 
            required
        >
        @error('price')
            <span style="color: red;">{{ $message }}</span>
        @enderror
        <br><br>
        <button type="submit">Save</button>
    </form>
      <h1>Products List (Loaded from: {{ $source }})</h1>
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
