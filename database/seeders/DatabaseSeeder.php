<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DistributionExtraRecord;
use App\Models\DistributionExtraParty;
use App\Models\DistributionExtraCash;
use App\Models\DistributionExtraCrew;
use App\Models\DistributionExtraSupply;
use App\Models\DistributionExtraDiary;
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
                'name' => 'Amberpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6500000913',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@distribution-extra.test'],
            [
                'name' => 'Hana Park Amberpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+65000009131',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@distribution-extra.test'],
            [
                'name' => 'Kenji Kim Amberpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+65000009132',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberpoint',
            'legal_name' => 'Amberpoint Distribution Extra',
            'tagline' => 'Distribution Extra in Singapore',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Singapore',
            'city' => 'Singapore',
            'currency' => 'SGD',
            'address' => '1013 Orchard Road, Singapore, Singapore',
            'timezone' => 'Asia/Singapore',
            'locale' => 'en_SG',
            'company_phone' => '+6500000913',
            'company_email' => 'hello@distribution-extra.test',
            'whatsapp' => '6500000913',
            'service_area' => 'Singapore, Singapore',
            'tax_name' => 'GST',
            'tax_rate' => '9',
            'invoice_prefix' => 'AMBE-0913',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DistributionExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Distribution Extra record 1 · Hana Park Amberpoint · Amberpoint'],
            [
                'job_title' => 'Distribution Extra record 1 · Hana Park Amberpoint · Amberpoint',
                'booked_for' => '2026-12-23 08:15:00',
                'charge_amt' => 2987.00,
                'priority_band' => 'low',
                'renewal_on' => '2026-12-23',
                'sequence_no' => 15
            ]
        );
        DistributionExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Distribution Extra record 2 · Kenji Kim Amberpoint · Amberpoint'],
            [
                'job_title' => 'Distribution Extra record 2 · Kenji Kim Amberpoint · Amberpoint',
                'booked_for' => '2026-12-24 09:15:00',
                'charge_amt' => 3011.00,
                'priority_band' => 'normal',
                'renewal_on' => '2026-12-24',
                'sequence_no' => 20
            ]
        );
        DistributionExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Distribution Extra record 3 · Mei Park Amberpoint · Amberpoint'],
            [
                'job_title' => 'Distribution Extra record 3 · Mei Park Amberpoint · Amberpoint',
                'booked_for' => '2026-12-25 10:15:00',
                'charge_amt' => 3035.00,
                'priority_band' => 'high',
                'renewal_on' => '2026-12-25',
                'sequence_no' => 25
            ]
        );
        DistributionExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Distribution Extra record 4 · Sora Kim Amberpoint · Amberpoint'],
            [
                'job_title' => 'Distribution Extra record 4 · Sora Kim Amberpoint · Amberpoint',
                'booked_for' => '2026-12-26 11:15:00',
                'charge_amt' => 3059.00,
                'priority_band' => 'urgent',
                'renewal_on' => '2026-12-26',
                'sequence_no' => 30
            ]
        );
        DistributionExtraParty::query()->updateOrCreate(
            ['account_name' => 'Distribution Extra party 1 · Minh Park Amberpoint · Amberpoint'],
            [
                'account_name' => 'Distribution Extra party 1 · Minh Park Amberpoint · Amberpoint',
                'phone_no' => 'Singapore Phone 1',
                'city_name' => 'Minh Park Amberpoint',
                'credit_ok' => true,
                'external_ref' => 'Singapore External reference 1',
                'renewal_on' => '2026-12-23'
            ]
        );
        DistributionExtraParty::query()->updateOrCreate(
            ['account_name' => 'Distribution Extra party 2 · Aya Kim Amberpoint · Amberpoint'],
            [
                'account_name' => 'Distribution Extra party 2 · Aya Kim Amberpoint · Amberpoint',
                'phone_no' => 'Singapore Phone 2',
                'city_name' => 'Aya Kim Amberpoint',
                'credit_ok' => false,
                'external_ref' => 'Singapore External reference 2',
                'renewal_on' => '2026-12-24'
            ]
        );
        DistributionExtraParty::query()->updateOrCreate(
            ['account_name' => 'Distribution Extra party 3 · Wei Park Amberpoint · Amberpoint'],
            [
                'account_name' => 'Distribution Extra party 3 · Wei Park Amberpoint · Amberpoint',
                'phone_no' => 'Singapore Phone 3',
                'city_name' => 'Wei Park Amberpoint',
                'credit_ok' => true,
                'external_ref' => 'Singapore External reference 3',
                'renewal_on' => '2026-12-25'
            ]
        );
        DistributionExtraParty::query()->updateOrCreate(
            ['account_name' => 'Distribution Extra party 4 · Haruto Kim Amberpoint · Amberpoint'],
            [
                'account_name' => 'Distribution Extra party 4 · Haruto Kim Amberpoint · Amberpoint',
                'phone_no' => 'Singapore Phone 4',
                'city_name' => 'Haruto Kim Amberpoint',
                'credit_ok' => false,
                'external_ref' => 'Singapore External reference 4',
                'renewal_on' => '2026-12-26'
            ]
        );
        DistributionExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Distribution Extra cash 1 · Linh Park Amberpoint · Amberpoint'],
            [
                'reference_code' => 'Distribution Extra cash 1 · Linh Park Amberpoint · Amberpoint',
                'currency_code' => 'Singapore Currency 1',
                'late_fee' => 3009.00,
                'approved_flag' => true,
                'tax_amount' => 3009.00,
                'money_state' => 'draft'
            ]
        );
        DistributionExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Distribution Extra cash 2 · Jiwoo Kim Amberpoint · Amberpoint'],
            [
                'reference_code' => 'Distribution Extra cash 2 · Jiwoo Kim Amberpoint · Amberpoint',
                'currency_code' => 'Singapore Currency 2',
                'late_fee' => 3033.00,
                'approved_flag' => false,
                'tax_amount' => 3033.00,
                'money_state' => 'sent'
            ]
        );
        DistributionExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Distribution Extra cash 3 · An Park Amberpoint · Amberpoint'],
            [
                'reference_code' => 'Distribution Extra cash 3 · An Park Amberpoint · Amberpoint',
                'currency_code' => 'Singapore Currency 3',
                'late_fee' => 3057.00,
                'approved_flag' => true,
                'tax_amount' => 3057.00,
                'money_state' => 'partial'
            ]
        );
        DistributionExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Distribution Extra cash 4 · Riku Kim Amberpoint · Amberpoint'],
            [
                'reference_code' => 'Distribution Extra cash 4 · Riku Kim Amberpoint · Amberpoint',
                'currency_code' => 'Singapore Currency 4',
                'late_fee' => 3081.00,
                'approved_flag' => false,
                'tax_amount' => 3081.00,
                'money_state' => 'paid'
            ]
        );
        DistributionExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Distribution Extra crew 1 · Hana Park Amberpoint · Amberpoint'],
            [
                'station_name' => 'Distribution Extra crew 1 · Hana Park Amberpoint · Amberpoint',
                'review_on' => '2026-12-23',
                'overtime_ok' => true,
                'badge_code' => 'Singapore Badge 1',
                'emergency_name' => 'Hana Park Amberpoint',
                'hours_week' => 15
            ]
        );
        DistributionExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Distribution Extra crew 2 · Kenji Kim Amberpoint · Amberpoint'],
            [
                'station_name' => 'Distribution Extra crew 2 · Kenji Kim Amberpoint · Amberpoint',
                'review_on' => '2026-12-24',
                'overtime_ok' => false,
                'badge_code' => 'Singapore Badge 2',
                'emergency_name' => 'Kenji Kim Amberpoint',
                'hours_week' => 20
            ]
        );
        DistributionExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Distribution Extra crew 3 · Mei Park Amberpoint · Amberpoint'],
            [
                'station_name' => 'Distribution Extra crew 3 · Mei Park Amberpoint · Amberpoint',
                'review_on' => '2026-12-25',
                'overtime_ok' => true,
                'badge_code' => 'Singapore Badge 3',
                'emergency_name' => 'Mei Park Amberpoint',
                'hours_week' => 25
            ]
        );
        DistributionExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Distribution Extra crew 4 · Sora Kim Amberpoint · Amberpoint'],
            [
                'station_name' => 'Distribution Extra crew 4 · Sora Kim Amberpoint · Amberpoint',
                'review_on' => '2026-12-26',
                'overtime_ok' => false,
                'badge_code' => 'Singapore Badge 4',
                'emergency_name' => 'Sora Kim Amberpoint',
                'hours_week' => 30
            ]
        );
        DistributionExtraSupply::query()->updateOrCreate(
            ['supplier_name' => 'Distribution Extra supply 1 · Minh Park Amberpoint · Amberpoint'],
            [
                'supplier_name' => 'Distribution Extra supply 1 · Minh Park Amberpoint · Amberpoint',
                'item_name' => 'Minh Park Amberpoint',
                'sku_code' => 'Singapore Supplier SKU 1',
                'pack_qty' => 15,
                'lead_days' => 15,
                'preferred' => true
            ]
        );
        DistributionExtraSupply::query()->updateOrCreate(
            ['supplier_name' => 'Distribution Extra supply 2 · Aya Kim Amberpoint · Amberpoint'],
            [
                'supplier_name' => 'Distribution Extra supply 2 · Aya Kim Amberpoint · Amberpoint',
                'item_name' => 'Aya Kim Amberpoint',
                'sku_code' => 'Singapore Supplier SKU 2',
                'pack_qty' => 20,
                'lead_days' => 20,
                'preferred' => false
            ]
        );
        DistributionExtraSupply::query()->updateOrCreate(
            ['supplier_name' => 'Distribution Extra supply 3 · Wei Park Amberpoint · Amberpoint'],
            [
                'supplier_name' => 'Distribution Extra supply 3 · Wei Park Amberpoint · Amberpoint',
                'item_name' => 'Wei Park Amberpoint',
                'sku_code' => 'Singapore Supplier SKU 3',
                'pack_qty' => 25,
                'lead_days' => 25,
                'preferred' => true
            ]
        );
        DistributionExtraSupply::query()->updateOrCreate(
            ['supplier_name' => 'Distribution Extra supply 4 · Haruto Kim Amberpoint · Amberpoint'],
            [
                'supplier_name' => 'Distribution Extra supply 4 · Haruto Kim Amberpoint · Amberpoint',
                'item_name' => 'Haruto Kim Amberpoint',
                'sku_code' => 'Singapore Supplier SKU 4',
                'pack_qty' => 30,
                'lead_days' => 30,
                'preferred' => false
            ]
        );
        DistributionExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Distribution Extra diary 1 · Linh Park Amberpoint · Amberpoint'],
            [
                'entry_title' => 'Distribution Extra diary 1 · Linh Park Amberpoint · Amberpoint',
                'happened_on' => '2026-12-23',
                'happened_at' => '2026-12-23 08:15:00',
                'follow_up_on' => '2026-12-23',
                'severity' => 'info',
                'next_step' => 'Singapore Next step 1'
            ]
        );
        DistributionExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Distribution Extra diary 2 · Jiwoo Kim Amberpoint · Amberpoint'],
            [
                'entry_title' => 'Distribution Extra diary 2 · Jiwoo Kim Amberpoint · Amberpoint',
                'happened_on' => '2026-12-24',
                'happened_at' => '2026-12-24 09:15:00',
                'follow_up_on' => '2026-12-24',
                'severity' => 'watch',
                'next_step' => 'Singapore Next step 2'
            ]
        );
        DistributionExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Distribution Extra diary 3 · An Park Amberpoint · Amberpoint'],
            [
                'entry_title' => 'Distribution Extra diary 3 · An Park Amberpoint · Amberpoint',
                'happened_on' => '2026-12-25',
                'happened_at' => '2026-12-25 10:15:00',
                'follow_up_on' => '2026-12-25',
                'severity' => 'act',
                'next_step' => 'Singapore Next step 3'
            ]
        );
        DistributionExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Distribution Extra diary 4 · Riku Kim Amberpoint · Amberpoint'],
            [
                'entry_title' => 'Distribution Extra diary 4 · Riku Kim Amberpoint · Amberpoint',
                'happened_on' => '2026-12-26',
                'happened_at' => '2026-12-26 11:15:00',
                'follow_up_on' => '2026-12-26',
                'severity' => 'stop',
                'next_step' => 'Singapore Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'distribution-extra-open'],
            [
                'title' => 'How Amberpoint opens Distribution Extra',
                'excerpt' => 'Distribution Extra is the operating desk Amberpoint uses in Singapore for local business work: customers, stock, money, and the people on the desk.',
                'body' => 'Amberpoint in Singapore runs Distribution Extra from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'distribution-extra-monday'],
            [
                'title' => 'Distribution Extra Monday checklist',
                'category' => 'local business',
                'body' => 'Open Distribution Extra, then Money · Amberpoint, then Diary · Amberpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
