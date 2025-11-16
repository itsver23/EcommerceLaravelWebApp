@extends('maindesign')

@section('viewcart_products')
<div style="max-width: 1000px; margin: 0 auto; padding: 0px;">
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
        <thead>
            <tr style="border-bottom: 1px solid #ddd;">
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Prices</th>
                <th style="padding: 30px; text-align: left; border-bottom: 1px solid #ddd;">Image</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Action</th>
            </tr>
        </thead>
        <tbody>

            @php
                $price = 0;
            @endphp

            @foreach($cart as $cart_product)
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 15px;">{{$cart_product->product->product_title}}</td>
                <td style="padding: 15px;">{{$cart_product->product->product_price}}</td>
                <td style="padding: 12px;">
                    <img style="width: 100px;" src="{{ asset('products/' . $cart_product->product->product_image) }}">
                </td>
                <td style="padding: 12px;"><a style="padding: 10px; background-color: red; color: white;"
                href="{{ route('removecartproducts' , $cart_product->id)}}">Remove</a></td>
                </tr>
                @php
                    $price=$price+$cart_product->product->product_price;
                @endphp
            @endforeach
            <tr style="border-bottom: 1px solid #ddd; background-color: rgb(255, 81, 0)">
                <td style="padding: 12px;">Total Price</td>
                <td style="padding: 12px;">₱{{$price}}</td>
                <td style="padding: 12px;">
                </td>
                <td style="padding: 12px;"></td>
            </tr>
        </tbody>
    </table>
    @if(session('confirm_order'))
        <div style="color:green; border-radius: 4px rounded; padding: 10px
            background-color: green; margin-bottom: 10px;">
                    {{ session('confirm_order') }}
        </div>

    @endif
    <form action="{{ route('confirm_order')}}" method="POST" style="margin-top: 20px;">
    @csrf
    <input type="text" name="receiver_address" id="" placeholder="Enter Address" required><br><br>
    <input type="text" name="receiver_phone" id="" placeholder="Enter Phone" required><br><br>
    <input class="btn btn-primary" type="submit" name="sumbit" value="Confirm Order"><br><br>
</form>
</div>
@endsection
