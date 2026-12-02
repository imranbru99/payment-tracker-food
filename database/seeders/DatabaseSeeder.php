<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PaymentTrackerFoodRecord;
use App\Models\PaymentTrackerFoodParty;
use App\Models\PaymentTrackerFoodCash;
use App\Models\PaymentTrackerFoodCrew;
use App\Models\PaymentTrackerFoodSupply;
use App\Models\PaymentTrackerFoodDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Lanterndesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000138',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@payment-tracker-food.test'],
            [
                'name' => 'Elena Lind Lanterndesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000001381',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@payment-tracker-food.test'],
            [
                'name' => 'Jonas Keller Lanterndesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000001382',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanterndesk',
            'legal_name' => 'Lanterndesk Payment Tracker Food',
            'tagline' => 'Payment Tracker Food in Auckland',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '238 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000138',
            'company_email' => 'hello@payment-tracker-food.test',
            'whatsapp' => '6400000138',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'LANT-0138',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PaymentTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Payment Tracker Food record 1 · Elena Lind Lanterndesk · Lanterndesk'],
            [
                'ticket_no' => 'Payment Tracker Food record 1 · Elena Lind Lanterndesk · Lanterndesk',
                'table_code' => 'Auckland Table 1',
                'course_name' => 'Elena Lind Lanterndesk',
                'bill_total' => 2662.00,
                'allergy_flag' => true,
                'location_name' => 'Elena Lind Lanterndesk'
            ]
        );
        PaymentTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Payment Tracker Food record 2 · Jonas Keller Lanterndesk · Lanterndesk'],
            [
                'ticket_no' => 'Payment Tracker Food record 2 · Jonas Keller Lanterndesk · Lanterndesk',
                'table_code' => 'Auckland Table 2',
                'course_name' => 'Jonas Keller Lanterndesk',
                'bill_total' => 2686.00,
                'allergy_flag' => false,
                'location_name' => 'Jonas Keller Lanterndesk'
            ]
        );
        PaymentTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Payment Tracker Food record 3 · Ines Lind Lanterndesk · Lanterndesk'],
            [
                'ticket_no' => 'Payment Tracker Food record 3 · Ines Lind Lanterndesk · Lanterndesk',
                'table_code' => 'Auckland Table 3',
                'course_name' => 'Ines Lind Lanterndesk',
                'bill_total' => 2710.00,
                'allergy_flag' => true,
                'location_name' => 'Ines Lind Lanterndesk'
            ]
        );
        PaymentTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Payment Tracker Food record 4 · Hugo Keller Lanterndesk · Lanterndesk'],
            [
                'ticket_no' => 'Payment Tracker Food record 4 · Hugo Keller Lanterndesk · Lanterndesk',
                'table_code' => 'Auckland Table 4',
                'course_name' => 'Hugo Keller Lanterndesk',
                'bill_total' => 2734.00,
                'allergy_flag' => false,
                'location_name' => 'Hugo Keller Lanterndesk'
            ]
        );
        PaymentTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Payment Tracker Food party 1 · Greta Lind Lanterndesk · Lanterndesk'],
            [
                'guest_name' => 'Payment Tracker Food party 1 · Greta Lind Lanterndesk · Lanterndesk',
                'favourite_dish' => 'Auckland Favourite dish 1',
                'cover_count' => 50,
                'account_name' => 'Greta Lind Lanterndesk',
                'quantity_count' => 50,
                'external_ref' => 'Auckland External reference 1'
            ]
        );
        PaymentTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Payment Tracker Food party 2 · Luca Keller Lanterndesk · Lanterndesk'],
            [
                'guest_name' => 'Payment Tracker Food party 2 · Luca Keller Lanterndesk · Lanterndesk',
                'favourite_dish' => 'Auckland Favourite dish 2',
                'cover_count' => 55,
                'account_name' => 'Luca Keller Lanterndesk',
                'quantity_count' => 55,
                'external_ref' => 'Auckland External reference 2'
            ]
        );
        PaymentTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Payment Tracker Food party 3 · Freya Lind Lanterndesk · Lanterndesk'],
            [
                'guest_name' => 'Payment Tracker Food party 3 · Freya Lind Lanterndesk · Lanterndesk',
                'favourite_dish' => 'Auckland Favourite dish 3',
                'cover_count' => 60,
                'account_name' => 'Freya Lind Lanterndesk',
                'quantity_count' => 60,
                'external_ref' => 'Auckland External reference 3'
            ]
        );
        PaymentTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Payment Tracker Food party 4 · Mateo Keller Lanterndesk · Lanterndesk'],
            [
                'guest_name' => 'Payment Tracker Food party 4 · Mateo Keller Lanterndesk · Lanterndesk',
                'favourite_dish' => 'Auckland Favourite dish 4',
                'cover_count' => 65,
                'account_name' => 'Mateo Keller Lanterndesk',
                'quantity_count' => 65,
                'external_ref' => 'Auckland External reference 4'
            ]
        );
        PaymentTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Payment Tracker Food cash 1 · Clara Lind Lanterndesk · Lanterndesk'],
            [
                'money_title' => 'Payment Tracker Food cash 1 · Clara Lind Lanterndesk · Lanterndesk',
                'tax_amount' => 2684.00,
                'paid_amount' => 2684.00,
                'reference_code' => 'Auckland Reference 1',
                'chase_on' => '2026-12-04',
                'currency_code' => 'Auckland Currency 1'
            ]
        );
        PaymentTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Payment Tracker Food cash 2 · Soren Keller Lanterndesk · Lanterndesk'],
            [
                'money_title' => 'Payment Tracker Food cash 2 · Soren Keller Lanterndesk · Lanterndesk',
                'tax_amount' => 2708.00,
                'paid_amount' => 2708.00,
                'reference_code' => 'Auckland Reference 2',
                'chase_on' => '2026-12-05',
                'currency_code' => 'Auckland Currency 2'
            ]
        );
        PaymentTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Payment Tracker Food cash 3 · Petra Lind Lanterndesk · Lanterndesk'],
            [
                'money_title' => 'Payment Tracker Food cash 3 · Petra Lind Lanterndesk · Lanterndesk',
                'tax_amount' => 2732.00,
                'paid_amount' => 2732.00,
                'reference_code' => 'Auckland Reference 3',
                'chase_on' => '2026-12-06',
                'currency_code' => 'Auckland Currency 3'
            ]
        );
        PaymentTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Payment Tracker Food cash 4 · Nolan Keller Lanterndesk · Lanterndesk'],
            [
                'money_title' => 'Payment Tracker Food cash 4 · Nolan Keller Lanterndesk · Lanterndesk',
                'tax_amount' => 2756.00,
                'paid_amount' => 2756.00,
                'reference_code' => 'Auckland Reference 4',
                'chase_on' => '2026-12-07',
                'currency_code' => 'Auckland Currency 4'
            ]
        );
        PaymentTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Payment Tracker Food crew 1 · Elena Lind Lanterndesk · Lanterndesk'],
            [
                'crew_name' => 'Payment Tracker Food crew 1 · Elena Lind Lanterndesk · Lanterndesk',
                'hired_on' => '2026-12-04',
                'skill_name' => 'Elena Lind Lanterndesk',
                'review_on' => '2026-12-04',
                'badge_code' => 'Auckland Badge 1',
                'language_name' => 'Elena Lind Lanterndesk'
            ]
        );
        PaymentTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Payment Tracker Food crew 2 · Jonas Keller Lanterndesk · Lanterndesk'],
            [
                'crew_name' => 'Payment Tracker Food crew 2 · Jonas Keller Lanterndesk · Lanterndesk',
                'hired_on' => '2026-12-05',
                'skill_name' => 'Jonas Keller Lanterndesk',
                'review_on' => '2026-12-05',
                'badge_code' => 'Auckland Badge 2',
                'language_name' => 'Jonas Keller Lanterndesk'
            ]
        );
        PaymentTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Payment Tracker Food crew 3 · Ines Lind Lanterndesk · Lanterndesk'],
            [
                'crew_name' => 'Payment Tracker Food crew 3 · Ines Lind Lanterndesk · Lanterndesk',
                'hired_on' => '2026-12-06',
                'skill_name' => 'Ines Lind Lanterndesk',
                'review_on' => '2026-12-06',
                'badge_code' => 'Auckland Badge 3',
                'language_name' => 'Ines Lind Lanterndesk'
            ]
        );
        PaymentTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Payment Tracker Food crew 4 · Hugo Keller Lanterndesk · Lanterndesk'],
            [
                'crew_name' => 'Payment Tracker Food crew 4 · Hugo Keller Lanterndesk · Lanterndesk',
                'hired_on' => '2026-12-07',
                'skill_name' => 'Hugo Keller Lanterndesk',
                'review_on' => '2026-12-07',
                'badge_code' => 'Auckland Badge 4',
                'language_name' => 'Hugo Keller Lanterndesk'
            ]
        );
        PaymentTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payment Tracker Food supply 1 · Greta Lind Lanterndesk · Lanterndesk'],
            [
                'supplier_name' => 'Payment Tracker Food supply 1 · Greta Lind Lanterndesk · Lanterndesk',
                'next_delivery' => '2026-12-04',
                'min_order' => 50,
                'quality_ok' => true,
                'warehouse_name' => 'Greta Lind Lanterndesk',
                'tax_number' => 'Auckland Tax number 1'
            ]
        );
        PaymentTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payment Tracker Food supply 2 · Luca Keller Lanterndesk · Lanterndesk'],
            [
                'supplier_name' => 'Payment Tracker Food supply 2 · Luca Keller Lanterndesk · Lanterndesk',
                'next_delivery' => '2026-12-05',
                'min_order' => 55,
                'quality_ok' => false,
                'warehouse_name' => 'Luca Keller Lanterndesk',
                'tax_number' => 'Auckland Tax number 2'
            ]
        );
        PaymentTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payment Tracker Food supply 3 · Freya Lind Lanterndesk · Lanterndesk'],
            [
                'supplier_name' => 'Payment Tracker Food supply 3 · Freya Lind Lanterndesk · Lanterndesk',
                'next_delivery' => '2026-12-06',
                'min_order' => 60,
                'quality_ok' => true,
                'warehouse_name' => 'Freya Lind Lanterndesk',
                'tax_number' => 'Auckland Tax number 3'
            ]
        );
        PaymentTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payment Tracker Food supply 4 · Mateo Keller Lanterndesk · Lanterndesk'],
            [
                'supplier_name' => 'Payment Tracker Food supply 4 · Mateo Keller Lanterndesk · Lanterndesk',
                'next_delivery' => '2026-12-07',
                'min_order' => 65,
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Keller Lanterndesk',
                'tax_number' => 'Auckland Tax number 4'
            ]
        );
        PaymentTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Payment Tracker Food diary 1 · Clara Lind Lanterndesk · Lanterndesk'],
            [
                'entry_title' => 'Payment Tracker Food diary 1 · Clara Lind Lanterndesk · Lanterndesk',
                'witness_name' => 'Clara Lind Lanterndesk',
                'attachment_ref' => 'Auckland File reference 1',
                'minutes_spent' => 50,
                'cost_impact' => 2717.00,
                'diary_note' => 'Payment Tracker Food diary 1 · Clara Lind Lanterndesk · Lanterndesk is a restaurant row for Lanterndesk in Auckland, New Zealand. The amount on this row is 2717.00 NZD. It belongs on the Diary · Lanterndesk book and is not reused by another application.'
            ]
        );
        PaymentTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Payment Tracker Food diary 2 · Soren Keller Lanterndesk · Lanterndesk'],
            [
                'entry_title' => 'Payment Tracker Food diary 2 · Soren Keller Lanterndesk · Lanterndesk',
                'witness_name' => 'Soren Keller Lanterndesk',
                'attachment_ref' => 'Auckland File reference 2',
                'minutes_spent' => 55,
                'cost_impact' => 2741.00,
                'diary_note' => 'Payment Tracker Food diary 2 · Soren Keller Lanterndesk · Lanterndesk is a restaurant row for Lanterndesk in Auckland, New Zealand. The amount on this row is 2741.00 NZD. It belongs on the Diary · Lanterndesk book and is not reused by another application.'
            ]
        );
        PaymentTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Payment Tracker Food diary 3 · Petra Lind Lanterndesk · Lanterndesk'],
            [
                'entry_title' => 'Payment Tracker Food diary 3 · Petra Lind Lanterndesk · Lanterndesk',
                'witness_name' => 'Petra Lind Lanterndesk',
                'attachment_ref' => 'Auckland File reference 3',
                'minutes_spent' => 60,
                'cost_impact' => 2765.00,
                'diary_note' => 'Payment Tracker Food diary 3 · Petra Lind Lanterndesk · Lanterndesk is a restaurant row for Lanterndesk in Auckland, New Zealand. The amount on this row is 2765.00 NZD. It belongs on the Diary · Lanterndesk book and is not reused by another application.'
            ]
        );
        PaymentTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Payment Tracker Food diary 4 · Nolan Keller Lanterndesk · Lanterndesk'],
            [
                'entry_title' => 'Payment Tracker Food diary 4 · Nolan Keller Lanterndesk · Lanterndesk',
                'witness_name' => 'Nolan Keller Lanterndesk',
                'attachment_ref' => 'Auckland File reference 4',
                'minutes_spent' => 65,
                'cost_impact' => 2789.00,
                'diary_note' => 'Payment Tracker Food diary 4 · Nolan Keller Lanterndesk · Lanterndesk is a restaurant row for Lanterndesk in Auckland, New Zealand. The amount on this row is 2789.00 NZD. It belongs on the Diary · Lanterndesk book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'payment-tracker-food-open'],
            [
                'title' => 'How Lanterndesk opens Payment Tracker Food',
                'excerpt' => 'In Auckland, Lanterndesk runs Payment Tracker Food as the daily book of the kitchen, from the first quote to the paid invoice.',
                'body' => 'Lanterndesk in Auckland runs Payment Tracker Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'payment-tracker-food-monday'],
            [
                'title' => 'Payment Tracker Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Payment Tracker Food, then Money · Lanterndesk, then Diary · Lanterndesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
