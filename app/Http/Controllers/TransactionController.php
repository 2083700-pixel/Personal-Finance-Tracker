<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Transactions;

class TransactionController extends Controller
{
    public function addTransaction(Request $request) {
        $type = $request->input('type');
        $amount = $request->input('amount');
        $category = $request->input('category');
        $description = $request->input('description');
        $date = $request->input('date');

        if (!$amount || !$category || !$date) {
            return response()->json(['resposne' => "error", 'message' => "Don't leave the fields empty."]);
        }
           
        $transaction = new Transactions();
        $transaction->type = $type;
        $transaction->amount = $amount;
        $transaction->category = $category;
        $transaction->description = $description ?? '';
        $transaction->date = $date;
        $transaction->save();

        return response()->json(['response' => 'success', 'message' => 'Transaction added successfully']);
    }

    public function fetchTransactions(Request $request) {
        $filter = $request->input('filter');

        if ($filter == "Income") {
            $transactions = Transactions::where('type', 'income')->orderBy('transaction_id', 'desc')->get();
        }
        else if ($filter == "Expense") {
            $transactions = Transactions::where('type', 'expense')->orderBy('transaction_id', 'desc')->get();
        }
        else {
            $transactions = Transactions::orderBy('transaction_id', 'desc')->get();
        }

        $income = Transactions::where('type', '=', 'income')->get();
        $totalIncome = $income->sum('amount');

        $expense = Transactions::where('type', '=', 'expense')->get();
        $totalExpense = $expense->sum('amount');

        $balance = $totalIncome - $totalExpense;

        $spendingByCategory = Transactions::select('category')
            ->where('type', '=', 'expense')
            ->selectRaw('SUM(amount) as total_amount')
            ->groupBy('category')
            ->get();

        $spendingByCategoryPercentage = $spendingByCategory->map(function ($item) use ($totalExpense) {
            if ($totalExpense == 0) {
                $percentage = 0;
            } else {
                $percentage = round(($item->total_amount / $totalExpense) * 100, 2);
            }

            return [
                'category' => $item->category,
                'total_amount' => $item->total_amount,
                'percentage' => $percentage
            ];
        });

        $monthlyOverview = Transactions::selectRaw("DATE_FORMAT(date, '%Y-%m') as month")
            ->selectRaw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as total_income")
            ->selectRaw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as total_expense")
            ->groupBy('month')
            ->orderBy('month')
            ->get();


        return response()->json([
            'response' => 'success', 
            'transactions' => $transactions, 
            'totalIncome' => $totalIncome, 
            'totalExpense' => $totalExpense, 
            'balance' => $balance,
            'spendingByCategory' => $spendingByCategoryPercentage,
            'monthlyOverview' => $monthlyOverview
        ]);
    }

    public function getTransactionDetails(Request $request) {
        $transaction_id = $request->input('transaction_id');

        $transaction = Transactions::where('transaction_id', '=', $transaction_id)->get();

        return response()->json(['response' => 'success', 'transactions' => $transaction]);
    }

    public function editTransaction(Request $request) {
        $transaction_id = $request->input('transaction_id');
        $type = $request->input('type');
        $amount = $request->input('amount');
        $category = $request->input('category');
        $description = $request->input('description');
        $date = $request->input('date');

        if (!$amount || !$category || !$date) {
            return response()->json(['resposne' => "error", 'message' => "Don't leave the fields empty."]);
        }
           
        $transaction = Transactions::where('transaction_id', '=', $transaction_id)->first();

        if ($transaction) {
            $transaction->type = $type;
            $transaction->amount = $amount;
            $transaction->category = $category;
            $transaction->description = $description ?? '';
            $transaction->date = $date;
            $transaction->save();
        }

        return response()->json(['response' => 'success', 'message' => 'Transaction updated successfully']);
    }

    public function deleteTransaction(Request $request) {
        $transaction_id = $request->input('transactionId');
        
        $transaction = Transactions::find($transaction_id);
        $transaction->delete();

        return response()->json(['response' => 'success', 'message' => 'Transaction deleted successfully']);
    }
}
