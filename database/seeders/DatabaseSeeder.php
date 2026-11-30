<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@cowcare.test')],
            ['name' => 'Admin', 'password' => env('ADMIN_PASSWORD', 'password')],
        );

        foreach (['Cash', 'Bank', 'bKash'] as $name) {
            Account::firstOrCreate(['name' => $name]);
        }

        $categories = [
            'income' => ['Milk Sales', 'Cattle Sales', 'Calf Sales', 'Manure Sales', 'Product Sales', 'Other Income'],
            'expense' => ['Feed & Fodder', 'Medicine & Vet', 'Labor & Salary', 'Electricity & Water', 'Transport', 'Equipment & Repair', 'Cattle Purchase', 'Rent', 'Other Expense'],
        ];

        foreach ($categories as $type => $names) {
            foreach ($names as $name) {
                Category::firstOrCreate(['name' => $name, 'type' => $type]);
            }
        }
    }
}
