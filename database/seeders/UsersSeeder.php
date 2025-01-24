<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData = [
            [
            'slug'     => str()->random(6),
            'name'     => "admin",           
            'email'    => 'admin@gmail.com', 
            'contact'   =>"8750070528",    
            'password'  => Hash::make('admin@123'),  
            'role_id'    => "1",    
            'username'   => "admin",
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "billing",           
            'email'    => 'billing@gmail.com', 
            'contact'   =>"8750070530",    
            'password'  => Hash::make('john@123'),  
            'username'   => "billing",
            'role_id'    => "2",    
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "measurement",           
            'email'    => 'measurement@gmail.com', 
            'contact'   =>"8750070529",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "3",  
            'username'   => "measurement",  
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "fabric_collector",           
            'email'    => 'fabric_collector@gmail.com', 
            'contact'   =>"8750070527",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "4",  
            'username'   => "fabric_collector",    
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "factory_head",           
            'email'    => 'factory_head@gmail.com', 
            'contact'   =>"8750070526",    
            'password'  => Hash::make('john@123'),  
            'username'   => "factory_head", 
            'role_id'    => "5",    
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "pattern_cutter",           
            'email'    => 'pattern_cutter@gmail.com', 
            'contact'   =>"8750070525",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "6",  
            'username'   => "pattern_cutter",   
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "inhouse",           
            'email'    => 'inhouse@gmail.com', 
            'contact'   =>"8750070524",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "7",    
            'username'   => "inhouse",   
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "trial",           
            'email'    => 'trial@gmail.com', 
            'contact'   =>"8750070523",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "8", 
            'username'   => "trial",     
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "trims",           
            'email'    => 'trims@gmail.com', 
            'contact'   =>"8750070522",    
            'password'  => Hash::make('john@123'),  
            'username'   => "trims",    
            'role_id'    => "9",    
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "alteration",           
            'email'    => 'alteration@gmail.com', 
            'contact'   =>"8750070521",    
            'password'  => Hash::make('john@123'),  
            'username'   => "alteration",    
            'role_id'    => "10",    
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "delivery",           
            'email'    => 'delivery@gmail.com', 
            'contact'   =>"8750070520",    
            'password'  => Hash::make('john@123'),  
            'username'   => "delivery",  
            'role_id'    => "11",    
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "general",           
            'email'    => 'general@gmail.com', 
            'contact'   =>"8750070519",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "12",   
            'username'   => "general",   
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "tailor",           
            'email'    => 'tailor@gmail.com', 
            'contact'   =>"8750070518",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "13",    
            'username'   => "tailor",   
            'balance'   => 0,
            'avtar'     => null,
            'address'    => null,
            'status'     => 1,      
        ],
        ];
        foreach($userData as $user)
        {
            $this->user->create($user);
        }
    }
}
