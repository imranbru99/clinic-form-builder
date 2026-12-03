<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicFormBuilderRecord;
use App\Models\ClinicFormBuilderParty;
use App\Models\ClinicFormBuilderCash;
use App\Models\ClinicFormBuilderCrew;
use App\Models\ClinicFormBuilderSupply;
use App\Models\ClinicFormBuilderDiary;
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
                'name' => 'Boldandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000316',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-form-builder.test'],
            [
                'name' => 'Hana Suzuki Boldandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000003161',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-form-builder.test'],
            [
                'name' => 'Kenji Sato Boldandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000003162',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldandco',
            'legal_name' => 'Boldandco Clinic Form Builder',
            'tagline' => 'Clinic Form Builder in Penang',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '416 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000316',
            'company_email' => 'hello@clinic-form-builder.test',
            'whatsapp' => '6000000316',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'BOLD-0316',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicFormBuilderRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Form Builder record 1 · Hana Suzuki Boldandco · Boldandco'],
            [
                'chart_no' => 'Clinic Form Builder record 1 · Hana Suzuki Boldandco · Boldandco',
                'clinician_name' => 'Hana Suzuki Boldandco',
                'fee_amount' => 1244.00,
                'opened_on' => '2026-12-20',
                'money_amount' => 1244.00,
                'external_ref' => 'Penang External reference 1'
            ]
        );
        ClinicFormBuilderRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Form Builder record 2 · Kenji Sato Boldandco · Boldandco'],
            [
                'chart_no' => 'Clinic Form Builder record 2 · Kenji Sato Boldandco · Boldandco',
                'clinician_name' => 'Kenji Sato Boldandco',
                'fee_amount' => 1268.00,
                'opened_on' => '2026-12-21',
                'money_amount' => 1268.00,
                'external_ref' => 'Penang External reference 2'
            ]
        );
        ClinicFormBuilderRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Form Builder record 3 · Mei Suzuki Boldandco · Boldandco'],
            [
                'chart_no' => 'Clinic Form Builder record 3 · Mei Suzuki Boldandco · Boldandco',
                'clinician_name' => 'Mei Suzuki Boldandco',
                'fee_amount' => 1292.00,
                'opened_on' => '2026-12-22',
                'money_amount' => 1292.00,
                'external_ref' => 'Penang External reference 3'
            ]
        );
        ClinicFormBuilderRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Form Builder record 4 · Sora Sato Boldandco · Boldandco'],
            [
                'chart_no' => 'Clinic Form Builder record 4 · Sora Sato Boldandco · Boldandco',
                'clinician_name' => 'Sora Sato Boldandco',
                'fee_amount' => 1316.00,
                'opened_on' => '2026-12-23',
                'money_amount' => 1316.00,
                'external_ref' => 'Penang External reference 4'
            ]
        );
        ClinicFormBuilderParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Form Builder party 1 · Minh Suzuki Boldandco · Boldandco'],
            [
                'patient_name' => 'Clinic Form Builder party 1 · Minh Suzuki Boldandco · Boldandco',
                'chart_no' => 'Penang Chart 1',
                'visit_count' => 48,
                'next_visit' => '2026-12-20',
                'contact_name' => 'Minh Suzuki Boldandco',
                'priority_band' => 'low'
            ]
        );
        ClinicFormBuilderParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Form Builder party 2 · Aya Sato Boldandco · Boldandco'],
            [
                'patient_name' => 'Clinic Form Builder party 2 · Aya Sato Boldandco · Boldandco',
                'chart_no' => 'Penang Chart 2',
                'visit_count' => 53,
                'next_visit' => '2026-12-21',
                'contact_name' => 'Aya Sato Boldandco',
                'priority_band' => 'normal'
            ]
        );
        ClinicFormBuilderParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Form Builder party 3 · Wei Suzuki Boldandco · Boldandco'],
            [
                'patient_name' => 'Clinic Form Builder party 3 · Wei Suzuki Boldandco · Boldandco',
                'chart_no' => 'Penang Chart 3',
                'visit_count' => 58,
                'next_visit' => '2026-12-22',
                'contact_name' => 'Wei Suzuki Boldandco',
                'priority_band' => 'high'
            ]
        );
        ClinicFormBuilderParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Form Builder party 4 · Haruto Sato Boldandco · Boldandco'],
            [
                'patient_name' => 'Clinic Form Builder party 4 · Haruto Sato Boldandco · Boldandco',
                'chart_no' => 'Penang Chart 4',
                'visit_count' => 63,
                'next_visit' => '2026-12-23',
                'contact_name' => 'Haruto Sato Boldandco',
                'priority_band' => 'urgent'
            ]
        );
        ClinicFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Form Builder cash 1 · Linh Suzuki Boldandco · Boldandco'],
            [
                'currency_code' => 'Clinic Form Builder cash 1 · Linh Suzuki Boldandco · Boldandco',
                'late_fee' => 1266.00,
                'money_note' => 'Clinic Form Builder cash 1 · Linh Suzuki Boldandco · Boldandco is a healthcare row for Boldandco in Penang, Malaysia. The amount on this row is 1266.00 MYR. It belongs on the Money · Boldandco book and is not reused by another application.',
                'issued_on' => '2026-12-20',
                'net_amount' => 1266.00,
                'tax_amount' => 1266.00
            ]
        );
        ClinicFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Form Builder cash 2 · Jiwoo Sato Boldandco · Boldandco'],
            [
                'currency_code' => 'Clinic Form Builder cash 2 · Jiwoo Sato Boldandco · Boldandco',
                'late_fee' => 1290.00,
                'money_note' => 'Clinic Form Builder cash 2 · Jiwoo Sato Boldandco · Boldandco is a healthcare row for Boldandco in Penang, Malaysia. The amount on this row is 1290.00 MYR. It belongs on the Money · Boldandco book and is not reused by another application.',
                'issued_on' => '2026-12-21',
                'net_amount' => 1290.00,
                'tax_amount' => 1290.00
            ]
        );
        ClinicFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Form Builder cash 3 · An Suzuki Boldandco · Boldandco'],
            [
                'currency_code' => 'Clinic Form Builder cash 3 · An Suzuki Boldandco · Boldandco',
                'late_fee' => 1314.00,
                'money_note' => 'Clinic Form Builder cash 3 · An Suzuki Boldandco · Boldandco is a healthcare row for Boldandco in Penang, Malaysia. The amount on this row is 1314.00 MYR. It belongs on the Money · Boldandco book and is not reused by another application.',
                'issued_on' => '2026-12-22',
                'net_amount' => 1314.00,
                'tax_amount' => 1314.00
            ]
        );
        ClinicFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Clinic Form Builder cash 4 · Riku Sato Boldandco · Boldandco'],
            [
                'currency_code' => 'Clinic Form Builder cash 4 · Riku Sato Boldandco · Boldandco',
                'late_fee' => 1338.00,
                'money_note' => 'Clinic Form Builder cash 4 · Riku Sato Boldandco · Boldandco is a healthcare row for Boldandco in Penang, Malaysia. The amount on this row is 1338.00 MYR. It belongs on the Money · Boldandco book and is not reused by another application.',
                'issued_on' => '2026-12-23',
                'net_amount' => 1338.00,
                'tax_amount' => 1338.00
            ]
        );
        ClinicFormBuilderCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Form Builder crew 1 · Hana Suzuki Boldandco · Boldandco'],
            [
                'phone_no' => 'Clinic Form Builder crew 1 · Hana Suzuki Boldandco · Boldandco',
                'active_crew' => true,
                'review_on' => '2026-12-20',
                'crew_note' => 'Clinic Form Builder crew 1 · Hana Suzuki Boldandco · Boldandco is a healthcare row for Boldandco in Penang, Malaysia. The amount on this row is 1277.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Hana Suzuki Boldandco',
                'shift_name' => 'open'
            ]
        );
        ClinicFormBuilderCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Form Builder crew 2 · Kenji Sato Boldandco · Boldandco'],
            [
                'phone_no' => 'Clinic Form Builder crew 2 · Kenji Sato Boldandco · Boldandco',
                'active_crew' => false,
                'review_on' => '2026-12-21',
                'crew_note' => 'Clinic Form Builder crew 2 · Kenji Sato Boldandco · Boldandco is a healthcare row for Boldandco in Penang, Malaysia. The amount on this row is 1301.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Kenji Sato Boldandco',
                'shift_name' => 'mid'
            ]
        );
        ClinicFormBuilderCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Form Builder crew 3 · Mei Suzuki Boldandco · Boldandco'],
            [
                'phone_no' => 'Clinic Form Builder crew 3 · Mei Suzuki Boldandco · Boldandco',
                'active_crew' => true,
                'review_on' => '2026-12-22',
                'crew_note' => 'Clinic Form Builder crew 3 · Mei Suzuki Boldandco · Boldandco is a healthcare row for Boldandco in Penang, Malaysia. The amount on this row is 1325.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Mei Suzuki Boldandco',
                'shift_name' => 'close'
            ]
        );
        ClinicFormBuilderCrew::query()->updateOrCreate(
            ['phone_no' => 'Clinic Form Builder crew 4 · Sora Sato Boldandco · Boldandco'],
            [
                'phone_no' => 'Clinic Form Builder crew 4 · Sora Sato Boldandco · Boldandco',
                'active_crew' => false,
                'review_on' => '2026-12-23',
                'crew_note' => 'Clinic Form Builder crew 4 · Sora Sato Boldandco · Boldandco is a healthcare row for Boldandco in Penang, Malaysia. The amount on this row is 1349.00 MYR. It belongs on the Crew · Penang book and is not reused by another application.',
                'language_name' => 'Sora Sato Boldandco',
                'shift_name' => 'night'
            ]
        );
        ClinicFormBuilderSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Form Builder supply 1 · Minh Suzuki Boldandco · Boldandco'],
            [
                'sku_code' => 'Clinic Form Builder supply 1 · Minh Suzuki Boldandco · Boldandco',
                'lead_days' => 48,
                'next_delivery' => '2026-12-20',
                'min_order' => 48,
                'contract_until' => '2026-12-20',
                'quality_ok' => true
            ]
        );
        ClinicFormBuilderSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Form Builder supply 2 · Aya Sato Boldandco · Boldandco'],
            [
                'sku_code' => 'Clinic Form Builder supply 2 · Aya Sato Boldandco · Boldandco',
                'lead_days' => 53,
                'next_delivery' => '2026-12-21',
                'min_order' => 53,
                'contract_until' => '2026-12-21',
                'quality_ok' => false
            ]
        );
        ClinicFormBuilderSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Form Builder supply 3 · Wei Suzuki Boldandco · Boldandco'],
            [
                'sku_code' => 'Clinic Form Builder supply 3 · Wei Suzuki Boldandco · Boldandco',
                'lead_days' => 58,
                'next_delivery' => '2026-12-22',
                'min_order' => 58,
                'contract_until' => '2026-12-22',
                'quality_ok' => true
            ]
        );
        ClinicFormBuilderSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Form Builder supply 4 · Haruto Sato Boldandco · Boldandco'],
            [
                'sku_code' => 'Clinic Form Builder supply 4 · Haruto Sato Boldandco · Boldandco',
                'lead_days' => 63,
                'next_delivery' => '2026-12-23',
                'min_order' => 63,
                'contract_until' => '2026-12-23',
                'quality_ok' => false
            ]
        );
        ClinicFormBuilderDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic Form Builder diary 1 · Linh Suzuki Boldandco · Boldandco'],
            [
                'witness_name' => 'Clinic Form Builder diary 1 · Linh Suzuki Boldandco · Boldandco',
                'attachment_ref' => 'Penang File reference 1',
                'cost_impact' => 1299.00,
                'next_step' => 'Penang Next step 1',
                'happened_at' => '2026-12-20 08:15:00',
                'follow_up_on' => '2026-12-20'
            ]
        );
        ClinicFormBuilderDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic Form Builder diary 2 · Jiwoo Sato Boldandco · Boldandco'],
            [
                'witness_name' => 'Clinic Form Builder diary 2 · Jiwoo Sato Boldandco · Boldandco',
                'attachment_ref' => 'Penang File reference 2',
                'cost_impact' => 1323.00,
                'next_step' => 'Penang Next step 2',
                'happened_at' => '2026-12-21 09:15:00',
                'follow_up_on' => '2026-12-21'
            ]
        );
        ClinicFormBuilderDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic Form Builder diary 3 · An Suzuki Boldandco · Boldandco'],
            [
                'witness_name' => 'Clinic Form Builder diary 3 · An Suzuki Boldandco · Boldandco',
                'attachment_ref' => 'Penang File reference 3',
                'cost_impact' => 1347.00,
                'next_step' => 'Penang Next step 3',
                'happened_at' => '2026-12-22 10:15:00',
                'follow_up_on' => '2026-12-22'
            ]
        );
        ClinicFormBuilderDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic Form Builder diary 4 · Riku Sato Boldandco · Boldandco'],
            [
                'witness_name' => 'Clinic Form Builder diary 4 · Riku Sato Boldandco · Boldandco',
                'attachment_ref' => 'Penang File reference 4',
                'cost_impact' => 1371.00,
                'next_step' => 'Penang Next step 4',
                'happened_at' => '2026-12-23 11:15:00',
                'follow_up_on' => '2026-12-23'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-form-builder-open'],
            [
                'title' => 'How Boldandco opens Clinic Form Builder',
                'excerpt' => 'Clinic Form Builder at Boldandco is how a Penang clinic opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Boldandco in Penang runs Clinic Form Builder from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-form-builder-monday'],
            [
                'title' => 'Clinic Form Builder Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Form Builder, then Money · Boldandco, then Diary · Boldandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
