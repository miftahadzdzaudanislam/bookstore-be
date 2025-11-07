<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::with('book', 'user')->get();

        if (!$transactions) {
            return response()->json([
                'success' => true,
                'message' => 'Resource Transaction not found!',
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get All Transactions',
            'data' => $transactions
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
            'bukti_payment' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
            ], 422);
        }

        $book = Book::find($request->book_id);
        $total_amount = $book->price * $request->quantity;

        if ($book->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stock not enough',
            ], 422);
        }

        $book->stock -= $request->quantity;
        $book->save();

        $img = $request->file('bukti_payment');
        $img->store('bukti_payment', 'public');

        $transaction = Transaction::create([
            'order_number' => 'ORD-'.strtoupper(uniqid()),
            'user_id' => $user->id,
            'book_id' => $request->book_id,
            'bukti_payment' => $img->hashName(),
            'total_amount' => $total_amount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaction successfully',
            'data' => $transaction
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found!',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get Detail transaction',
            'data' => $transaction
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found!',
            ], 404);
        }

        $book = Book::find($transaction->book_id);
        $quantity = $transaction->total_amount / $book->price;

        $book->stock += $quantity;
        $book->save();

        if ($transaction->bukti_payment) {
            Storage::disk('public')->delete('bukti_payment/' . $transaction->bukti_payment);
        }

        $transaction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaction deleted successfully',
        ], 200);
    }

    public function myTransactions() {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized!',
            ], 401);
        }

        $transaction = Transaction::with('book', 'user')
            ->where('user_id', $user->id)->get();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction Not Found!',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get Transaction User!',
            'data' => $transaction
        ], 200);
    }
}
