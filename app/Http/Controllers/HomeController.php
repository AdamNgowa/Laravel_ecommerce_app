<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

use App\Models\User;

use App\Models\Cart;

use App\Models\Order;

use Illuminate\Support\Facades\Auth;

use Session;

use Stripe;



class HomeController extends Controller
{
    public function index()
    {   
        // Count the number of users with usertype 'user'
        $user = User::where('usertype','user')->get()->count();

        // Count the total number of products
        $product = Product::all()->count();

        // Count the total number of orders
        $order = Order::all()->count();

        // Count the number of orders with status 'delivered'
        $delivered = Order::where('status','delivered')->get()->count();

        // Pass the counts to the 'admin.index' view
        return view('admin.index',compact('user','product','order','delivered'));
    }
    public function home()
    {   
        $product = Product::all();

     if(Auth::id()) {
        $user = Auth::user();
        $userid = $user->id;
        $count = Cart::where('user_id', $userid)->count();
      }else {
          $count = 0; // Default count if user is not authenticated
    }
        
        return view('home.index',compact('product', 'count'));
    }

    public function login_home()
    {   
        $product = Product::all();

       if(Auth::id()) {
        $user = Auth::user();
        $userid = $user->id;
        $count = Cart::where('user_id', $userid)->count();
       }else {
        $count = 0; // Default count if user is not authenticated
      }
       
        return view('home.index',compact('product','count'));
    }

    public function product_details($id)
    {
        $data = Product::find($id);

        if(Auth::id()) {
        $user = Auth::user();
        $userid = $user->id;
        $count = Cart::where('user_id', $userid)->count();
       }else {
        $count = 0; // Default count if user is not authenticated
      }
        return view('home.product_details', compact('data','count'));
    }
    
    public function add_cart($id) {
        $product_id = $id;

        $user = Auth::user();

        $user_id = $user->id;

        

        $data = new Cart;

        $data->user_id = $user_id;

        $data->product_id = $product_id;
        
        $data->save();

        flash()->success('Product Added To Cart Successfully!');

        return redirect()->back();
    }

    public function mycart() {

        if(Auth::id()) {
            $user = Auth::user();
            $userid = $user->id;
            $count = Cart::where('user_id', $userid)->count();
            $cart = Cart::where('user_id',$userid)->get();
            
        }
        return view('home.mycart', compact('count', 'cart'));
    }

    public function cart_delete($id) { 
        $data = Cart::find($id);
        if($data) {
            $data->delete();
            flash()->success('Product Removed From Cart Successfully!');
        } else {
            flash()->error('Product Not Found in Cart!');
        }
        
        return redirect()->back();
    }

    public function confirm_order(Request $request) {

        $name = $request->name;
        $phone = $request->phone;
        $address = $request->address;

        $userid = Auth::user()->id;

        $cart = Cart::where('user_id', $userid)->get();

        foreach($cart as $carts) {
            $order = new Order;
            $order->name = $name;
            $order->rec_address = $address;
            $order->phone= $phone;
            $order->user_id = $userid;
            $order->product_id = $carts->product_id;
            $order->save();
            flash()->success('Order Confirmed Successfully!');

            
        }

        $cart_remove = Cart::where('user_id',$userid)->get();
        foreach($cart_remove as $remove) {
            $data = Cart::find($remove->id);
            $data->delete(); 
        }

        return redirect()->back();
    }

    public function shop(){
        // Retrieve all products from the database
        $product = Product::all();

        // Check if the user is authenticated
        if(Auth::id()) {
            // Get the currently authenticated user
            $user = Auth::user();
            // Get the user's ID
            $userid = $user->id;
            // Count the number of items in the user's cart
            $count = Cart::where('user_id', $userid)->count();
        } else {
            // Default count if user is not authenticated
            $count = 0;
        }
        // Return the 'home.index' view with products and cart count
        return view('home.shop',compact('product','count'));
    }

    public function whyus(){
        if(Auth::id()) {
            // Get the currently authenticated user
            $user = Auth::user();
            // Get the user's ID
            $userid = $user->id;
            // Count the number of items in the user's cart
            $count = Cart::where('user_id', $userid)->count();
        } else {
            // Default count if user is not authenticated
            $count = 0;
        }
        // Return the 'home.index' view with products and cart count
        return view('home.whyus',compact('count'));
        
    }

    public function contactpage(){
        if(Auth::id()) {
            // Get the currently authenticated user
            $user = Auth::user();
            // Get the user's ID
            $userid = $user->id;
            // Count the number of items in the user's cart
            $count = Cart::where('user_id', $userid)->count();
        } else {
            // Default count if user is not authenticated
            $count = 0;
        }
        // Return the 'home.index' view with products and cart count
        return view('home.contactpage',compact('count'));
        
    }
    

    public function myorders(){
        if(Auth::id()) {
        $user = Auth::user();
        $userid = $user->id;
        $count = Cart::where('user_id', $userid)->count();
      }else {
          $count = 0; // Default count if user is not authenticated
    }

        $order = Order::where('user_id', $userid)->get();

        return view('home.order',compact('count','order'));
    }

    public function stripe($value) {
        return view('home.stripe',compact('value'));
    }

    public function stripePost(Request $request,$value) {
        Stripe\Stripe::setAPIKey(env('STRIPE_SECRET'));

        // Hardcode amount to $100 (10000 cents) to avoid Stripe error
        $amount = $value * 100; // $100 in cents

        Stripe\Charge::create([
            "amount" => $amount,
            "currency" => "usd",
            "source" => $request->stripeToken,
            "description" => "Payment for Order"
        ]);

        //Changing payment status to paid
        
        $name = Auth::user()->name;
        $phone = Auth::user()->phone;
        $address = Auth::user()->address;

        $userid = Auth::user()->id;

        $cart = Cart::where('user_id', $userid)->get();

        foreach($cart as $carts) {
            $order = new Order;
            $order->name = $name;
            $order->rec_address = $address;
            $order->phone= $phone;
            $order->user_id = $userid;
            $order->product_id = $carts->product_id;
            $order->payment_status = 'paid'; // Set payment status to paid
            $order->save();
            

            
        }

        $cart_remove = Cart::where('user_id',$userid)->get();
        foreach($cart_remove as $remove) {
            $data = Cart::find($remove->id);
            $data->delete(); 
        }
        flash()->success('Payment Successful! Order Confirmed Successfully!');

        return redirect('mycart');
    }

   

    

}






