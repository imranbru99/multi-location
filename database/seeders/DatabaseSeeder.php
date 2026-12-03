<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiLocationRecord;
use App\Models\MultiLocationParty;
use App\Models\MultiLocationCash;
use App\Models\MultiLocationCrew;
use App\Models\MultiLocationSupply;
use App\Models\MultiLocationDiary;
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
                'name' => 'Amberwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8400000963',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-location.test'],
            [
                'name' => 'Hana Park Amberwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+84000009631',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-location.test'],
            [
                'name' => 'Kenji Kim Amberwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+84000009632',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberwest',
            'legal_name' => 'Amberwest Multi Location',
            'tagline' => 'Multi Location in Hanoi',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Vietnam',
            'city' => 'Hanoi',
            'currency' => 'VND',
            'address' => '1063 Pho Hue, Hanoi, Vietnam',
            'timezone' => 'Asia/Ho_Chi_Minh',
            'locale' => 'vi_VN',
            'company_phone' => '+8400000963',
            'company_email' => 'hello@multi-location.test',
            'whatsapp' => '8400000963',
            'service_area' => 'Hanoi, Vietnam',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'AMBE-0963',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiLocationRecord::query()->updateOrCreate(
            ['job_title' => 'Multi Location record 1 · Hana Park Amberwest · Amberwest'],
            [
                'job_title' => 'Multi Location record 1 · Hana Park Amberwest · Amberwest',
                'booked_for' => '2026-12-19 08:15:00',
                'due_on' => '2026-12-19',
                'reference_code' => 'Hanoi Reference 1',
                'opened_on' => '2026-12-19',
                'sequence_no' => 65
            ]
        );
        MultiLocationRecord::query()->updateOrCreate(
            ['job_title' => 'Multi Location record 2 · Kenji Kim Amberwest · Amberwest'],
            [
                'job_title' => 'Multi Location record 2 · Kenji Kim Amberwest · Amberwest',
                'booked_for' => '2026-12-20 09:15:00',
                'due_on' => '2026-12-20',
                'reference_code' => 'Hanoi Reference 2',
                'opened_on' => '2026-12-20',
                'sequence_no' => 70
            ]
        );
        MultiLocationRecord::query()->updateOrCreate(
            ['job_title' => 'Multi Location record 3 · Mei Park Amberwest · Amberwest'],
            [
                'job_title' => 'Multi Location record 3 · Mei Park Amberwest · Amberwest',
                'booked_for' => '2026-12-21 10:15:00',
                'due_on' => '2026-12-21',
                'reference_code' => 'Hanoi Reference 3',
                'opened_on' => '2026-12-21',
                'sequence_no' => 75
            ]
        );
        MultiLocationRecord::query()->updateOrCreate(
            ['job_title' => 'Multi Location record 4 · Sora Kim Amberwest · Amberwest'],
            [
                'job_title' => 'Multi Location record 4 · Sora Kim Amberwest · Amberwest',
                'booked_for' => '2026-12-22 11:15:00',
                'due_on' => '2026-12-22',
                'reference_code' => 'Hanoi Reference 4',
                'opened_on' => '2026-12-22',
                'sequence_no' => 80
            ]
        );
        MultiLocationParty::query()->updateOrCreate(
            ['account_name' => 'Multi Location party 1 · Minh Park Amberwest · Amberwest'],
            [
                'account_name' => 'Multi Location party 1 · Minh Park Amberwest · Amberwest',
                'phone_no' => 'Hanoi Phone 1',
                'city_name' => 'Minh Park Amberwest',
                'priority_band' => 'low',
                'window_end' => '2026-12-19 08:15:00',
                'approved_flag' => true
            ]
        );
        MultiLocationParty::query()->updateOrCreate(
            ['account_name' => 'Multi Location party 2 · Aya Kim Amberwest · Amberwest'],
            [
                'account_name' => 'Multi Location party 2 · Aya Kim Amberwest · Amberwest',
                'phone_no' => 'Hanoi Phone 2',
                'city_name' => 'Aya Kim Amberwest',
                'priority_band' => 'normal',
                'window_end' => '2026-12-20 09:15:00',
                'approved_flag' => false
            ]
        );
        MultiLocationParty::query()->updateOrCreate(
            ['account_name' => 'Multi Location party 3 · Wei Park Amberwest · Amberwest'],
            [
                'account_name' => 'Multi Location party 3 · Wei Park Amberwest · Amberwest',
                'phone_no' => 'Hanoi Phone 3',
                'city_name' => 'Wei Park Amberwest',
                'priority_band' => 'high',
                'window_end' => '2026-12-21 10:15:00',
                'approved_flag' => true
            ]
        );
        MultiLocationParty::query()->updateOrCreate(
            ['account_name' => 'Multi Location party 4 · Haruto Kim Amberwest · Amberwest'],
            [
                'account_name' => 'Multi Location party 4 · Haruto Kim Amberwest · Amberwest',
                'phone_no' => 'Hanoi Phone 4',
                'city_name' => 'Haruto Kim Amberwest',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-22 11:15:00',
                'approved_flag' => false
            ]
        );
        MultiLocationCash::query()->updateOrCreate(
            ['money_title' => 'Multi Location cash 1 · Linh Park Amberwest · Amberwest'],
            [
                'money_title' => 'Multi Location cash 1 · Linh Park Amberwest · Amberwest',
                'payer_name' => 'Linh Park Amberwest',
                'net_amount' => 3959.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-19',
                'receipt_sent' => true
            ]
        );
        MultiLocationCash::query()->updateOrCreate(
            ['money_title' => 'Multi Location cash 2 · Jiwoo Kim Amberwest · Amberwest'],
            [
                'money_title' => 'Multi Location cash 2 · Jiwoo Kim Amberwest · Amberwest',
                'payer_name' => 'Jiwoo Kim Amberwest',
                'net_amount' => 3983.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-20',
                'receipt_sent' => false
            ]
        );
        MultiLocationCash::query()->updateOrCreate(
            ['money_title' => 'Multi Location cash 3 · An Park Amberwest · Amberwest'],
            [
                'money_title' => 'Multi Location cash 3 · An Park Amberwest · Amberwest',
                'payer_name' => 'An Park Amberwest',
                'net_amount' => 4007.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-21',
                'receipt_sent' => true
            ]
        );
        MultiLocationCash::query()->updateOrCreate(
            ['money_title' => 'Multi Location cash 4 · Riku Kim Amberwest · Amberwest'],
            [
                'money_title' => 'Multi Location cash 4 · Riku Kim Amberwest · Amberwest',
                'payer_name' => 'Riku Kim Amberwest',
                'net_amount' => 4031.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-22',
                'receipt_sent' => false
            ]
        );
        MultiLocationCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Location crew 1 · Hana Park Amberwest · Amberwest'],
            [
                'crew_name' => 'Multi Location crew 1 · Hana Park Amberwest · Amberwest',
                'role_title' => 'Hanoi Role title 1',
                'hired_on' => '2026-12-19',
                'active_crew' => true,
                'badge_code' => 'Hanoi Badge 1',
                'language_name' => 'Hana Park Amberwest'
            ]
        );
        MultiLocationCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Location crew 2 · Kenji Kim Amberwest · Amberwest'],
            [
                'crew_name' => 'Multi Location crew 2 · Kenji Kim Amberwest · Amberwest',
                'role_title' => 'Hanoi Role title 2',
                'hired_on' => '2026-12-20',
                'active_crew' => false,
                'badge_code' => 'Hanoi Badge 2',
                'language_name' => 'Kenji Kim Amberwest'
            ]
        );
        MultiLocationCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Location crew 3 · Mei Park Amberwest · Amberwest'],
            [
                'crew_name' => 'Multi Location crew 3 · Mei Park Amberwest · Amberwest',
                'role_title' => 'Hanoi Role title 3',
                'hired_on' => '2026-12-21',
                'active_crew' => true,
                'badge_code' => 'Hanoi Badge 3',
                'language_name' => 'Mei Park Amberwest'
            ]
        );
        MultiLocationCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Location crew 4 · Sora Kim Amberwest · Amberwest'],
            [
                'crew_name' => 'Multi Location crew 4 · Sora Kim Amberwest · Amberwest',
                'role_title' => 'Hanoi Role title 4',
                'hired_on' => '2026-12-22',
                'active_crew' => false,
                'badge_code' => 'Hanoi Badge 4',
                'language_name' => 'Sora Kim Amberwest'
            ]
        );
        MultiLocationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Location supply 1 · Minh Park Amberwest · Amberwest'],
            [
                'supplier_name' => 'Multi Location supply 1 · Minh Park Amberwest · Amberwest',
                'item_name' => 'Minh Park Amberwest',
                'next_delivery' => '2026-12-19',
                'contract_until' => '2026-12-19',
                'supply_note' => 'Multi Location supply 1 · Minh Park Amberwest · Amberwest is a local business row for Amberwest in Hanoi, Vietnam. The amount on this row is 3981.00 VND. It belongs on the Suppliers · Multi Location book and is not reused by another application.',
                'tax_number' => 'Hanoi Tax number 1'
            ]
        );
        MultiLocationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Location supply 2 · Aya Kim Amberwest · Amberwest'],
            [
                'supplier_name' => 'Multi Location supply 2 · Aya Kim Amberwest · Amberwest',
                'item_name' => 'Aya Kim Amberwest',
                'next_delivery' => '2026-12-20',
                'contract_until' => '2026-12-20',
                'supply_note' => 'Multi Location supply 2 · Aya Kim Amberwest · Amberwest is a local business row for Amberwest in Hanoi, Vietnam. The amount on this row is 4005.00 VND. It belongs on the Suppliers · Multi Location book and is not reused by another application.',
                'tax_number' => 'Hanoi Tax number 2'
            ]
        );
        MultiLocationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Location supply 3 · Wei Park Amberwest · Amberwest'],
            [
                'supplier_name' => 'Multi Location supply 3 · Wei Park Amberwest · Amberwest',
                'item_name' => 'Wei Park Amberwest',
                'next_delivery' => '2026-12-21',
                'contract_until' => '2026-12-21',
                'supply_note' => 'Multi Location supply 3 · Wei Park Amberwest · Amberwest is a local business row for Amberwest in Hanoi, Vietnam. The amount on this row is 4029.00 VND. It belongs on the Suppliers · Multi Location book and is not reused by another application.',
                'tax_number' => 'Hanoi Tax number 3'
            ]
        );
        MultiLocationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Location supply 4 · Haruto Kim Amberwest · Amberwest'],
            [
                'supplier_name' => 'Multi Location supply 4 · Haruto Kim Amberwest · Amberwest',
                'item_name' => 'Haruto Kim Amberwest',
                'next_delivery' => '2026-12-22',
                'contract_until' => '2026-12-22',
                'supply_note' => 'Multi Location supply 4 · Haruto Kim Amberwest · Amberwest is a local business row for Amberwest in Hanoi, Vietnam. The amount on this row is 4053.00 VND. It belongs on the Suppliers · Multi Location book and is not reused by another application.',
                'tax_number' => 'Hanoi Tax number 4'
            ]
        );
        MultiLocationDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Location diary 1 · Linh Park Amberwest · Amberwest'],
            [
                'entry_title' => 'Multi Location diary 1 · Linh Park Amberwest · Amberwest',
                'happened_on' => '2026-12-19',
                'attachment_ref' => 'Hanoi File reference 1',
                'cost_impact' => 3992.00,
                'public_flag' => true,
                'diary_note' => 'Multi Location diary 1 · Linh Park Amberwest · Amberwest is a local business row for Amberwest in Hanoi, Vietnam. The amount on this row is 3992.00 VND. It belongs on the Diary · Amberwest book and is not reused by another application.'
            ]
        );
        MultiLocationDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Location diary 2 · Jiwoo Kim Amberwest · Amberwest'],
            [
                'entry_title' => 'Multi Location diary 2 · Jiwoo Kim Amberwest · Amberwest',
                'happened_on' => '2026-12-20',
                'attachment_ref' => 'Hanoi File reference 2',
                'cost_impact' => 4016.00,
                'public_flag' => false,
                'diary_note' => 'Multi Location diary 2 · Jiwoo Kim Amberwest · Amberwest is a local business row for Amberwest in Hanoi, Vietnam. The amount on this row is 4016.00 VND. It belongs on the Diary · Amberwest book and is not reused by another application.'
            ]
        );
        MultiLocationDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Location diary 3 · An Park Amberwest · Amberwest'],
            [
                'entry_title' => 'Multi Location diary 3 · An Park Amberwest · Amberwest',
                'happened_on' => '2026-12-21',
                'attachment_ref' => 'Hanoi File reference 3',
                'cost_impact' => 4040.00,
                'public_flag' => true,
                'diary_note' => 'Multi Location diary 3 · An Park Amberwest · Amberwest is a local business row for Amberwest in Hanoi, Vietnam. The amount on this row is 4040.00 VND. It belongs on the Diary · Amberwest book and is not reused by another application.'
            ]
        );
        MultiLocationDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Location diary 4 · Riku Kim Amberwest · Amberwest'],
            [
                'entry_title' => 'Multi Location diary 4 · Riku Kim Amberwest · Amberwest',
                'happened_on' => '2026-12-22',
                'attachment_ref' => 'Hanoi File reference 4',
                'cost_impact' => 4064.00,
                'public_flag' => false,
                'diary_note' => 'Multi Location diary 4 · Riku Kim Amberwest · Amberwest is a local business row for Amberwest in Hanoi, Vietnam. The amount on this row is 4064.00 VND. It belongs on the Diary · Amberwest book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-location-open'],
            [
                'title' => 'How Amberwest opens Multi Location',
                'excerpt' => 'Amberwest keeps Multi Location on one screen so a local business team in Hanoi can see jobs, stock, and cash together.',
                'body' => 'Amberwest in Hanoi runs Multi Location from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-location-monday'],
            [
                'title' => 'Multi Location Monday checklist',
                'category' => 'local business',
                'body' => 'Open Multi Location, then Money · Amberwest, then Diary · Amberwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
