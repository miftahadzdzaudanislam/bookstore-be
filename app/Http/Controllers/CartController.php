<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carts = Cart::with('book', 'user')->get();

        if (!$carts) {
            return response()->json([
                'success' => true,
                'message' => 'Resource Carts not found!',
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get All Carts',
            'data' => $carts
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }
        
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
            ], 422);
        }

        $book = Book::find($request->book_id);
        $total_price = $book->price * $request->quantity;

        if ($book->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stock not enough',
            ], 422);
        }

        $cart = Cart::create([
            'user_id' => $user->id,
            'book_id' => $request->book_id,
            'quantity' => $request->quantity,
            'total_price' => $total_price,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book added to cart successfully',
            'data' => $cart
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cart = Cart::find($id);

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Cart not found!',
            ], 404);
        }

        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart deleted successfully',
        ], 200);
    }

    public function myCarts() {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized!',
            ], 401);
        }

        $carts = Cart::with('book', 'user')
            ->where('user_id', $user->id)->get();

        if (!$carts) {
            return response()->json([
                'success' => true,
                'message' => 'Resource Carts not found!',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get Cart User!',
            'data' => $carts
        ], 200);
    }

    public function checkout(Request $request, $id) {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized!',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'bukti_payment' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
            ], 422);
        }

        $carts = Cart::with('book')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$carts) {
            return response()->json([
                'success' => true,
                'message' => 'Resource Carts not found!',
            ], 404);
        }

        $book = $carts->book;
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found!',
            ], 404);
        }

        if ($book->stock < $carts->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stock not enough',
            ], 422);
        }

        // reduce stock
        $book->stock -= $carts->quantity;
        $book->save();

        $total_price = $book->price * $carts->quantity;

        // store bukti payment
        $img = $request->file('bukti_payment');
        $path = $img->store('bukti_payment', 'public');

        $transaction = Transaction::create([
            'order_number' => 'ORD-'.strtoupper(uniqid()),
            'user_id' => $user->id,
            'book_id' => $book->id,
            'quantity' => $carts->quantity,
            'total_amount' => $total_price,
            'bukti_payment' => $path,
        ]);

        $carts->delete();

        return response()->json([
            'success' => true,
            'message' => 'Checkout Success!',
            'data' => $transaction
        ], 200);
    }
}
