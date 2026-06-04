<?php

namespace Database\Seeders;

use App\Models\Cat;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all products & cats to map their details
        $products = Product::all()->keyBy('name');
        $cats = Cat::all()->keyBy('name');

        // Let's create orders
        $ordersData = [
            [
                'order_code' => 'PWD001',
                'customer' => 'Abel',
                'date' => '2026-05-31 02:49:00',
                'total' => 920000,
                'payment' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['product' => 'Litter Box Pink', 'qty' => 1, 'price' => 650000],
                    ['product' => 'Carrier Pet Kit', 'qty' => 1, 'price' => 250000],
                    ['product' => 'Makanan Kucing', 'qty' => 1, 'price' => 20000],
                ]
            ],
            [
                'order_code' => 'PWD002',
                'customer' => 'Nanda',
                'date' => '2026-05-31 01:12:00',
                'total' => 250000,
                'payment' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['product' => 'Carrier Pet Kit', 'qty' => 1, 'price' => 250000],
                    ['cat' => 'Leo', 'qty' => 1, 'price' => 0] // Leo was adopted in this order
                ]
            ],
            [
                'order_code' => 'PWD003',
                'customer' => 'Rizky',
                'date' => '2026-05-30 22:10:00',
                'total' => 340000,
                'payment' => 'QRIS',
                'status' => 'Pending',
                'items' => [
                    ['product' => 'Litter Box Standard', 'qty' => 2, 'price' => 150000],
                    ['product' => 'Makanan Kucing', 'qty' => 2, 'price' => 20000],
                ]
            ],
            [
                'order_code' => 'PWD004',
                'customer' => 'Dewi',
                'date' => '2026-05-30 19:45:00',
                'total' => 150000,
                'payment' => 'QRIS',
                'status' => 'Pending',
                'items' => [
                    ['product' => 'Litter Box Standard', 'qty' => 1, 'price' => 150000],
                ]
            ],
            [
                'order_code' => 'PWD005',
                'customer' => 'Caca',
                'date' => '2026-05-29 17:33:00',
                'total' => 650000,
                'payment' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['product' => 'Litter Box Pink', 'qty' => 1, 'price' => 650000],
                ]
            ],
            [
                'order_code' => 'PWD006',
                'customer' => 'Budi',
                'date' => '2026-05-28 14:20:00',
                'total' => 75000,
                'payment' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['product' => 'Pasir Kucing 5L', 'qty' => 1, 'price' => 75000],
                ]
            ],
            [
                'order_code' => 'PWD007',
                'customer' => 'Ani',
                'date' => '2026-05-27 10:15:00',
                'total' => 70000,
                'payment' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['product' => 'Cat Treats Salmon', 'qty' => 2, 'price' => 35000],
                ]
            ],
            [
                'order_code' => 'PWD008',
                'customer' => 'Eko',
                'date' => '2026-05-26 09:30:00',
                'total' => 50000,
                'payment' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['product' => 'Whiskas 400g', 'qty' => 1, 'price' => 50000],
                ]
            ],
            [
                'order_code' => 'PWD009',
                'customer' => 'Farhan',
                'date' => '2026-05-25 16:45:00',
                'total' => 150000,
                'payment' => 'QRIS',
                'status' => 'Cancelled',
                'items' => [
                    ['product' => 'Litter Box Standard', 'qty' => 1, 'price' => 150000],
                ]
            ],
            [
                'order_code' => 'PWD010',
                'customer' => 'Gita',
                'date' => '2026-05-24 11:05:00',
                'total' => 200000,
                'payment' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['product' => 'Makanan Kucing', 'qty' => 10, 'price' => 20000],
                ]
            ],
            [
                'order_code' => 'PWD011',
                'customer' => 'Hadi',
                'date' => '2026-05-23 15:50:00',
                'total' => 35000,
                'payment' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['product' => 'Cat Treats Salmon', 'qty' => 1, 'price' => 35000],
                ]
            ],
            [
                'order_code' => 'PWD012',
                'customer' => 'Indah',
                'date' => '2026-05-22 13:10:00',
                'total' => 100000,
                'payment' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['product' => 'Whiskas 400g', 'qty' => 2, 'price' => 50000],
                ]
            ],
        ];

        foreach ($ordersData as $oData) {
            // Find user id by customer email
            $user = User::where('name', $oData['customer'])->first();

            $order = Order::updateOrCreate(
                ['order_code' => $oData['order_code']],
                [
                    'user_id' => $user ? $user->id : null,
                    'customer_name' => $oData['customer'],
                    'customer_phone' => '0812345678' . rand(10, 99),
                    'shipping_recipient' => $oData['customer'],
                    'shipping_phone' => '0812345678' . rand(10, 99),
                    'shipping_address' => 'Jl. Pawradise Indah No. ' . rand(1, 99),
                    'shipping_city' => 'Jakarta',
                    'shipping_postal_code' => '12' . rand(100, 999),
                    'total_amount' => $oData['total'],
                    'payment_method' => $oData['payment'],
                    'status' => $oData['status'],
                    'created_at' => Carbon::parse($oData['date']),
                    'updated_at' => Carbon::parse($oData['date']),
                ]
            );

            // Create items
            foreach ($oData['items'] as $itemData) {
                $productId = null;
                $catId = null;

                if (isset($itemData['product'])) {
                    $prod = $products->get($itemData['product']);
                    $productId = $prod ? $prod->id : null;
                }

                if (isset($itemData['cat'])) {
                    $cat = $cats->get($itemData['cat']);
                    $catId = $cat ? $cat->id : null;
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'cat_id' => $catId,
                    'quantity' => $itemData['qty'],
                    'price' => $itemData['price'],
                    'created_at' => Carbon::parse($oData['date']),
                    'updated_at' => Carbon::parse($oData['date']),
                ]);
            }
        }
    }
}
