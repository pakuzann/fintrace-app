<?php

namespace Database\Seeders;

use App\Models\SenderWhitelist;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $user = User::firstOrCreate(
            ['email' => 'demo@fintrace.local'],
            [
                'name' => 'Fintrace Demo User',
                'password' => Hash::make('password123'),
                'sync_interval_hours' => 3,
            ]
        );

        $defaultSources = [
            ['name' => 'BCA Utama', 'provider' => 'BCA', 'type' => 'bank', 'sender' => 'bca@bca.co.id', 'balance' => 5000000],
            ['name' => 'Mandiri Livin', 'provider' => 'Mandiri', 'type' => 'bank', 'sender' => 'noreply@bankmandiri.co.id', 'balance' => 3000000],
            ['name' => 'SeaBank', 'provider' => 'SeaBank', 'type' => 'bank', 'sender' => 'alerts@seabank.co.id', 'balance' => 1500000],
            ['name' => 'GoPay', 'provider' => 'GoPay', 'type' => 'e_wallet', 'sender' => 'no-reply@gojek.com', 'balance' => 500000],
            ['name' => 'OVO', 'provider' => 'OVO', 'type' => 'e_wallet', 'sender' => 'no-reply@ovo.id', 'balance' => 250000],
            ['name' => 'ShopeePay', 'provider' => 'ShopeePay', 'type' => 'e_wallet', 'sender' => 'info@shopee.co.id', 'balance' => 300000],
        ];

        foreach ($defaultSources as $source) {
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $user->id, 'name' => $source['name']],
                [
                    'provider' => $source['provider'],
                    'type' => $source['type'],
                    'initial_balance' => $source['balance'],
                    'is_active' => true,
                ]
            );

            SenderWhitelist::firstOrCreate(
                ['user_id' => $user->id, 'sender_email_or_domain' => $source['sender']],
                [
                    'wallet_id' => $wallet->id,
                    'sender_name' => $source['provider'],
                    'is_active' => true,
                ]
            );
        }
    }
}