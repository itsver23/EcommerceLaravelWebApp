@extends('maindesign')
<base href="/public">

@section('product_details')
            <!-- Centered Wrapper -->
            <div style="display: flex; justify-content: center; padding: 0px;">
            <div style="width: 100%; max-width: 1000px;">

                <!-- Back Link -->
                <div style="padding: 20px;">
                <a href="{{ route('index') }}" style="display: inline-block; margin-bottom: 20px; color:#2a5885; text-decoration: none;">&larr; Back to Products</a>
                </div>

                <div style="margin-top: 0px; border: 1px solid #ddd; border-radius: 8px; padding: 30px; background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,0.05);">
                    @if(session('cart_message'))
                    <div style="color:green; border-radius: 4px rounded; padding: 110px
                        background-color: green; margin-bottom: 10px; ">
                                {{ session('cart_message') }}
                    </div>

                @endif
            <!-- Product Info -->
            <div style="background: white; box-shadow: 0 15px 8px rgba(0, 0, 0, 0.1);">
                <img src="{{ asset('products/' . $product->product_image) }}" alt="" style="width: 200; max-height: 300px;">
                </div>
            <h1 style="margin: 20px 0px 20px; color: #333;">{{ $product->product_title }}</h1>
            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                <span style="font-size: 24px; font-weight: bold; color: #2a5885;">₱{{ $product->product_price }}</span>
                <span style="margin-left: 15px; padding: 3px 8px; background: #4CAF50; color: white; border-radius: 4px; font-size: 14px;">In Stock</span>
            </div>

            <!-- Product Description -->
            <div style="margin-bottom: 30px;">
                <h2 style="margin: 0 0 10px; font-size: 18px; color: #333;">Description</h2>
                <p style="margin: 0; color: #555; line-height: 1.6;">{{ $product->product_description }}</p>
            </div>

            <!-- Add to Cart Button -->
            <a href="{{ route('add_to_cart', $product->id) }}"
            style="background: #2a5885; color: white; border: none; padding: 2px 5px; font-size: 15px; border-radius: 4px; cursor: pointer;">
                Add to Cart
                </a>

            </div>
            </div>
            </div>
@endsection
