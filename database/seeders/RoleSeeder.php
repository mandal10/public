<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    protected $role; 
    /**
    * @method Defining Default Constructor For controller
    * @param 
    * @return 
    */ 
   public function __construct(Role $role)
   {
       $this->role        = $role;
   }
   /**
    * Run the database seeds.
    */
   public function run(): void
   {
       $roleData = [
           [
               'slug' => str()->random(6),
               'name' => "Admin",
           ],
            [
                'slug' => str()->random(6),
                'name' => "Inventory",
            ],
           [
               'slug' => str()->random(6),
               'name' => "Billing",
           ],
           [
              'slug' => str()->random(6),
               'name' => "Measurement",
           ],
           [
               'slug' => str()->random(6),
               'name' => "Fabric collector",
           ],
           [
               'slug' => str()->random(6),
               'name' => "Factory head",
           ],
           [
               'slug' => str()->random(6),
               'name' => "Pattern cutter",
           ],
           [
               'slug' => str()->random(6),
               'name' => "Inhouse",
           ],
           [
               'slug' => str()->random(6),
               'name' => "Trial",
           ],
           [
               'slug' => str()->random(6),
               'name'  => "Trims",
           ],
           [
               'slug' => str()->random(6),
               'name' => "Tailor",
           ],
           [
               'slug' => str()->random(6),
               'name' => "Alteration",
           ],
           [
               'slug' => str()->random(6),
               'name' =>"Delivery"
           ],
           [
               'slug' => str()->random(6),
               'name' => "General",
           ],
           [
               'slug' => str()->random(6),
               'name' => "Salesman",
           ]
       ];
       foreach($roleData as $role)
       {
           $this->role->create($role);
       }
   }

}
