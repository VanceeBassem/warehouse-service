<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Stock;

class StockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
   public function run()
    {
        Stock::updateOrCreate(['product_id'=>2], ['quantity'=>100]);
        Stock::updateOrCreate(['product_id'=>3], ['quantity'=>50]);
    }
}
