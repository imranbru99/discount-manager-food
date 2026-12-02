<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DiscountManagerFoodRecord;
use App\Models\DiscountManagerFoodParty;
use App\Models\DiscountManagerFoodCash;
use App\Models\DiscountManagerFoodCrew;
use App\Models\DiscountManagerFoodSupply;
use App\Models\DiscountManagerFoodDiary;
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
                'name' => 'Ivorydesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8400000135',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@discount-manager-food.test'],
            [
                'name' => 'Hana Tan Ivorydesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+84000001351',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@discount-manager-food.test'],
            [
                'name' => 'Kenji Pham Ivorydesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+84000001352',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ivorydesk',
            'legal_name' => 'Ivorydesk Discount Manager Food',
            'tagline' => 'Discount Manager Food in Hanoi',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Vietnam',
            'city' => 'Hanoi',
            'currency' => 'VND',
            'address' => '235 Pho Hue, Hanoi, Vietnam',
            'timezone' => 'Asia/Ho_Chi_Minh',
            'locale' => 'vi_VN',
            'company_phone' => '+8400000135',
            'company_email' => 'hello@discount-manager-food.test',
            'whatsapp' => '8400000135',
            'service_area' => 'Hanoi, Vietnam',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'IVOR-0135',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DiscountManagerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Discount Manager Food record 1 · Hana Tan Ivorydesk · Ivorydesk'],
            [
                'ticket_no' => 'Discount Manager Food record 1 · Hana Tan Ivorydesk · Ivorydesk',
                'table_code' => 'Hanoi Table 1',
                'cover_count' => 47,
                'balance_due' => 2605.00,
                'renewal_on' => '2026-12-01',
                'sequence_no' => 47
            ]
        );
        DiscountManagerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Discount Manager Food record 2 · Kenji Pham Ivorydesk · Ivorydesk'],
            [
                'ticket_no' => 'Discount Manager Food record 2 · Kenji Pham Ivorydesk · Ivorydesk',
                'table_code' => 'Hanoi Table 2',
                'cover_count' => 52,
                'balance_due' => 2629.00,
                'renewal_on' => '2026-12-02',
                'sequence_no' => 52
            ]
        );
        DiscountManagerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Discount Manager Food record 3 · Mei Tan Ivorydesk · Ivorydesk'],
            [
                'ticket_no' => 'Discount Manager Food record 3 · Mei Tan Ivorydesk · Ivorydesk',
                'table_code' => 'Hanoi Table 3',
                'cover_count' => 57,
                'balance_due' => 2653.00,
                'renewal_on' => '2026-12-03',
                'sequence_no' => 57
            ]
        );
        DiscountManagerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Discount Manager Food record 4 · Sora Pham Ivorydesk · Ivorydesk'],
            [
                'ticket_no' => 'Discount Manager Food record 4 · Sora Pham Ivorydesk · Ivorydesk',
                'table_code' => 'Hanoi Table 4',
                'cover_count' => 62,
                'balance_due' => 2677.00,
                'renewal_on' => '2026-12-04',
                'sequence_no' => 62
            ]
        );
        DiscountManagerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Discount Manager Food party 1 · Minh Tan Ivorydesk · Ivorydesk'],
            [
                'guest_name' => 'Discount Manager Food party 1 · Minh Tan Ivorydesk · Ivorydesk',
                'favourite_dish' => 'Hanoi Favourite dish 1',
                'cover_count' => 47,
                'account_name' => 'Minh Tan Ivorydesk',
                'due_on' => '2026-12-01',
                'source_name' => 'Minh Tan Ivorydesk'
            ]
        );
        DiscountManagerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Discount Manager Food party 2 · Aya Pham Ivorydesk · Ivorydesk'],
            [
                'guest_name' => 'Discount Manager Food party 2 · Aya Pham Ivorydesk · Ivorydesk',
                'favourite_dish' => 'Hanoi Favourite dish 2',
                'cover_count' => 52,
                'account_name' => 'Aya Pham Ivorydesk',
                'due_on' => '2026-12-02',
                'source_name' => 'Aya Pham Ivorydesk'
            ]
        );
        DiscountManagerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Discount Manager Food party 3 · Wei Tan Ivorydesk · Ivorydesk'],
            [
                'guest_name' => 'Discount Manager Food party 3 · Wei Tan Ivorydesk · Ivorydesk',
                'favourite_dish' => 'Hanoi Favourite dish 3',
                'cover_count' => 57,
                'account_name' => 'Wei Tan Ivorydesk',
                'due_on' => '2026-12-03',
                'source_name' => 'Wei Tan Ivorydesk'
            ]
        );
        DiscountManagerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Discount Manager Food party 4 · Haruto Pham Ivorydesk · Ivorydesk'],
            [
                'guest_name' => 'Discount Manager Food party 4 · Haruto Pham Ivorydesk · Ivorydesk',
                'favourite_dish' => 'Hanoi Favourite dish 4',
                'cover_count' => 62,
                'account_name' => 'Haruto Pham Ivorydesk',
                'due_on' => '2026-12-04',
                'source_name' => 'Haruto Pham Ivorydesk'
            ]
        );
        DiscountManagerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Discount Manager Food cash 1 · Linh Tan Ivorydesk · Ivorydesk'],
            [
                'money_title' => 'Discount Manager Food cash 1 · Linh Tan Ivorydesk · Ivorydesk',
                'net_amount' => 2627.00,
                'currency_code' => 'Hanoi Currency 1',
                'late_fee' => 2627.00,
                'approved_flag' => true,
                'money_note' => 'Discount Manager Food cash 1 · Linh Tan Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2627.00 VND. It belongs on the Money · Ivorydesk book and is not reused by another application.'
            ]
        );
        DiscountManagerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Discount Manager Food cash 2 · Jiwoo Pham Ivorydesk · Ivorydesk'],
            [
                'money_title' => 'Discount Manager Food cash 2 · Jiwoo Pham Ivorydesk · Ivorydesk',
                'net_amount' => 2651.00,
                'currency_code' => 'Hanoi Currency 2',
                'late_fee' => 2651.00,
                'approved_flag' => false,
                'money_note' => 'Discount Manager Food cash 2 · Jiwoo Pham Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2651.00 VND. It belongs on the Money · Ivorydesk book and is not reused by another application.'
            ]
        );
        DiscountManagerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Discount Manager Food cash 3 · An Tan Ivorydesk · Ivorydesk'],
            [
                'money_title' => 'Discount Manager Food cash 3 · An Tan Ivorydesk · Ivorydesk',
                'net_amount' => 2675.00,
                'currency_code' => 'Hanoi Currency 3',
                'late_fee' => 2675.00,
                'approved_flag' => true,
                'money_note' => 'Discount Manager Food cash 3 · An Tan Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2675.00 VND. It belongs on the Money · Ivorydesk book and is not reused by another application.'
            ]
        );
        DiscountManagerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Discount Manager Food cash 4 · Riku Pham Ivorydesk · Ivorydesk'],
            [
                'money_title' => 'Discount Manager Food cash 4 · Riku Pham Ivorydesk · Ivorydesk',
                'net_amount' => 2699.00,
                'currency_code' => 'Hanoi Currency 4',
                'late_fee' => 2699.00,
                'approved_flag' => false,
                'money_note' => 'Discount Manager Food cash 4 · Riku Pham Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2699.00 VND. It belongs on the Money · Ivorydesk book and is not reused by another application.'
            ]
        );
        DiscountManagerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Discount Manager Food crew 1 · Hana Tan Ivorydesk · Ivorydesk'],
            [
                'crew_name' => 'Discount Manager Food crew 1 · Hana Tan Ivorydesk · Ivorydesk',
                'hired_on' => '2026-12-01',
                'active_crew' => true,
                'overtime_ok' => true,
                'badge_code' => 'Hanoi Badge 1',
                'crew_note' => 'Discount Manager Food crew 1 · Hana Tan Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2638.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.'
            ]
        );
        DiscountManagerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Discount Manager Food crew 2 · Kenji Pham Ivorydesk · Ivorydesk'],
            [
                'crew_name' => 'Discount Manager Food crew 2 · Kenji Pham Ivorydesk · Ivorydesk',
                'hired_on' => '2026-12-02',
                'active_crew' => false,
                'overtime_ok' => false,
                'badge_code' => 'Hanoi Badge 2',
                'crew_note' => 'Discount Manager Food crew 2 · Kenji Pham Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2662.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.'
            ]
        );
        DiscountManagerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Discount Manager Food crew 3 · Mei Tan Ivorydesk · Ivorydesk'],
            [
                'crew_name' => 'Discount Manager Food crew 3 · Mei Tan Ivorydesk · Ivorydesk',
                'hired_on' => '2026-12-03',
                'active_crew' => true,
                'overtime_ok' => true,
                'badge_code' => 'Hanoi Badge 3',
                'crew_note' => 'Discount Manager Food crew 3 · Mei Tan Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2686.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.'
            ]
        );
        DiscountManagerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Discount Manager Food crew 4 · Sora Pham Ivorydesk · Ivorydesk'],
            [
                'crew_name' => 'Discount Manager Food crew 4 · Sora Pham Ivorydesk · Ivorydesk',
                'hired_on' => '2026-12-04',
                'active_crew' => false,
                'overtime_ok' => false,
                'badge_code' => 'Hanoi Badge 4',
                'crew_note' => 'Discount Manager Food crew 4 · Sora Pham Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2710.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.'
            ]
        );
        DiscountManagerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Discount Manager Food supply 1 · Minh Tan Ivorydesk · Ivorydesk'],
            [
                'supplier_name' => 'Discount Manager Food supply 1 · Minh Tan Ivorydesk · Ivorydesk',
                'next_delivery' => '2026-12-01',
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Hanoi Tax number 1',
                'currency_code' => 'Hanoi Currency 1'
            ]
        );
        DiscountManagerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Discount Manager Food supply 2 · Aya Pham Ivorydesk · Ivorydesk'],
            [
                'supplier_name' => 'Discount Manager Food supply 2 · Aya Pham Ivorydesk · Ivorydesk',
                'next_delivery' => '2026-12-02',
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Hanoi Tax number 2',
                'currency_code' => 'Hanoi Currency 2'
            ]
        );
        DiscountManagerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Discount Manager Food supply 3 · Wei Tan Ivorydesk · Ivorydesk'],
            [
                'supplier_name' => 'Discount Manager Food supply 3 · Wei Tan Ivorydesk · Ivorydesk',
                'next_delivery' => '2026-12-03',
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Hanoi Tax number 3',
                'currency_code' => 'Hanoi Currency 3'
            ]
        );
        DiscountManagerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Discount Manager Food supply 4 · Haruto Pham Ivorydesk · Ivorydesk'],
            [
                'supplier_name' => 'Discount Manager Food supply 4 · Haruto Pham Ivorydesk · Ivorydesk',
                'next_delivery' => '2026-12-04',
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Hanoi Tax number 4',
                'currency_code' => 'Hanoi Currency 4'
            ]
        );
        DiscountManagerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Discount Manager Food diary 1 · Linh Tan Ivorydesk · Ivorydesk'],
            [
                'entry_title' => 'Discount Manager Food diary 1 · Linh Tan Ivorydesk · Ivorydesk',
                'entry_body' => 'Discount Manager Food diary 1 · Linh Tan Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2660.00 VND. It belongs on the Diary · Ivorydesk book and is not reused by another application.',
                'attachment_ref' => 'Hanoi File reference 1',
                'minutes_spent' => 47,
                'cost_impact' => 2660.00,
                'next_step' => 'Hanoi Next step 1'
            ]
        );
        DiscountManagerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Discount Manager Food diary 2 · Jiwoo Pham Ivorydesk · Ivorydesk'],
            [
                'entry_title' => 'Discount Manager Food diary 2 · Jiwoo Pham Ivorydesk · Ivorydesk',
                'entry_body' => 'Discount Manager Food diary 2 · Jiwoo Pham Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2684.00 VND. It belongs on the Diary · Ivorydesk book and is not reused by another application.',
                'attachment_ref' => 'Hanoi File reference 2',
                'minutes_spent' => 52,
                'cost_impact' => 2684.00,
                'next_step' => 'Hanoi Next step 2'
            ]
        );
        DiscountManagerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Discount Manager Food diary 3 · An Tan Ivorydesk · Ivorydesk'],
            [
                'entry_title' => 'Discount Manager Food diary 3 · An Tan Ivorydesk · Ivorydesk',
                'entry_body' => 'Discount Manager Food diary 3 · An Tan Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2708.00 VND. It belongs on the Diary · Ivorydesk book and is not reused by another application.',
                'attachment_ref' => 'Hanoi File reference 3',
                'minutes_spent' => 57,
                'cost_impact' => 2708.00,
                'next_step' => 'Hanoi Next step 3'
            ]
        );
        DiscountManagerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Discount Manager Food diary 4 · Riku Pham Ivorydesk · Ivorydesk'],
            [
                'entry_title' => 'Discount Manager Food diary 4 · Riku Pham Ivorydesk · Ivorydesk',
                'entry_body' => 'Discount Manager Food diary 4 · Riku Pham Ivorydesk · Ivorydesk is a restaurant row for Ivorydesk in Hanoi, Vietnam. The amount on this row is 2732.00 VND. It belongs on the Diary · Ivorydesk book and is not reused by another application.',
                'attachment_ref' => 'Hanoi File reference 4',
                'minutes_spent' => 62,
                'cost_impact' => 2732.00,
                'next_step' => 'Hanoi Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'discount-manager-food-open'],
            [
                'title' => 'How Ivorydesk opens Discount Manager Food',
                'excerpt' => 'Ivorydesk\'s Discount Manager Food is the restaurant record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Ivorydesk in Hanoi runs Discount Manager Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'discount-manager-food-monday'],
            [
                'title' => 'Discount Manager Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Discount Manager Food, then Money · Ivorydesk, then Diary · Ivorydesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
