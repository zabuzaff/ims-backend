<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class CustomerInvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $customers = collect();

        for ($i = 0; $i < 20; $i++) {
            $customers->push(Customer::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone' => $faker->phoneNumber(),
                'address' => $faker->streetAddress(),
            ]));
        }

        for ($i = 1; $i <= 20; $i++) {
            $customer = $customers->random();
            $invoiceDate = $faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d');
            $invoiceNo = 'INV-' . str_pad((string) $i, 5, '0', STR_PAD_LEFT);

            $lines = [];
            $lineCount = $faker->numberBetween(1, 4);
            $total = 0;

            for ($j = 0; $j < $lineCount; $j++) {
                $quantity = $faker->numberBetween(1, 5);
                $price = $faker->randomFloat(2, 10, 250);
                $lineTotal = round($quantity * $price, 2);
                $total = round($total + $lineTotal, 2);

                $lines[] = [
                    'product_name' => $faker->words(3, true),
                    'quantity' => $quantity,
                    'price' => $price,
                    'line_total' => $lineTotal,
                ];
            }

            $invoice = Invoice::create([
                'customer_id' => $customer->id,
                'invoice_no' => $invoiceNo,
                'invoice_date' => $invoiceDate,
                'total_amount' => $total,
            ]);

            foreach ($lines as $line) {
                InvoiceItem::create(array_merge($line, [
                    'invoice_id' => $invoice->id,
                ]));
            }
        }
    }
}
