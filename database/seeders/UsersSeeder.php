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
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "billing",           
            'email'    => 'billing@gmail.com', 
            'contact'   =>"8750070530",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "2",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "measurement",           
            'email'    => 'measurement@gmail.com', 
            'contact'   =>"8750070529",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "3",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "fabric_collector",           
            'email'    => 'fabric_collector@gmail.com', 
            'contact'   =>"8750070527",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "4",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "factory_head",           
            'email'    => 'factory_head@gmail.com', 
            'contact'   =>"8750070526",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "5",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "pattern_cutter",           
            'email'    => 'pattern_cutter@gmail.com', 
            'contact'   =>"8750070525",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "6",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "inhouse",           
            'email'    => 'inhouse@gmail.com', 
            'contact'   =>"8750070524",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "7",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "trial",           
            'email'    => 'trial@gmail.com', 
            'contact'   =>"8750070523",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "8",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "trims",           
            'email'    => 'trims@gmail.com', 
            'contact'   =>"8750070522",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "9",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "alteration",           
            'email'    => 'alteration@gmail.com', 
            'contact'   =>"8750070521",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "10",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "delivery",           
            'email'    => 'delivery@gmail.com', 
            'contact'   =>"8750070520",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "11",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "general",           
            'email'    => 'general@gmail.com', 
            'contact'   =>"8750070519",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "12",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        [
            'slug'     => str()->random(6),
            'name'     => "tailor",           
            'email'    => 'tailor@gmail.com', 
            'contact'   =>"8750070518",    
            'password'  => Hash::make('john@123'),  
            'role_id'    => "13",    
            'balance'   => 0,
            'avatr'     => null,
            'address'    => null,
            'status'     => 0,      
        ],
        ];
        foreach($userData as $user)
        {
            $this->user->create($user);
        }
    }
}
