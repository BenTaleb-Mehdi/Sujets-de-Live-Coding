@extends('layouts.app')

@section('content')

<h1>Product List</h1>


<form action="{{ route('products.store') }}" method="post">
      @csrf
    <label for="">Product name</label>
    <input type="text" name="product_name">
    <label for="">Quantity</label>
    <input type="text" name="Quantity">
    <button type="submit">Add product</button>
</form>


<table border="1" style="width=70%">
    <tr>
        <th>Product name</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

   
        @foreach ($products as $product )
        <tr>  
                   <td>{{ $product->product_name }}</td>
                <td>{{ $product->Quantity }}</td>
                <td>
                    <form action="{{ route('products.destroy',$product->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
       

    </tr>
     @endforeach
</table>
@endsection