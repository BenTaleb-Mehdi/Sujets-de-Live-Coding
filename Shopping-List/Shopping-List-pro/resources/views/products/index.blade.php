@extends('layouts.app')

@section('content')
<div>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label>Product name</label>
        <input type="text" name="product_name">

        <label>Product Quantity</label>
        <input type="text" name="quantity">

        <button type="submit">Add product</button>
    </form>

    <table border="1" style="width: 70%; margin-top:20px;">
        <tr>
            <th>Product Name</th>
            <th>Product Quantity</th>
            <th>Action</th>
        </tr>

        @foreach ($products as $product)
        <tr>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->quantity }}</td>
            <td>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</div>
@endsection
