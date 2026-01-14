<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExistingVisitorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Inserting dummy data directly into the table
        DB::table('existing_visitors')->insert([
            [
                'customer_name' => 'John Doe',
                'date' => Carbon::now()->toDateString(),
                'address' => '123 Main St',
                'district' => 'Coimbatore',
                'email' => 'john.doe@example.com',
                'contact_no' => '9876543210',
                'website_address' => 'http://johndoe.com',
                'products' => 'Electrical Gadgets',
                'brands' => 'Brand A',
                'visiting_card' => 'http://johndoe.com/card.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'customer_name' => 'Jane Smith',
                'date' => Carbon::now()->toDateString(),
                'address' => '456 Oak St',
                'district' => 'Chennai',
                'email' => 'jane.smith@example.com',
                'contact_no' => '9123456789',
                'website_address' => 'http://janesmith.com',
                'products' => 'Home Appliances',
                'brands' => 'Brand B',
                'visiting_card' => 'http://janesmith.com/card.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'customer_name' => 'Alice Brown',
                'date' => Carbon::now()->toDateString(),
                'address' => '789 Pine St',
                'district' => 'Madurai',
                'email' => 'alice.brown@example.com',
                'contact_no' => '9988776655',
                'website_address' => 'http://alicebrown.com',
                'products' => 'Smart Home Devices',
                'brands' => 'Brand C',
                'visiting_card' => 'http://alicebrown.com/card.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'customer_name' => 'Bob Green',
                'date' => Carbon::now()->toDateString(),
                'address' => '321 Elm St',
                'district' => 'Trichy',
                'email' => 'bob.green@example.com',
                'contact_no' => '9632587410',
                'website_address' => 'http://bobgreen.com',
                'products' => 'Mobile Accessories',
                'brands' => 'Brand D',
                'visiting_card' => 'http://bobgreen.com/card.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'customer_name' => 'Charlie Black',
                'date' => Carbon::now()->toDateString(),
                'address' => '555 Willow St',
                'district' => 'Madurai',
                'email' => 'charlie.black@example.com',
                'contact_no' => '8112233445',
                'website_address' => 'http://charlieblack.com',
                'products' => 'Wearable Devices',
                'brands' => 'Brand E',
                'visiting_card' => 'http://charlieblack.com/card.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'customer_name' => 'David White',
                'date' => Carbon::now()->toDateString(),
                'address' => '888 Cedar St',
                'district' => 'Salem',
                'email' => 'david.white@example.com',
                'contact_no' => '9445566778',
                'website_address' => 'http://davidwhite.com',
                'products' => 'Fitness Equipment',
                'brands' => 'Brand F',
                'visiting_card' => 'http://davidwhite.com/card.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'customer_name' => 'Eva Gray',
                'date' => Carbon::now()->toDateString(),
                'address' => '1020 Birch St',
                'district' => 'Tirunelveli',
                'email' => 'eva.gray@example.com',
                'contact_no' => '8855443321',
                'website_address' => 'http://evagray.com',
                'products' => 'Kitchen Appliances',
                'brands' => 'Brand G',
                'visiting_card' => 'http://evagray.com/card.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
