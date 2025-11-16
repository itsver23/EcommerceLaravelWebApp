@extends('admin.maindesign')

@section('add_product')

    @if(session('product_message'))
        <div style="color:green; border-radius: 4px rounded; padding: 10px
            background-color: green; margin-bottom: 10px;">
                    {{ session('product_message') }}
        </div>

    @endif
    <div class="container-fluid" style="margin-left: 10px;">

        <form action="{{route('admin.postaddproduct')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="product_title" placeholder="Product Title!">
             <br> <br>
            <div style="margin-bottom: 15px;">
                <textarea name="product_description" placeholder="Enter product description"
                style="width: 250px; padding: 10px; border: 1px solid #ddd; border-radius: 4px;
                 box-sizing: border-box; min-height: 100px;"></textarea>
            </div>

            <input type="number" name="product_quantity" placeholder="Enter Product Quantity Here!">
             <br> <br>
            <input type="number" name="product_price" placeholder="Enter Product Price Here!">
             <br> <br>
            <input type="file" name="product_image">
            <br> <br>

            <select name="product_category">
                @foreach($categories as $category)
                <option value="{{$category->category}}">{{$category->category}}</option>
                @endforeach
            </select>
             <br> <br>
            <input type="submit" value="Add Product">
        </form>
    </div>

@endsection
