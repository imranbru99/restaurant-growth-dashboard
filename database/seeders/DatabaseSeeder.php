<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantGrowthDashboardRecord;
use App\Models\RestaurantGrowthDashboardParty;
use App\Models\RestaurantGrowthDashboardCash;
use App\Models\RestaurantGrowthDashboardCrew;
use App\Models\RestaurantGrowthDashboardSupply;
use App\Models\RestaurantGrowthDashboardDiary;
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
                'name' => 'Ridgedesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000144',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-growth-dashboard.test'],
            [
                'name' => 'Mateo Santos Ridgedesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000001441',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-growth-dashboard.test'],
            [
                'name' => 'Sofia Oliveira Ridgedesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000001442',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgedesk',
            'legal_name' => 'Ridgedesk Restaurant Growth Dashboard',
            'tagline' => 'Restaurant Growth Dashboard in Austin',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United States',
            'city' => 'Austin',
            'currency' => 'USD',
            'address' => '244 Congress Avenue, Austin, United States',
            'timezone' => 'America/Chicago',
            'locale' => 'en_US',
            'company_phone' => '+100000144',
            'company_email' => 'hello@restaurant-growth-dashboard.test',
            'whatsapp' => '100000144',
            'service_area' => 'Austin, United States',
            'tax_name' => 'Sales tax',
            'tax_rate' => '8.25',
            'invoice_prefix' => 'RIDG-0144',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantGrowthDashboardRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Growth Dashboard record 1 · Mateo Santos Ridgedesk · Ridgedesk'],
            [
                'ticket_no' => 'Restaurant Growth Dashboard record 1 · Mateo Santos Ridgedesk · Ridgedesk',
                'table_code' => 'Austin Table 1',
                'course_name' => 'Mateo Santos Ridgedesk',
                'bill_total' => 2776.00,
                'due_on' => '2026-12-10',
                'source_name' => 'Mateo Santos Ridgedesk'
            ]
        );
        RestaurantGrowthDashboardRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Growth Dashboard record 2 · Sofia Oliveira Ridgedesk · Ridgedesk'],
            [
                'ticket_no' => 'Restaurant Growth Dashboard record 2 · Sofia Oliveira Ridgedesk · Ridgedesk',
                'table_code' => 'Austin Table 2',
                'course_name' => 'Sofia Oliveira Ridgedesk',
                'bill_total' => 2800.00,
                'due_on' => '2026-12-11',
                'source_name' => 'Sofia Oliveira Ridgedesk'
            ]
        );
        RestaurantGrowthDashboardRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Growth Dashboard record 3 · Camila Santos Ridgedesk · Ridgedesk'],
            [
                'ticket_no' => 'Restaurant Growth Dashboard record 3 · Camila Santos Ridgedesk · Ridgedesk',
                'table_code' => 'Austin Table 3',
                'course_name' => 'Camila Santos Ridgedesk',
                'bill_total' => 2824.00,
                'due_on' => '2026-12-12',
                'source_name' => 'Camila Santos Ridgedesk'
            ]
        );
        RestaurantGrowthDashboardRecord::query()->updateOrCreate(
            ['ticket_no' => 'Restaurant Growth Dashboard record 4 · Andre Oliveira Ridgedesk · Ridgedesk'],
            [
                'ticket_no' => 'Restaurant Growth Dashboard record 4 · Andre Oliveira Ridgedesk · Ridgedesk',
                'table_code' => 'Austin Table 4',
                'course_name' => 'Andre Oliveira Ridgedesk',
                'bill_total' => 2848.00,
                'due_on' => '2026-12-13',
                'source_name' => 'Andre Oliveira Ridgedesk'
            ]
        );
        RestaurantGrowthDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Growth Dashboard party 1 · Lucia Santos Ridgedesk · Ridgedesk'],
            [
                'guest_name' => 'Restaurant Growth Dashboard party 1 · Lucia Santos Ridgedesk · Ridgedesk',
                'favourite_dish' => 'Austin Favourite dish 1',
                'cover_count' => 56,
                'contact_name' => 'Lucia Santos Ridgedesk',
                'city_name' => 'Lucia Santos Ridgedesk',
                'opened_on' => '2026-12-10'
            ]
        );
        RestaurantGrowthDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Growth Dashboard party 2 · Diego Oliveira Ridgedesk · Ridgedesk'],
            [
                'guest_name' => 'Restaurant Growth Dashboard party 2 · Diego Oliveira Ridgedesk · Ridgedesk',
                'favourite_dish' => 'Austin Favourite dish 2',
                'cover_count' => 61,
                'contact_name' => 'Diego Oliveira Ridgedesk',
                'city_name' => 'Diego Oliveira Ridgedesk',
                'opened_on' => '2026-12-11'
            ]
        );
        RestaurantGrowthDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Growth Dashboard party 3 · Valentina Santos Ridgedesk · Ridgedesk'],
            [
                'guest_name' => 'Restaurant Growth Dashboard party 3 · Valentina Santos Ridgedesk · Ridgedesk',
                'favourite_dish' => 'Austin Favourite dish 3',
                'cover_count' => 66,
                'contact_name' => 'Valentina Santos Ridgedesk',
                'city_name' => 'Valentina Santos Ridgedesk',
                'opened_on' => '2026-12-12'
            ]
        );
        RestaurantGrowthDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Growth Dashboard party 4 · Noah Oliveira Ridgedesk · Ridgedesk'],
            [
                'guest_name' => 'Restaurant Growth Dashboard party 4 · Noah Oliveira Ridgedesk · Ridgedesk',
                'favourite_dish' => 'Austin Favourite dish 4',
                'cover_count' => 71,
                'contact_name' => 'Noah Oliveira Ridgedesk',
                'city_name' => 'Noah Oliveira Ridgedesk',
                'opened_on' => '2026-12-13'
            ]
        );
        RestaurantGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Growth Dashboard cash 1 · Isabella Santos Ridgedesk · Ridgedesk'],
            [
                'money_title' => 'Restaurant Growth Dashboard cash 1 · Isabella Santos Ridgedesk · Ridgedesk',
                'tax_amount' => 2798.00,
                'money_state' => 'draft',
                'reference_code' => 'Austin Reference 1',
                'late_fee' => 2798.00,
                'approved_flag' => true
            ]
        );
        RestaurantGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Growth Dashboard cash 2 · Leo Oliveira Ridgedesk · Ridgedesk'],
            [
                'money_title' => 'Restaurant Growth Dashboard cash 2 · Leo Oliveira Ridgedesk · Ridgedesk',
                'tax_amount' => 2822.00,
                'money_state' => 'sent',
                'reference_code' => 'Austin Reference 2',
                'late_fee' => 2822.00,
                'approved_flag' => false
            ]
        );
        RestaurantGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Growth Dashboard cash 3 · Maya Santos Ridgedesk · Ridgedesk'],
            [
                'money_title' => 'Restaurant Growth Dashboard cash 3 · Maya Santos Ridgedesk · Ridgedesk',
                'tax_amount' => 2846.00,
                'money_state' => 'partial',
                'reference_code' => 'Austin Reference 3',
                'late_fee' => 2846.00,
                'approved_flag' => true
            ]
        );
        RestaurantGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Growth Dashboard cash 4 · Owen Oliveira Ridgedesk · Ridgedesk'],
            [
                'money_title' => 'Restaurant Growth Dashboard cash 4 · Owen Oliveira Ridgedesk · Ridgedesk',
                'tax_amount' => 2870.00,
                'money_state' => 'paid',
                'reference_code' => 'Austin Reference 4',
                'late_fee' => 2870.00,
                'approved_flag' => false
            ]
        );
        RestaurantGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Growth Dashboard crew 1 · Mateo Santos Ridgedesk · Ridgedesk'],
            [
                'crew_name' => 'Restaurant Growth Dashboard crew 1 · Mateo Santos Ridgedesk · Ridgedesk',
                'hours_week' => 56,
                'station_name' => 'Mateo Santos Ridgedesk',
                'review_on' => '2026-12-10',
                'overtime_ok' => true,
                'emergency_name' => 'Mateo Santos Ridgedesk'
            ]
        );
        RestaurantGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Growth Dashboard crew 2 · Sofia Oliveira Ridgedesk · Ridgedesk'],
            [
                'crew_name' => 'Restaurant Growth Dashboard crew 2 · Sofia Oliveira Ridgedesk · Ridgedesk',
                'hours_week' => 61,
                'station_name' => 'Sofia Oliveira Ridgedesk',
                'review_on' => '2026-12-11',
                'overtime_ok' => false,
                'emergency_name' => 'Sofia Oliveira Ridgedesk'
            ]
        );
        RestaurantGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Growth Dashboard crew 3 · Camila Santos Ridgedesk · Ridgedesk'],
            [
                'crew_name' => 'Restaurant Growth Dashboard crew 3 · Camila Santos Ridgedesk · Ridgedesk',
                'hours_week' => 66,
                'station_name' => 'Camila Santos Ridgedesk',
                'review_on' => '2026-12-12',
                'overtime_ok' => true,
                'emergency_name' => 'Camila Santos Ridgedesk'
            ]
        );
        RestaurantGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Growth Dashboard crew 4 · Andre Oliveira Ridgedesk · Ridgedesk'],
            [
                'crew_name' => 'Restaurant Growth Dashboard crew 4 · Andre Oliveira Ridgedesk · Ridgedesk',
                'hours_week' => 71,
                'station_name' => 'Andre Oliveira Ridgedesk',
                'review_on' => '2026-12-13',
                'overtime_ok' => false,
                'emergency_name' => 'Andre Oliveira Ridgedesk'
            ]
        );
        RestaurantGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Growth Dashboard supply 1 · Lucia Santos Ridgedesk · Ridgedesk'],
            [
                'supplier_name' => 'Restaurant Growth Dashboard supply 1 · Lucia Santos Ridgedesk · Ridgedesk',
                'contact_name' => 'Lucia Santos Ridgedesk',
                'min_order' => 56,
                'contract_until' => '2026-12-10',
                'supply_note' => 'Restaurant Growth Dashboard supply 1 · Lucia Santos Ridgedesk · Ridgedesk is a restaurant row for Ridgedesk in Austin, United States. The amount on this row is 2820.00 USD. It belongs on the Suppliers · Restaurant Growth Dashboard book and is not reused by another application.',
                'currency_code' => 'Austin Currency 1'
            ]
        );
        RestaurantGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Growth Dashboard supply 2 · Diego Oliveira Ridgedesk · Ridgedesk'],
            [
                'supplier_name' => 'Restaurant Growth Dashboard supply 2 · Diego Oliveira Ridgedesk · Ridgedesk',
                'contact_name' => 'Diego Oliveira Ridgedesk',
                'min_order' => 61,
                'contract_until' => '2026-12-11',
                'supply_note' => 'Restaurant Growth Dashboard supply 2 · Diego Oliveira Ridgedesk · Ridgedesk is a restaurant row for Ridgedesk in Austin, United States. The amount on this row is 2844.00 USD. It belongs on the Suppliers · Restaurant Growth Dashboard book and is not reused by another application.',
                'currency_code' => 'Austin Currency 2'
            ]
        );
        RestaurantGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Growth Dashboard supply 3 · Valentina Santos Ridgedesk · Ridgedesk'],
            [
                'supplier_name' => 'Restaurant Growth Dashboard supply 3 · Valentina Santos Ridgedesk · Ridgedesk',
                'contact_name' => 'Valentina Santos Ridgedesk',
                'min_order' => 66,
                'contract_until' => '2026-12-12',
                'supply_note' => 'Restaurant Growth Dashboard supply 3 · Valentina Santos Ridgedesk · Ridgedesk is a restaurant row for Ridgedesk in Austin, United States. The amount on this row is 2868.00 USD. It belongs on the Suppliers · Restaurant Growth Dashboard book and is not reused by another application.',
                'currency_code' => 'Austin Currency 3'
            ]
        );
        RestaurantGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Growth Dashboard supply 4 · Noah Oliveira Ridgedesk · Ridgedesk'],
            [
                'supplier_name' => 'Restaurant Growth Dashboard supply 4 · Noah Oliveira Ridgedesk · Ridgedesk',
                'contact_name' => 'Noah Oliveira Ridgedesk',
                'min_order' => 71,
                'contract_until' => '2026-12-13',
                'supply_note' => 'Restaurant Growth Dashboard supply 4 · Noah Oliveira Ridgedesk · Ridgedesk is a restaurant row for Ridgedesk in Austin, United States. The amount on this row is 2892.00 USD. It belongs on the Suppliers · Restaurant Growth Dashboard book and is not reused by another application.',
                'currency_code' => 'Austin Currency 4'
            ]
        );
        RestaurantGrowthDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant Growth Dashboard diary 1 · Isabella Santos Ridgedesk · Ridgedesk'],
            [
                'owner_name' => 'Restaurant Growth Dashboard diary 1 · Isabella Santos Ridgedesk · Ridgedesk',
                'follow_up_on' => '2026-12-10',
                'witness_name' => 'Isabella Santos Ridgedesk',
                'next_step' => 'Austin Next step 1',
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 08:15:00'
            ]
        );
        RestaurantGrowthDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant Growth Dashboard diary 2 · Leo Oliveira Ridgedesk · Ridgedesk'],
            [
                'owner_name' => 'Restaurant Growth Dashboard diary 2 · Leo Oliveira Ridgedesk · Ridgedesk',
                'follow_up_on' => '2026-12-11',
                'witness_name' => 'Leo Oliveira Ridgedesk',
                'next_step' => 'Austin Next step 2',
                'happened_on' => '2026-12-11',
                'happened_at' => '2026-12-11 09:15:00'
            ]
        );
        RestaurantGrowthDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant Growth Dashboard diary 3 · Maya Santos Ridgedesk · Ridgedesk'],
            [
                'owner_name' => 'Restaurant Growth Dashboard diary 3 · Maya Santos Ridgedesk · Ridgedesk',
                'follow_up_on' => '2026-12-12',
                'witness_name' => 'Maya Santos Ridgedesk',
                'next_step' => 'Austin Next step 3',
                'happened_on' => '2026-12-12',
                'happened_at' => '2026-12-12 10:15:00'
            ]
        );
        RestaurantGrowthDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Restaurant Growth Dashboard diary 4 · Owen Oliveira Ridgedesk · Ridgedesk'],
            [
                'owner_name' => 'Restaurant Growth Dashboard diary 4 · Owen Oliveira Ridgedesk · Ridgedesk',
                'follow_up_on' => '2026-12-13',
                'witness_name' => 'Owen Oliveira Ridgedesk',
                'next_step' => 'Austin Next step 4',
                'happened_on' => '2026-12-13',
                'happened_at' => '2026-12-13 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-growth-dashboard-open'],
            [
                'title' => 'How Ridgedesk opens Restaurant Growth Dashboard',
                'excerpt' => 'Ridgedesk in Austin: For restaurant in Austin, Ridgedesk uses Restaurant Growth Dashboard instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Ridgedesk in Austin runs Restaurant Growth Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-growth-dashboard-monday'],
            [
                'title' => 'Restaurant Growth Dashboard Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant Growth Dashboard, then Money · Ridgedesk, then Diary · Ridgedesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
