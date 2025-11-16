@extends('admin.maindesign')

@section('view_category')

@if(session('deletecategory_message'))
    <div style="color:green; border-radius: 4px rounded; padding: 10px
            background-color: green; margin-bottom: 10px;">
        {{session('deletecategory_message')}}
    </div>
@endif

@if(session('deleteproduct_message'))
    <div style="color:green; border-radius: 4px rounded; padding: 10px
            background-color: green; margin-bottom: 10px;">
        {{session('deleteproduct_message')}}
    </div>
@endif

<div class="list-inline-item">
    <form action="{{ route('admin.searchproduct') }}" method="POST" style="display:inline-block;">
        @csrf
        <div class="form-group">
            <input type="text" name="search" placeholder="What are you searching?">
            <button type="submit" class="submit">Search</button>
        </div>
    </form>
</div>


<table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd">Product Name</th>
            <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd">Product Description</th>
            <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd">Product Quantity</th>
            <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd">Product Price</th>
            <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd">Product Image</th>
            <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd">Product Category</th>
            <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr style="border-bottom: 1px solid #ddd">
            <td style="padding: 12px;">{{$product->product_title}}</td>
            <td style="padding: 12px;">{{Str::limit($product->product_description,50,'.....')}}</td>
            <td style="padding: 12px;">{{$product->product_quantity}}</td>
            <td style="padding: 12px;">{{$product->product_price}}</td>
            <td style="padding: 12px;">
                <img style="width: 150px;" src="{{asset('products/'.$product->product_image)}}">
            </td>

            <td style="padding: 12px;">{{$product->product_category}}</td>
            <td style="padding: 12px;">
                <a href="{{route('admin.deleteproduct',$product->id)}}" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        @endforeach

        {{$products->links()}}
    </tbody>
</table>

@endsection
