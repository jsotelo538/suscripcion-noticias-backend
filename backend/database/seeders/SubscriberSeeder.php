<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscriber;

class SubscriberSeeder extends Seeder
{
    public function run()
    {
        Subscriber::create([
            'name' => 'Juan Perez',
            'email' => 'juan@email.com'
        ]);
    }
}