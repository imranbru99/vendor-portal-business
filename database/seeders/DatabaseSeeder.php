<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VendorPortalBusinessRecord;
use App\Models\VendorPortalBusinessParty;
use App\Models\VendorPortalBusinessCash;
use App\Models\VendorPortalBusinessCrew;
use App\Models\VendorPortalBusinessSupply;
use App\Models\VendorPortalBusinessDiary;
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
                'name' => 'Boldwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000966',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vendor-portal-business.test'],
            [
                'name' => 'Elena Rossi Boldwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000009661',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@vendor-portal-business.test'],
            [
                'name' => 'Jonas Berg Boldwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000009662',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldwest',
            'legal_name' => 'Boldwest Vendor Portal Business',
            'tagline' => 'Vendor Portal Business in Auckland',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '1066 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000966',
            'company_email' => 'hello@vendor-portal-business.test',
            'whatsapp' => '6400000966',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'BOLD-0966',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                VendorPortalBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Vendor Portal Business record 1 · Elena Rossi Boldwest · Boldwest'],
            [
                'job_title' => 'Vendor Portal Business record 1 · Elena Rossi Boldwest · Boldwest',
                'booked_for' => '2026-12-22 08:15:00',
                'due_on' => '2026-12-22',
                'reference_code' => 'Auckland Reference 1',
                'quantity_count' => 68,
                'condition_note' => 'Vendor Portal Business record 1 · Elena Rossi Boldwest · Boldwest is a local business row for Boldwest in Auckland, New Zealand. The amount on this row is 3994.00 NZD. It belongs on the Vendor Portal Business book and is not reused by another application.'
            ]
        );
        VendorPortalBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Vendor Portal Business record 2 · Jonas Berg Boldwest · Boldwest'],
            [
                'job_title' => 'Vendor Portal Business record 2 · Jonas Berg Boldwest · Boldwest',
                'booked_for' => '2026-12-23 09:15:00',
                'due_on' => '2026-12-23',
                'reference_code' => 'Auckland Reference 2',
                'quantity_count' => 73,
                'condition_note' => 'Vendor Portal Business record 2 · Jonas Berg Boldwest · Boldwest is a local business row for Boldwest in Auckland, New Zealand. The amount on this row is 4018.00 NZD. It belongs on the Vendor Portal Business book and is not reused by another application.'
            ]
        );
        VendorPortalBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Vendor Portal Business record 3 · Ines Rossi Boldwest · Boldwest'],
            [
                'job_title' => 'Vendor Portal Business record 3 · Ines Rossi Boldwest · Boldwest',
                'booked_for' => '2026-12-24 10:15:00',
                'due_on' => '2026-12-24',
                'reference_code' => 'Auckland Reference 3',
                'quantity_count' => 78,
                'condition_note' => 'Vendor Portal Business record 3 · Ines Rossi Boldwest · Boldwest is a local business row for Boldwest in Auckland, New Zealand. The amount on this row is 4042.00 NZD. It belongs on the Vendor Portal Business book and is not reused by another application.'
            ]
        );
        VendorPortalBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Vendor Portal Business record 4 · Hugo Berg Boldwest · Boldwest'],
            [
                'job_title' => 'Vendor Portal Business record 4 · Hugo Berg Boldwest · Boldwest',
                'booked_for' => '2026-12-25 11:15:00',
                'due_on' => '2026-12-25',
                'reference_code' => 'Auckland Reference 4',
                'quantity_count' => 83,
                'condition_note' => 'Vendor Portal Business record 4 · Hugo Berg Boldwest · Boldwest is a local business row for Boldwest in Auckland, New Zealand. The amount on this row is 4066.00 NZD. It belongs on the Vendor Portal Business book and is not reused by another application.'
            ]
        );
        VendorPortalBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Vendor Portal Business party 1 · Greta Rossi Boldwest · Boldwest'],
            [
                'account_name' => 'Vendor Portal Business party 1 · Greta Rossi Boldwest · Boldwest',
                'phone_no' => 'Auckland Phone 1',
                'city_name' => 'Greta Rossi Boldwest',
                'channel_name' => 'Greta Rossi Boldwest',
                'quantity_count' => 68,
                'tax_amount' => 4005.00
            ]
        );
        VendorPortalBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Vendor Portal Business party 2 · Luca Berg Boldwest · Boldwest'],
            [
                'account_name' => 'Vendor Portal Business party 2 · Luca Berg Boldwest · Boldwest',
                'phone_no' => 'Auckland Phone 2',
                'city_name' => 'Luca Berg Boldwest',
                'channel_name' => 'Luca Berg Boldwest',
                'quantity_count' => 73,
                'tax_amount' => 4029.00
            ]
        );
        VendorPortalBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Vendor Portal Business party 3 · Freya Rossi Boldwest · Boldwest'],
            [
                'account_name' => 'Vendor Portal Business party 3 · Freya Rossi Boldwest · Boldwest',
                'phone_no' => 'Auckland Phone 3',
                'city_name' => 'Freya Rossi Boldwest',
                'channel_name' => 'Freya Rossi Boldwest',
                'quantity_count' => 78,
                'tax_amount' => 4053.00
            ]
        );
        VendorPortalBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Vendor Portal Business party 4 · Mateo Berg Boldwest · Boldwest'],
            [
                'account_name' => 'Vendor Portal Business party 4 · Mateo Berg Boldwest · Boldwest',
                'phone_no' => 'Auckland Phone 4',
                'city_name' => 'Mateo Berg Boldwest',
                'channel_name' => 'Mateo Berg Boldwest',
                'quantity_count' => 83,
                'tax_amount' => 4077.00
            ]
        );
        VendorPortalBusinessCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Portal Business cash 1 · Clara Rossi Boldwest · Boldwest'],
            [
                'money_title' => 'Vendor Portal Business cash 1 · Clara Rossi Boldwest · Boldwest',
                'payer_name' => 'Clara Rossi Boldwest',
                'net_amount' => 4016.00,
                'chase_on' => '2026-12-22',
                'receipt_sent' => true,
                'currency_code' => 'Auckland Currency 1'
            ]
        );
        VendorPortalBusinessCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Portal Business cash 2 · Soren Berg Boldwest · Boldwest'],
            [
                'money_title' => 'Vendor Portal Business cash 2 · Soren Berg Boldwest · Boldwest',
                'payer_name' => 'Soren Berg Boldwest',
                'net_amount' => 4040.00,
                'chase_on' => '2026-12-23',
                'receipt_sent' => false,
                'currency_code' => 'Auckland Currency 2'
            ]
        );
        VendorPortalBusinessCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Portal Business cash 3 · Petra Rossi Boldwest · Boldwest'],
            [
                'money_title' => 'Vendor Portal Business cash 3 · Petra Rossi Boldwest · Boldwest',
                'payer_name' => 'Petra Rossi Boldwest',
                'net_amount' => 4064.00,
                'chase_on' => '2026-12-24',
                'receipt_sent' => true,
                'currency_code' => 'Auckland Currency 3'
            ]
        );
        VendorPortalBusinessCash::query()->updateOrCreate(
            ['money_title' => 'Vendor Portal Business cash 4 · Nolan Berg Boldwest · Boldwest'],
            [
                'money_title' => 'Vendor Portal Business cash 4 · Nolan Berg Boldwest · Boldwest',
                'payer_name' => 'Nolan Berg Boldwest',
                'net_amount' => 4088.00,
                'chase_on' => '2026-12-25',
                'receipt_sent' => false,
                'currency_code' => 'Auckland Currency 4'
            ]
        );
        VendorPortalBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Portal Business crew 1 · Elena Rossi Boldwest · Boldwest'],
            [
                'crew_name' => 'Vendor Portal Business crew 1 · Elena Rossi Boldwest · Boldwest',
                'role_title' => 'Auckland Role title 1',
                'hired_on' => '2026-12-22',
                'overtime_ok' => true,
                'badge_code' => 'Auckland Badge 1',
                'emergency_name' => 'Elena Rossi Boldwest'
            ]
        );
        VendorPortalBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Portal Business crew 2 · Jonas Berg Boldwest · Boldwest'],
            [
                'crew_name' => 'Vendor Portal Business crew 2 · Jonas Berg Boldwest · Boldwest',
                'role_title' => 'Auckland Role title 2',
                'hired_on' => '2026-12-23',
                'overtime_ok' => false,
                'badge_code' => 'Auckland Badge 2',
                'emergency_name' => 'Jonas Berg Boldwest'
            ]
        );
        VendorPortalBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Portal Business crew 3 · Ines Rossi Boldwest · Boldwest'],
            [
                'crew_name' => 'Vendor Portal Business crew 3 · Ines Rossi Boldwest · Boldwest',
                'role_title' => 'Auckland Role title 3',
                'hired_on' => '2026-12-24',
                'overtime_ok' => true,
                'badge_code' => 'Auckland Badge 3',
                'emergency_name' => 'Ines Rossi Boldwest'
            ]
        );
        VendorPortalBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'Vendor Portal Business crew 4 · Hugo Berg Boldwest · Boldwest'],
            [
                'crew_name' => 'Vendor Portal Business crew 4 · Hugo Berg Boldwest · Boldwest',
                'role_title' => 'Auckland Role title 4',
                'hired_on' => '2026-12-25',
                'overtime_ok' => false,
                'badge_code' => 'Auckland Badge 4',
                'emergency_name' => 'Hugo Berg Boldwest'
            ]
        );
        VendorPortalBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Portal Business supply 1 · Greta Rossi Boldwest · Boldwest'],
            [
                'supplier_name' => 'Vendor Portal Business supply 1 · Greta Rossi Boldwest · Boldwest',
                'item_name' => 'Greta Rossi Boldwest',
                'preferred' => true,
                'contract_until' => '2026-12-22',
                'quality_ok' => true,
                'tax_number' => 'Auckland Tax number 1'
            ]
        );
        VendorPortalBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Portal Business supply 2 · Luca Berg Boldwest · Boldwest'],
            [
                'supplier_name' => 'Vendor Portal Business supply 2 · Luca Berg Boldwest · Boldwest',
                'item_name' => 'Luca Berg Boldwest',
                'preferred' => false,
                'contract_until' => '2026-12-23',
                'quality_ok' => false,
                'tax_number' => 'Auckland Tax number 2'
            ]
        );
        VendorPortalBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Portal Business supply 3 · Freya Rossi Boldwest · Boldwest'],
            [
                'supplier_name' => 'Vendor Portal Business supply 3 · Freya Rossi Boldwest · Boldwest',
                'item_name' => 'Freya Rossi Boldwest',
                'preferred' => true,
                'contract_until' => '2026-12-24',
                'quality_ok' => true,
                'tax_number' => 'Auckland Tax number 3'
            ]
        );
        VendorPortalBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'Vendor Portal Business supply 4 · Mateo Berg Boldwest · Boldwest'],
            [
                'supplier_name' => 'Vendor Portal Business supply 4 · Mateo Berg Boldwest · Boldwest',
                'item_name' => 'Mateo Berg Boldwest',
                'preferred' => false,
                'contract_until' => '2026-12-25',
                'quality_ok' => false,
                'tax_number' => 'Auckland Tax number 4'
            ]
        );
        VendorPortalBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Portal Business diary 1 · Clara Rossi Boldwest · Boldwest'],
            [
                'entry_title' => 'Vendor Portal Business diary 1 · Clara Rossi Boldwest · Boldwest',
                'happened_at' => '2026-12-22 08:15:00',
                'owner_name' => 'Clara Rossi Boldwest',
                'location_name' => 'Clara Rossi Boldwest',
                'attachment_ref' => 'Auckland File reference 1',
                'next_step' => 'Auckland Next step 1'
            ]
        );
        VendorPortalBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Portal Business diary 2 · Soren Berg Boldwest · Boldwest'],
            [
                'entry_title' => 'Vendor Portal Business diary 2 · Soren Berg Boldwest · Boldwest',
                'happened_at' => '2026-12-23 09:15:00',
                'owner_name' => 'Soren Berg Boldwest',
                'location_name' => 'Soren Berg Boldwest',
                'attachment_ref' => 'Auckland File reference 2',
                'next_step' => 'Auckland Next step 2'
            ]
        );
        VendorPortalBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Portal Business diary 3 · Petra Rossi Boldwest · Boldwest'],
            [
                'entry_title' => 'Vendor Portal Business diary 3 · Petra Rossi Boldwest · Boldwest',
                'happened_at' => '2026-12-24 10:15:00',
                'owner_name' => 'Petra Rossi Boldwest',
                'location_name' => 'Petra Rossi Boldwest',
                'attachment_ref' => 'Auckland File reference 3',
                'next_step' => 'Auckland Next step 3'
            ]
        );
        VendorPortalBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'Vendor Portal Business diary 4 · Nolan Berg Boldwest · Boldwest'],
            [
                'entry_title' => 'Vendor Portal Business diary 4 · Nolan Berg Boldwest · Boldwest',
                'happened_at' => '2026-12-25 11:15:00',
                'owner_name' => 'Nolan Berg Boldwest',
                'location_name' => 'Nolan Berg Boldwest',
                'attachment_ref' => 'Auckland File reference 4',
                'next_step' => 'Auckland Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'vendor-portal-business-open'],
            [
                'title' => 'How Boldwest opens Vendor Portal Business',
                'excerpt' => 'Auckland is where Boldwest put Vendor Portal Business. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Boldwest in Auckland runs Vendor Portal Business from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'vendor-portal-business-monday'],
            [
                'title' => 'Vendor Portal Business Monday checklist',
                'category' => 'local business',
                'body' => 'Open Vendor Portal Business, then Money · Boldwest, then Diary · Boldwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
