<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller {
    public function getMetaCollections() {
        return response()->json([
            'types' => Transaction::distinct()->pluck('type')->filter()->values(),
            'categories' => Transaction::distinct()->pluck('category')->filter()->values(),
            'businesses' => Transaction::distinct()->pluck('primary_business')->filter()->values(),
            'currencies' => Transaction::distinct()->pluck('currency')->filter()->values(),
        ]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'transaction_date' => 'required|date',
            'type' => 'required|string|max:255',
            'primary_business' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:10',
            'description' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $record = Transaction::create($validated);
        return response()->json(['success' => true, 'data' => $record], 201);
    }
}