<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Contact::create (['name'=>'Fadal',
                          'email'=>'fadaldrame97@gmail.com',
                          'phone'=>'0687277657' ]);

         Contact::create([
            'name' => 'Ousmane Gueye',
            'email' => 'ousmane@gmail.com',
            'phone' => '0633333333',
        ]);

         Contact::create([
            'name' => 'Fatima',
            'email' => 'fatima@gmail.com',
            'phone' => '0644444444',
        ]);
    }
}
