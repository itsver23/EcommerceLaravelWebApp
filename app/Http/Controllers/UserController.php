<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCart;
use App\Models\CartProduct;
use App\Models\Order;

class UserController extends Controller
{
    public function index(){
    if(Auth::check() && Auth::user()->user_type == "user"){
        return view('dashboard');
    }
    else if(Auth::user()->user_type == "admin"){
        return view('admin.dashboard');
    }
}

    public function home()
    {
    if (Auth::check()) {
        $count = ProductCart::where('user_id', Auth::id())->count();
    } else {
        $count = '';
    }

    $products = Product::latest()->take(2)->get();
    return view('index', compact('products', 'count'));
    }

    public function productDetails($id){
        if (Auth::check()) {
        $count = ProductCart::where('user_id', Auth::id())->count();
    } else {
        $count = '';
    }
    $product = Product::findOrFail($id);
    return view('product_details',compact('product','count'));
    }

    public function allProducts(){
        if (Auth::check()) {
        $count = ProductCart::where('user_id', Auth::id())->count();
    } else {
        $count = '';
    }
        $products = Product::all();
        return view('allproducts', compact('products','count'));
    }

    public function addToCart($id){
        $product = Product::findOrFail($id);
        $product_cart=new ProductCart();
        $product_cart->user_id=Auth::id();
        $product_cart->product_id=$product->id;

        $product_cart->save();
        return redirect()->back()->with('cart_message','Added to Cart!');
    }
    public function cartProducts()
        {
            if (Auth::check()) {
            $count = ProductCart::where('user_id', Auth::id())->count();
            $cart = ProductCart::where('user_id', Auth::id())->get();

        } else {
            $count = '';
        }
        return view('viewcartproducts',compact('count','cart'));
    }

    public function removeCartProducts($id){
        $cart_product = ProductCart::findOrFail($id); // <-- corrected spelling
        $cart_product->delete();
        return redirect()->back();
    }

    public function confirmOrder(Request $request){
        $cart_product_id=ProductCart::where('user_id',Auth::id())->get();
        $address=$request->receiver_address;
        $phone=$request->receiver_phone;
        foreach($cart_product_id as $cart_product){
            $order=New Order();
            $order->receiver_address=$address;
            $order->receiver_phone=$phone;
            $order->user_id=Auth::id();
            $order->product_id=$cart_product->product_id;
            $order->save();
        }
        $cart=ProductCart::where('user_id',Auth::id())->get();
        foreach($cart as $cart){
            $cart_id=ProductCart::find($cart->id);
            $cart->delete();
        }
        return redirect()->back()->with('confirm_order','Confirm Order');
    }

    public function myorders(){
        $orders=Order::where('user_id',Auth::id())->get();
        return view('viewmyorders',compact('orders'));
    }

}

