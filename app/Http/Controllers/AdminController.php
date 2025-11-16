<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
class AdminController extends Controller
{
    public function addCategory()
    {
        return view('admin.addcategory');
    }

    public function postAddCategory(Request $request){

        $category=new Category();
        $category->category=$request->category;
        $category->save();
        return redirect()->back()->with('category_message','Category Added Successfully!');
    }

    public function viewCategory(){

        $categories=Category::all();
        return view('admin.viewcategory',compact('categories'));
    }

    public function deleteCategory($id){
        $category=Category::findOrFail($id);

        $category->delete();

        return redirect()->back()->with('deletecategory_message','Deleted Successfully!');
    }

    public function updateCategory($id){
        $category=Category::findOrFail($id);
        return view('admin.updatecategory',compact('category'));
    }

    public function postUpdateCategory(Request $request, $id){
        $category=Category::findOrFail($id);

        $category->category=$request->category;
        $category->save();
        return redirect()->back()->with('category_update_message','Category Update Successfully!');
    }

    public function addProduct(){
        $categories=Category::all();
        return view('admin.addproduct',compact('categories'));
    }

    public function postAddProduct(Request $request){
        $product = new Product();
        $product->product_title=$request->product_title;
        $product->product_description=$request->product_description;
        $product->product_quantity=$request->product_quantity;
        $product->product_price=$request->product_price;

        $image=$request->product_image;
        if($image){
            $imagename = time().'.'.$image->getClientOriginalExtension();

            $product->product_image=$imagename;
        }

        $product->product_category=$request->product_category;
        $product->save();

        if($image && $product->save()){
            $request->product_image->move('products',$imagename);
        }
        return redirect()->back()->with('product_message','Product Added Successfuly!');
    }

    public function viewProduct(){
        $products = Product::paginate(25);
        return view('admin.viewproduct', compact('products'));
    }

    public function deleteProduct($id){
        $product=Product::findOrFail($id);
        $image_path=public_path('products/'.$product->product_image);
        if(file_exists($image_path)){
            unlink($image_path);
        }
        $product->delete();

        return redirect()->back()->with('deleteproduct_message','Product Deleted Successfully!');
    }

    public function updateProduct(Request $request, $id) {
    $product = Product::findOrFail($id);
    $categories = Category::all();
    return view('admin.updateproduct', compact('product', 'categories'));
    }

    public function postUpdateProduct(Requst $request, $id){
        $product=Product::findOrFail($id);
        $product->product_title=$request->product_title;
        $product->product_description=$request->product_description;
        $product->product_quantity=$request->product_quantity;
        $product->product_price=$request->product_price;

        $image=$request->product_image;
        if($image){
            $imagename = time().'.'.$image->getClientOriginalExtension();

            $product->product_image=$imagename;
        }

        $product->product_category=$request->product_category;
        $product->save();

        if($image && $product->save()){
            $request->product_image->move('products',$imagename);
        }
        return redirect()->back()->with('product_message','Product Added Successfuly!');
    }

    public function searchProduct(Request $request){
        $searchTerm = trim($request->search);

        $products = Product::where('product_title', 'LIKE', "%{$searchTerm}%")
        ->orWhere('product_description', 'LIKE', "%{$searchTerm}%")
        ->paginate(25);

        if ($products->isEmpty()) {
        return redirect()->route('admin.viewproduct')->with('message', 'No products found. Showing all.');
        }

        return view('admin.viewproduct', compact('products'));
    }

    public function viewOrder(){
        $orders=Order::all();
        return view('admin.vieworders', compact('orders'));

    }

    public function changeStatus(Request $request, $id)
    {
    $order = Order::findOrFail($id);
    $order->status = $request->status;
    $order->save();

    return redirect()->back()->with('success', 'Order status updated!');
    }

    public function downloadPDF($id){
        $data=order::findOrFail($id);
        $pdf = Pdf::loadView('admin.invoice',compact('data'));
        return $pdf->download('invoice.pdf');
    }

}
