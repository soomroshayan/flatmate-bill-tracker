<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $month = $request->input('month', now()->format('Y-m'));

        $allMonthExpenses = Expense::with('user')
            ->whereYear('expense_date', substr($month, 0, 4))
            ->whereMonth('expense_date', substr($month, 5, 2))
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->get();

        // Flatmate sees only their own bills to manage; Admin (House Lead) sees all bills (read-only on others')
        $myExpenses = $user->isAdmin()
            ? $allMonthExpenses
            : $allMonthExpenses->where('user_id', $user->id)->values();

        $flatmates = User::where('role', 'flatmate')->orderBy('id')->get();
        $flatmateCount = max($flatmates->count(), 1);

        $totalSpend = (float) $allMonthExpenses->sum('amount');
        $fairSharePerPerson = round($totalSpend / $flatmateCount, 2);

        $paidByFlatmate = [];
        $balances = [];

        foreach ($flatmates as $mate) {
            $paid = (float) $allMonthExpenses->where('user_id', $mate->id)->sum('amount');
            $net = round($paid - $fairSharePerPerson, 2); // + means owed money, - means owes money

            $paidByFlatmate[] = [
                'id' => $mate->id,
                'name' => $mate->name,
                'paid' => $paid,
                'share' => $fairSharePerPerson,
                'net' => $net,
            ];

            $balances[] = [
                'id' => $mate->id,
                'name' => $mate->name,
                'net' => $net,
            ];
        }

        // Compute who owes whom (greedy settlement with visible formula)
        $debtors = array_values(array_filter($balances, fn($b) => $b['net'] < 0));
        $creditors = array_values(array_filter($balances, fn($b) => $b['net'] > 0));

        usort($debtors, fn($a, $b) => $a['net'] <=> $b['net']); // most negative first
        usort($creditors, fn($a, $b) => $b['net'] <=> $a['net']); // largest positive first

        $settlements = [];
        $i = 0;
        $j = 0;

        while ($i < count($debtors) && $j < count($creditors)) {
            $oweAmount = abs($debtors[$i]['net']);
            $receiveAmount = $creditors[$j]['net'];
            $transfer = round(min($oweAmount, $receiveAmount), 2);

            if ($transfer > 0) {
                $settlements[] = [
                    'from' => $debtors[$i]['name'],
                    'to' => $creditors[$j]['name'],
                    'amount' => $transfer,
                ];
            }

            $debtors[$i]['net'] = round($debtors[$i]['net'] + $transfer, 2);
            $creditors[$j]['net'] = round($creditors[$j]['net'] - $transfer, 2);

            if (abs($debtors[$i]['net']) < 0.01) {
                $i++;
            }
            if (abs($creditors[$j]['net']) < 0.01) {
                $j++;
            }
        }

        $categoryTotals = $allMonthExpenses
            ->groupBy('category')
            ->map(fn($group) => round((float) $group->sum('amount'), 2));

        return view('dashboard', compact(
            'user',
            'month',
            'myExpenses',
            'allMonthExpenses',
            'flatmates',
            'flatmateCount',
            'totalSpend',
            'fairSharePerPerson',
            'paidByFlatmate',
            'settlements',
            'categoryTotals'
        ));
    }

    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // House Lead (Admin) cannot silently create/edit flatmate bills
        if ($user->isAdmin()) {
            abort(403, 'House Lead cannot create or modify bill entries.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:Rent,Electricity,Gas,Internet,Groceries,Water,Other'],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Expense::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Bill added with your ownership lock.');
    }

    public function update(Request $request, Expense $expense)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Strict server-side ownership check (blocks both other flatmates AND admin)
        if ($expense->user_id !== $user->id) {
            abort(403, 'Forbidden: You can only edit your own bill entries.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:Rent,Electricity,Gas,Internet,Groceries,Water,Other'],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $expense->update($validated);

        return back()->with('success', 'Your bill entry was updated.');
    }

    public function destroy(Expense $expense)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($expense->user_id !== $user->id) {
            abort(403, 'Forbidden: You can only delete your own bill entries.');
        }

        $expense->delete();

        return back()->with('success', 'Your bill entry was deleted.');
    }
}