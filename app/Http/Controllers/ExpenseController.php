<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
{
    $expenses = Expense::where('user_id', auth()->id())
        ->orderByDesc('spent_at')
        ->get();
    $total = Expense::where('user_id', auth()->id())->sum('amount');

    return view('expenses.index', compact('expenses', 'total'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'category' => 'required|string|max:100',
        'amount' => 'required|numeric|min:0.01',
        'spent_at' => 'required|date',
    ]);

    $validated['user_id'] = auth()->id();
    Expense::create($validated);

    return redirect()->route('expenses.index');
}


    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index');
    }
}
