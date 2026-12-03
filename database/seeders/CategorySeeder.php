<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Food & Dining', 'type' => 'expense', 'icon' => 'utensils', 'color' => '#F97316'],
            ['name' => 'Transportation', 'type' => 'expense', 'icon' => 'car', 'color' => '#3B82F6'],
            ['name' => 'Shopping', 'type' => 'expense', 'icon' => 'shopping-bag', 'color' => '#EC4899'],
            ['name' => 'Bills & Utilities', 'type' => 'expense', 'icon' => 'zap', 'color' => '#EAB308'],
            ['name' => 'Subscriptions', 'type' => 'expense', 'icon' => 'repeat', 'color' => '#8B5CF6'],
            ['name' => 'Health', 'type' => 'expense', 'icon' => 'heart', 'color' => '#EF4444'],
            ['name' => 'Transfer', 'type' => 'expense', 'icon' => 'arrow-left-right', 'color' => '#64748B'],
            ['name' => 'Salary', 'type' => 'income', 'icon' => 'briefcase', 'color' => '#10B981'],
            ['name' => 'Freelance & Bonus', 'type' => 'income', 'icon' => 'sparkles', 'color' => '#14B8A6'],
            ['name' => 'Other Income', 'type' => 'income', 'icon' => 'plus-circle', 'color' => '#22C55E'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['user_id' => null, 'name' => $category['name'], 'type' => $category['type']],
                array_merge($category, ['is_default' => true])
            );
        }
    }
}