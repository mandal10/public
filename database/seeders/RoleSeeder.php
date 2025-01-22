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
               'name' => "admin",
           ],
            [
                'slug' => str()->random(6),
                'name' => "inventory",
            ],
           [
               'slug' => str()->random(6),
               'name' => "billing",
           ],
           [
              'slug' => str()->random(6),
               'name' => "measurement",
           ],
           [
               'slug' => str()->random(6),
               'name' => "fabric_collector",
           ],
           [
               'slug' => str()->random(6),
               'name' => "factory_head",
           ],
           [
               'slug' => str()->random(6),
               'name' => "pattern_cutter",
           ],
           [
               'slug' => str()->random(6),
               'name' => "inhouse",
           ],
           [
               'slug' => str()->random(6),
               'name' => "trial",
           ],
           [
               'slug' => str()->random(6),
               'name'  => "trims",
           ],
           [
               'slug' => str()->random(6),
               'name' => "tailor",
           ],
           [
               'slug' => str()->random(6),
               'name' => "alteration",
           ],
           [
               'slug' => str()->random(6),
               'name' =>"delivery"
           ],
           [
               'slug' => str()->random(6),
               'name' => "general",
           ]
       ];
       foreach($roleData as $role)
       {
           $this->role->create($role);
       }
   }

}
