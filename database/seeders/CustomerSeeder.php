<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Str;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for($i=1;$i<=9;$i++){
            $customer = [
                            'slug'           => Str::random(10),
                            'customer_id'    => Str::random(6),
                            'name'           => "Customer".$i,           
                            'email'          => 'Customer'.$i.'@gmail.com', 
                            'contact'        => '875007053'.$i,    
                            'city'           => 'Gorakhpur',  
                            'state'          => "UP",    
                            'address'        => '515 BPTP, Park Centra, Jal Vayu Vihar, Sector 30, Gurugram, Haryana',
                            'status'         => 1,      
                            'added_by'       => 1,
                        ];
            Customer::create($customer);
        }
        
    }
}
