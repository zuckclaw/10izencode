<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager load the related product data
        $transactions = Transaction::with('products')->get();

        return response()->json([
            'status' => 'success',
            'data' => $transactions,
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
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:product,id',
            'purchase_quantity' => 'required|integer|min:1',
            'payment' => 'required|numeric|min:0',
            'transaction_date' => 'required|date_format:Y-m-d H:i:s',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $product = Product::find($request->product_id);
        $purchase_quantity = $request->purchase_quantity;

        // 2. Stock Check
        if ($product->quantity < $purchase_quantity) {
            return response()->json([
                'status' => 'error',
                'message' => 'Insufficient stock for this product. Available stock: ' . $product->quantity,
            ], 400);
        }

        // 3. Calculation
        $totalHarga = $product->price * $purchase_quantity;
        $kembalian = $request->price - $total;

        if ($kembalian < 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment failed. Paid amount is less than the total price.',
            ], 400);
        }

        // 4. Atomic Update (Transaction)
        try {
            DB::beginTransaction();

            // a. Create the transaction record
            $transaction = Transaction::create([
                'product_id' => $request->product_id,
                'purchase_quantity' => $purchase_quantity,
                'total' => $total,
                'payment' => $request->payment,
                'change' => $change,
                'transaction_date' => $request->transaction_date,
            ]);

            // b. Update product stock (reduce 'jumlah')
            $product->decrement('quantity', $purchase_quantity);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Transaction successful.',
                'data' => $transaction->load('products'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Transaction failed. '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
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
    public function destroy(Transaction $transaction)
    {
        //
    }
}
