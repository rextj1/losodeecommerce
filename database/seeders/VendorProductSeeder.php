<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorProductSeeder extends Seeder
{
    /**
     * Seed vendors and their products for assessment sample data.
     */
    public function run(): void
    {
        // Create 2 Users specifically for these vendors
        $users = User::factory(2)->create();
        $users->each(function (User $user): void {
            $vendor = Vendor::factory()->create([
                'user_id' => $user->id,
            ]);
            Product::factory(fake()->numberBetween(5, 10))
                ->for($vendor)
                ->create();
        });
    }
}
