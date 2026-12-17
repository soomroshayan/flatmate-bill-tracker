<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Flatmate Bill Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
    <nav class="border-b border-slate-800 bg-slate-900/80 backdrop-blur sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="text-lg font-bold text-white">Flatmate Bill Tracker</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold {{ $user->isAdmin() ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' : 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' }}">
                        {{ $user->isAdmin() ? 'House Lead (Read-Only Audit)' : 'Flatmate' }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Signed in as <span class="text-slate-200 font-medium">{{ $user->name }}</span> ({{ $user->email }})</p>
            </div>

            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <label for="month" class="text-xs text-slate-400">Month:</label>
                    <input id="month" type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
                        class="rounded-xl bg-slate-800 border border-slate-700 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-emerald-400">
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-xl bg-slate-800 hover:bg-rose-500/20 hover:text-rose-300 border border-slate-700 px-3.5 py-1.5 text-xs font-medium text-slate-200 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-6">
        @if (session('success'))
            <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-sm text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-rose-500/10 border border-rose-500/30 px-4 py-3 text-sm text-rose-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Top Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400 uppercase tracking-wider">Total Monthly Spend</p>
                <p class="text-2xl font-bold text-white mt-2">PKR {{ number_format($totalSpend, 2) }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $allMonthExpenses->count() }} entries in {{ $month }}</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400 uppercase tracking-wider">Active Flatmates</p>
                <p class="text-2xl font-bold text-white mt-2">{{ $flatmateCount }}</p>
                <p class="text-xs text-slate-500 mt-1">Equal split divisor</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400 uppercase tracking-wider">Fair Share / Flatmate</p>
                <p class="text-2xl font-bold text-emerald-400 mt-2">PKR {{ number_format($fairSharePerPerson, 2) }}</p>
                <p class="text-xs text-slate-500 mt-1">Total Spend ÷ {{ $flatmateCount }}</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <p class="text-xs text-slate-400 uppercase tracking-wider">Settlement Transfers</p>
                <p class="text-2xl font-bold text-indigo-400 mt-2">{{ count($settlements) }}</p>
                <p class="text-xs text-slate-500 mt-1">Net balance = Paid − Share</p>
            </div>
        </div>

        <!-- Settlement Maths & Category Breakdown -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-5">
                <div>
                    <h2 class="text-base font-bold text-white">Monthly Settlement Breakdown ({{ $month }})</h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Formula: <span class="font-mono text-slate-300">Fair Share = {{ number_format($totalSpend, 2) }} ÷ {{ $flatmateCount }} = {{ number_format($fairSharePerPerson, 2) }}</span> ·
                        <span class="font-mono text-slate-300">Net = Paid − Fair Share</span> (Positive = owed money, Negative = owes money)
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase text-slate-400 border-b border-slate-800">
                            <tr>
                                <th class="py-2.5 pr-4">Flatmate</th>
                                <th class="py-2.5 px-4">Paid</th>
                                <th class="py-2.5 px-4">Fair Share</th>
                                <th class="py-2.5 pl-4 text-right">Net Balance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/70">
                            @foreach ($paidByFlatmate as $row)
                                <tr>
                                    <td class="py-3 pr-4 font-medium text-white">{{ $row['name'] }}</td>
                                    <td class="py-3 px-4 text-slate-300">PKR {{ number_format($row['paid'], 2) }}</td>
                                    <td class="py-3 px-4 text-slate-400">PKR {{ number_format($row['share'], 2) }}</td>
                                    <td class="py-3 pl-4 text-right font-semibold">
                                        @if ($row['net'] > 0)
                                            <span class="text-emerald-400">+PKR {{ number_format($row['net'], 2) }} (Gets back)</span>
                                        @elseif ($row['net'] < 0)
                                            <span class="text-rose-400">-PKR {{ number_format(abs($row['net']), 2) }} (Owes)</span>
                                        @else
                                            <span class="text-slate-400">PKR 0.00 (Settled)</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-4">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2.5">Suggested Transfers (Who Pays Whom)</h3>
                    @if (count($settlements) === 0)
                        <p class="text-xs text-slate-400">All balances are settled for {{ $month }}.</p>
                    @else
                        <ul class="space-y-2 text-sm">
                            @foreach ($settlements as $s)
                                <li class="flex items-center justify-between bg-slate-900 border border-slate-800/80 rounded-lg px-3.5 py-2">
                                    <span class="text-slate-200">
                                        <strong class="text-rose-400">{{ $s['from'] }}</strong>
                                        <span class="text-slate-400 mx-1.5">pays</span>
                                        <strong class="text-emerald-400">{{ $s['to'] }}</strong>
                                    </span>
                                    <span class="font-bold text-white">PKR {{ number_format($s['amount'], 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-white">Category Breakdown</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Spend by bill category in {{ $month }}</p>
                </div>

                @if ($categoryTotals->isEmpty())
                    <p class="text-xs text-slate-400">No bills recorded in this month.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($categoryTotals as $cat => $catSum)
                            @php
                                $pct = $totalSpend > 0 ? round(($catSum / $totalSpend) * 100, 1) : 0;
                            @endphp
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="font-medium text-slate-200">{{ $cat }}</span>
                                    <span class="text-slate-400">PKR {{ number_format($catSum, 2) }} ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                                    <div class="h-full bg-emerald-400 rounded-full" style="--pct: {{ $pct }}%; width: var(--pct);"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="pt-4 border-t border-slate-800 text-xs text-slate-400 space-y-1.5">
                    <p class="font-semibold text-amber-300">Trust & Accountability Note</p>
                    <p>Flatmates only add, edit, or delete their own bill entries. Server-side ownership checks block cross-user edits, and the House Lead has transparent read-only oversight without silent bill modifications.</p>
                </div>
            </div>
        </div>

        <!-- Add Bill Form (Flatmates Only) + Manage My Bills -->
        @unless ($user->isAdmin())
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h2 class="text-base font-bold text-white mb-4">Add New Shared Bill (Owned by {{ $user->name }})</h2>
                <form method="POST" action="{{ route('expenses.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                    @csrf
                    <div class="lg:col-span-2">
                        <label class="block text-xs text-slate-400 mb-1">Bill Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g., Internet Bill"
                            class="w-full rounded-xl bg-slate-800 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-emerald-400">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Category</label>
                        <select name="category" required
                            class="w-full rounded-xl bg-slate-800 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-emerald-400">
                            @foreach (['Rent', 'Electricity', 'Gas', 'Internet', 'Groceries', 'Water', 'Other'] as $c)
                                <option value="{{ $c }}" @selected(old('category') === $c)>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Amount (PKR)</label>
                        <input type="number" step="0.01" min="1" name="amount" value="{{ old('amount') }}" required placeholder="4500"
                            class="w-full rounded-xl bg-slate-800 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-emerald-400">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Date</label>
                        <input type="date" name="expense_date" value="{{ old('expense_date', now()->toDateString()) }}" required
                            class="w-full rounded-xl bg-slate-800 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-emerald-400">
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold py-2 text-sm transition">
                            Add Bill
                        </button>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-6">
                        <label class="block text-xs text-slate-400 mb-1">Notes (Optional)</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Receipt note or payment detail..."
                            class="w-full rounded-xl bg-slate-800 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:border-emerald-400">
                    </div>
                </form>
            </div>
        @endunless

        <!-- My Editable Bills (Flatmate) -->
        @unless ($user->isAdmin())
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold text-white">Your Bill Entries ({{ $month }})</h2>
                @if ($myExpenses->isEmpty())
                    <p class="text-xs text-slate-400">You have not logged any bills for {{ $month }} yet.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($myExpenses as $exp)
                            <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-4 space-y-3">
                                <form method="POST" action="{{ route('expenses.update', $exp) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                                    @csrf
                                    @method('PUT')
                                    <div class="lg:col-span-2">
                                        <label class="block text-[11px] text-slate-400 mb-1">Title</label>
                                        <input type="text" name="title" value="{{ $exp->title }}" required
                                            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-2.5 py-1.5 text-xs text-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] text-slate-400 mb-1">Category</label>
                                        <select name="category" class="w-full rounded-lg bg-slate-800 border border-slate-700 px-2.5 py-1.5 text-xs text-white">
                                            @foreach (['Rent', 'Electricity', 'Gas', 'Internet', 'Groceries', 'Water', 'Other'] as $c)
                                                <option value="{{ $c }}" @selected($exp->category === $c)>{{ $c }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] text-slate-400 mb-1">Amount</label>
                                        <input type="number" step="0.01" min="1" name="amount" value="{{ $exp->amount }}" required
                                            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-2.5 py-1.5 text-xs text-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] text-slate-400 mb-1">Date</label>
                                        <input type="date" name="expense_date" value="{{ $exp->expense_date->toDateString() }}" required
                                            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-2.5 py-1.5 text-xs text-white">
                                    </div>
                                    <div class="flex gap-2">
                                        <button type="submit"
                                            class="flex-1 rounded-lg bg-indigo-500 hover:bg-indigo-400 text-white font-semibold py-1.5 text-xs transition">
                                            Save
                                        </button>
                                    </div>
                                </form>

                                <div class="flex items-center justify-between pt-2 border-t border-slate-800/70 text-xs">
                                    <span class="text-slate-400">Notes: {{ $exp->notes ?: '—' }}</span>
                                    <form method="POST" action="{{ route('expenses.destroy', $exp) }}" onsubmit="return confirm('Delete this bill entry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-300 font-medium">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endunless

        <!-- Full Household Ledger (Read-only for everyone in table; only owner can edit/delete above) -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white">All Household Bills ({{ $month }})</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Complete ledger across all flatmates for transparency.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-2.5 pr-4">Date</th>
                            <th class="py-2.5 px-4">Paid By</th>
                            <th class="py-2.5 px-4">Title</th>
                            <th class="py-2.5 px-4">Category</th>
                            <th class="py-2.5 px-4">Notes</th>
                            <th class="py-2.5 pl-4 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @forelse ($allMonthExpenses as $item)
                            <tr>
                                <td class="py-3 pr-4 text-slate-300 whitespace-nowrap">{{ $item->expense_date->format('Y-m-d') }}</td>
                                <td class="py-3 px-4 font-medium text-white whitespace-nowrap">{{ $item->user->name ?? 'Unknown' }}</td>
                                <td class="py-3 px-4 text-slate-200">{{ $item->title }}</td>
                                <td class="py-3 px-4">
                                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-300 border border-slate-700">
                                        {{ $item->category }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-slate-400 text-xs">{{ $item->notes ?: '—' }}</td>
                                <td class="py-3 pl-4 text-right font-semibold text-emerald-400 whitespace-nowrap">
                                    PKR {{ number_format($item->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400 text-xs">No bills found for {{ $month }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>