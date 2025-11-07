<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Transaction::create([
            'order_number' => 'ORD-0001',
            'user_id' => 2,
            'book_id' => 1,
            'bukti_payment' => 'bukti1.jpg',
            'total_amount' => 375000,
        ]);
    }
}
