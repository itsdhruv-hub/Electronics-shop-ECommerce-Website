<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders = [
            [
                'order_id' => 'SJE-ODR-543210',
                'date' => '2025-10-10',
                'total' => 8899,
                'status' => 'Completed',
                'customer' => 'Ritesh Sharma',
                'payment_method' => 'Online Payment (Simulated)'
            ],
            [
                'order_id' => 'SJE-ODR-789012',
                'date' => '2025-10-12',
                'total' => 649,
                'status' => 'Processing',
                'customer' => 'Priya Patel',
                'payment_method' => 'Cash on Delivery (COD)'
            ],
            [
                'order_id' => 'SJE-ODR-112233',
                'date' => '2025-10-13',
                'total' => 12500,
                'status' => 'Shipped',
                'customer' => 'Deepak Shah',
                'payment_method' => 'Online Payment (Simulated)'
            ],
            [
                'order_id' => 'SJE-ODR-445566',
                'date' => '2025-10-14',
                'total' => 399,
                'status' => 'Cancelled',
                'customer' => 'Anjali Verma',
                'payment_method' => 'Cash on Delivery (COD)'
            ],
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}
