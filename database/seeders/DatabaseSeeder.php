<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Seeded Admin (House Lead)
        User::create([
            'name' => 'House Lead (Admin)',
            'email' => 'admin@flat.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 4 Flatmates
        $ali = User::create([
            'name' => 'Ali Khan',
            'email' => 'ali@flat.com',
            'password' => Hash::make('password123'),
            'role' => 'flatmate',
        ]);

        $bilal = User::create([
            'name' => 'Bilal Ahmed',
            'email' => 'bilal@flat.com',
            'password' => Hash::make('password123'),
            'role' => 'flatmate',
        ]);

        $usman = User::create([
            'name' => 'Usman Tariq',
            'email' => 'usman@flat.com',
            'password' => Hash::make('password123'),
            'role' => 'flatmate',
        ]);

        $hamza = User::create([
            'name' => 'Hamza Raza',
            'email' => 'hamza@flat.com',
            'password' => Hash::make('password123'),
            'role' => 'flatmate',
        ]);

        $month = now()->format('Y-m');

        // Sample bills for current month
        Expense::create([
            'user_id' => $ali->id,
            'title' => 'House Rent (Dec)',
            'category' => 'Rent',
            'amount' => 40000,
            'expense_date' => "{$month}-02",
            'notes' => 'Paid via bank transfer',
        ]);

        Expense::create([
            'user_id' => $bilal->id,
            'title' => 'Electricity Bill (K-Electric)',
            'category' => 'Electricity',
            'amount' => 14500,
            'expense_date' => "{$month}-05",
            'notes' => 'Monthly meter reading bill',
        ]);

        Expense::create([
            'user_id' => $usman->id,
            'title' => 'Fiber Internet',
            'category' => 'Internet',
            'amount' => 5500,
            'expense_date' => "{$month}-07",
            'notes' => 'StormFiber 30Mbps package',
        ]);

        Expense::create([
            'user_id' => $hamza->id,
            'title' => 'Weekly Groceries & Water',
            'category' => 'Groceries',
            'amount' => 8000,
            'expense_date' => "{$month}-10",
            'notes' => 'Flour, oil, vegetables, drinking water',
        ]);
    }
}