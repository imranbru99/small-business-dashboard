<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SmallBusinessDashboardRecord;
use App\Models\SmallBusinessDashboardParty;
use App\Models\SmallBusinessDashboardCash;
use App\Models\SmallBusinessDashboardCrew;
use App\Models\SmallBusinessDashboardSupply;
use App\Models\SmallBusinessDashboardDiary;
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
                'name' => 'Civicpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6300000918',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@small-business-dashboard.test'],
            [
                'name' => 'Hana Kim Civicpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+63000009181',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@small-business-dashboard.test'],
            [
                'name' => 'Kenji Park Civicpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+63000009182',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicpoint',
            'legal_name' => 'Civicpoint Small Business Dashboard',
            'tagline' => 'Small Business Dashboard in Manila',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Philippines',
            'city' => 'Manila',
            'currency' => 'PHP',
            'address' => '1018 Ayala Avenue, Manila, Philippines',
            'timezone' => 'Asia/Manila',
            'locale' => 'en_PH',
            'company_phone' => '+6300000918',
            'company_email' => 'hello@small-business-dashboard.test',
            'whatsapp' => '6300000918',
            'service_area' => 'Manila, Philippines',
            'tax_name' => 'VAT',
            'tax_rate' => '12',
            'invoice_prefix' => 'CIVI-0918',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SmallBusinessDashboardRecord::query()->updateOrCreate(
            ['job_title' => 'Small Business Dashboard record 1 · Hana Kim Civicpoint · Civicpoint'],
            [
                'job_title' => 'Small Business Dashboard record 1 · Hana Kim Civicpoint · Civicpoint',
                'booked_for' => '2026-12-01 08:15:00',
                'charge_amt' => 3082.00,
                'channel_name' => 'Hana Kim Civicpoint',
                'external_ref' => 'Manila External reference 1',
                'source_name' => 'Hana Kim Civicpoint'
            ]
        );
        SmallBusinessDashboardRecord::query()->updateOrCreate(
            ['job_title' => 'Small Business Dashboard record 2 · Kenji Park Civicpoint · Civicpoint'],
            [
                'job_title' => 'Small Business Dashboard record 2 · Kenji Park Civicpoint · Civicpoint',
                'booked_for' => '2026-12-02 09:15:00',
                'charge_amt' => 3106.00,
                'channel_name' => 'Kenji Park Civicpoint',
                'external_ref' => 'Manila External reference 2',
                'source_name' => 'Kenji Park Civicpoint'
            ]
        );
        SmallBusinessDashboardRecord::query()->updateOrCreate(
            ['job_title' => 'Small Business Dashboard record 3 · Mei Kim Civicpoint · Civicpoint'],
            [
                'job_title' => 'Small Business Dashboard record 3 · Mei Kim Civicpoint · Civicpoint',
                'booked_for' => '2026-12-03 10:15:00',
                'charge_amt' => 3130.00,
                'channel_name' => 'Mei Kim Civicpoint',
                'external_ref' => 'Manila External reference 3',
                'source_name' => 'Mei Kim Civicpoint'
            ]
        );
        SmallBusinessDashboardRecord::query()->updateOrCreate(
            ['job_title' => 'Small Business Dashboard record 4 · Sora Park Civicpoint · Civicpoint'],
            [
                'job_title' => 'Small Business Dashboard record 4 · Sora Park Civicpoint · Civicpoint',
                'booked_for' => '2026-12-04 11:15:00',
                'charge_amt' => 3154.00,
                'channel_name' => 'Sora Park Civicpoint',
                'external_ref' => 'Manila External reference 4',
                'source_name' => 'Sora Park Civicpoint'
            ]
        );
        SmallBusinessDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Small Business Dashboard party 1 · Minh Kim Civicpoint · Civicpoint'],
            [
                'account_name' => 'Small Business Dashboard party 1 · Minh Kim Civicpoint · Civicpoint',
                'phone_no' => 'Manila Phone 1',
                'city_name' => 'Minh Kim Civicpoint',
                'account_note' => 'Small Business Dashboard party 1 · Minh Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3093.00 PHP. It belongs on the Accounts · Small Business Dashboard book and is not reused by another application.',
                'priority_band' => 'low',
                'window_end' => '2026-12-01 08:15:00'
            ]
        );
        SmallBusinessDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Small Business Dashboard party 2 · Aya Park Civicpoint · Civicpoint'],
            [
                'account_name' => 'Small Business Dashboard party 2 · Aya Park Civicpoint · Civicpoint',
                'phone_no' => 'Manila Phone 2',
                'city_name' => 'Aya Park Civicpoint',
                'account_note' => 'Small Business Dashboard party 2 · Aya Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3117.00 PHP. It belongs on the Accounts · Small Business Dashboard book and is not reused by another application.',
                'priority_band' => 'normal',
                'window_end' => '2026-12-02 09:15:00'
            ]
        );
        SmallBusinessDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Small Business Dashboard party 3 · Wei Kim Civicpoint · Civicpoint'],
            [
                'account_name' => 'Small Business Dashboard party 3 · Wei Kim Civicpoint · Civicpoint',
                'phone_no' => 'Manila Phone 3',
                'city_name' => 'Wei Kim Civicpoint',
                'account_note' => 'Small Business Dashboard party 3 · Wei Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3141.00 PHP. It belongs on the Accounts · Small Business Dashboard book and is not reused by another application.',
                'priority_band' => 'high',
                'window_end' => '2026-12-03 10:15:00'
            ]
        );
        SmallBusinessDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Small Business Dashboard party 4 · Haruto Park Civicpoint · Civicpoint'],
            [
                'account_name' => 'Small Business Dashboard party 4 · Haruto Park Civicpoint · Civicpoint',
                'phone_no' => 'Manila Phone 4',
                'city_name' => 'Haruto Park Civicpoint',
                'account_note' => 'Small Business Dashboard party 4 · Haruto Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3165.00 PHP. It belongs on the Accounts · Small Business Dashboard book and is not reused by another application.',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-04 11:15:00'
            ]
        );
        SmallBusinessDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Small Business Dashboard cash 1 · Linh Kim Civicpoint · Civicpoint'],
            [
                'reference_code' => 'Small Business Dashboard cash 1 · Linh Kim Civicpoint · Civicpoint',
                'receipt_sent' => true,
                'currency_code' => 'Manila Currency 1',
                'late_fee' => 3104.00,
                'paid_amount' => 3104.00,
                'method_name' => 'cash'
            ]
        );
        SmallBusinessDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Small Business Dashboard cash 2 · Jiwoo Park Civicpoint · Civicpoint'],
            [
                'reference_code' => 'Small Business Dashboard cash 2 · Jiwoo Park Civicpoint · Civicpoint',
                'receipt_sent' => false,
                'currency_code' => 'Manila Currency 2',
                'late_fee' => 3128.00,
                'paid_amount' => 3128.00,
                'method_name' => 'card'
            ]
        );
        SmallBusinessDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Small Business Dashboard cash 3 · An Kim Civicpoint · Civicpoint'],
            [
                'reference_code' => 'Small Business Dashboard cash 3 · An Kim Civicpoint · Civicpoint',
                'receipt_sent' => true,
                'currency_code' => 'Manila Currency 3',
                'late_fee' => 3152.00,
                'paid_amount' => 3152.00,
                'method_name' => 'transfer'
            ]
        );
        SmallBusinessDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Small Business Dashboard cash 4 · Riku Park Civicpoint · Civicpoint'],
            [
                'reference_code' => 'Small Business Dashboard cash 4 · Riku Park Civicpoint · Civicpoint',
                'receipt_sent' => false,
                'currency_code' => 'Manila Currency 4',
                'late_fee' => 3176.00,
                'paid_amount' => 3176.00,
                'method_name' => 'credit'
            ]
        );
        SmallBusinessDashboardCrew::query()->updateOrCreate(
            ['badge_code' => 'Small Business Dashboard crew 1 · Hana Kim Civicpoint · Civicpoint'],
            [
                'badge_code' => 'Small Business Dashboard crew 1 · Hana Kim Civicpoint · Civicpoint',
                'crew_note' => 'Small Business Dashboard crew 1 · Hana Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3115.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.',
                'emergency_name' => 'Hana Kim Civicpoint',
                'active_crew' => true,
                'review_on' => '2026-12-01',
                'overtime_ok' => true
            ]
        );
        SmallBusinessDashboardCrew::query()->updateOrCreate(
            ['badge_code' => 'Small Business Dashboard crew 2 · Kenji Park Civicpoint · Civicpoint'],
            [
                'badge_code' => 'Small Business Dashboard crew 2 · Kenji Park Civicpoint · Civicpoint',
                'crew_note' => 'Small Business Dashboard crew 2 · Kenji Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3139.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.',
                'emergency_name' => 'Kenji Park Civicpoint',
                'active_crew' => false,
                'review_on' => '2026-12-02',
                'overtime_ok' => false
            ]
        );
        SmallBusinessDashboardCrew::query()->updateOrCreate(
            ['badge_code' => 'Small Business Dashboard crew 3 · Mei Kim Civicpoint · Civicpoint'],
            [
                'badge_code' => 'Small Business Dashboard crew 3 · Mei Kim Civicpoint · Civicpoint',
                'crew_note' => 'Small Business Dashboard crew 3 · Mei Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3163.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.',
                'emergency_name' => 'Mei Kim Civicpoint',
                'active_crew' => true,
                'review_on' => '2026-12-03',
                'overtime_ok' => true
            ]
        );
        SmallBusinessDashboardCrew::query()->updateOrCreate(
            ['badge_code' => 'Small Business Dashboard crew 4 · Sora Park Civicpoint · Civicpoint'],
            [
                'badge_code' => 'Small Business Dashboard crew 4 · Sora Park Civicpoint · Civicpoint',
                'crew_note' => 'Small Business Dashboard crew 4 · Sora Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3187.00 PHP. It belongs on the Crew · Manila book and is not reused by another application.',
                'emergency_name' => 'Sora Park Civicpoint',
                'active_crew' => false,
                'review_on' => '2026-12-04',
                'overtime_ok' => false
            ]
        );
        SmallBusinessDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Small Business Dashboard supply 1 · Minh Kim Civicpoint · Civicpoint'],
            [
                'supplier_name' => 'Small Business Dashboard supply 1 · Minh Kim Civicpoint · Civicpoint',
                'item_name' => 'Minh Kim Civicpoint',
                'sku_code' => 'Manila Supplier SKU 1',
                'last_cost' => 3126.00,
                'contact_name' => 'Minh Kim Civicpoint',
                'supply_note' => 'Small Business Dashboard supply 1 · Minh Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3126.00 PHP. It belongs on the Suppliers · Small Business Dashboard book and is not reused by another application.'
            ]
        );
        SmallBusinessDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Small Business Dashboard supply 2 · Aya Park Civicpoint · Civicpoint'],
            [
                'supplier_name' => 'Small Business Dashboard supply 2 · Aya Park Civicpoint · Civicpoint',
                'item_name' => 'Aya Park Civicpoint',
                'sku_code' => 'Manila Supplier SKU 2',
                'last_cost' => 3150.00,
                'contact_name' => 'Aya Park Civicpoint',
                'supply_note' => 'Small Business Dashboard supply 2 · Aya Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3150.00 PHP. It belongs on the Suppliers · Small Business Dashboard book and is not reused by another application.'
            ]
        );
        SmallBusinessDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Small Business Dashboard supply 3 · Wei Kim Civicpoint · Civicpoint'],
            [
                'supplier_name' => 'Small Business Dashboard supply 3 · Wei Kim Civicpoint · Civicpoint',
                'item_name' => 'Wei Kim Civicpoint',
                'sku_code' => 'Manila Supplier SKU 3',
                'last_cost' => 3174.00,
                'contact_name' => 'Wei Kim Civicpoint',
                'supply_note' => 'Small Business Dashboard supply 3 · Wei Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3174.00 PHP. It belongs on the Suppliers · Small Business Dashboard book and is not reused by another application.'
            ]
        );
        SmallBusinessDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Small Business Dashboard supply 4 · Haruto Park Civicpoint · Civicpoint'],
            [
                'supplier_name' => 'Small Business Dashboard supply 4 · Haruto Park Civicpoint · Civicpoint',
                'item_name' => 'Haruto Park Civicpoint',
                'sku_code' => 'Manila Supplier SKU 4',
                'last_cost' => 3198.00,
                'contact_name' => 'Haruto Park Civicpoint',
                'supply_note' => 'Small Business Dashboard supply 4 · Haruto Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3198.00 PHP. It belongs on the Suppliers · Small Business Dashboard book and is not reused by another application.'
            ]
        );
        SmallBusinessDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Small Business Dashboard diary 1 · Linh Kim Civicpoint · Civicpoint'],
            [
                'entry_title' => 'Small Business Dashboard diary 1 · Linh Kim Civicpoint · Civicpoint',
                'happened_on' => '2026-12-01',
                'happened_at' => '2026-12-01 08:15:00',
                'entry_body' => 'Small Business Dashboard diary 1 · Linh Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3137.00 PHP. It belongs on the Diary · Civicpoint book and is not reused by another application.',
                'public_flag' => true,
                'diary_note' => 'Small Business Dashboard diary 1 · Linh Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3137.00 PHP. It belongs on the Diary · Civicpoint book and is not reused by another application.'
            ]
        );
        SmallBusinessDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Small Business Dashboard diary 2 · Jiwoo Park Civicpoint · Civicpoint'],
            [
                'entry_title' => 'Small Business Dashboard diary 2 · Jiwoo Park Civicpoint · Civicpoint',
                'happened_on' => '2026-12-02',
                'happened_at' => '2026-12-02 09:15:00',
                'entry_body' => 'Small Business Dashboard diary 2 · Jiwoo Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3161.00 PHP. It belongs on the Diary · Civicpoint book and is not reused by another application.',
                'public_flag' => false,
                'diary_note' => 'Small Business Dashboard diary 2 · Jiwoo Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3161.00 PHP. It belongs on the Diary · Civicpoint book and is not reused by another application.'
            ]
        );
        SmallBusinessDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Small Business Dashboard diary 3 · An Kim Civicpoint · Civicpoint'],
            [
                'entry_title' => 'Small Business Dashboard diary 3 · An Kim Civicpoint · Civicpoint',
                'happened_on' => '2026-12-03',
                'happened_at' => '2026-12-03 10:15:00',
                'entry_body' => 'Small Business Dashboard diary 3 · An Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3185.00 PHP. It belongs on the Diary · Civicpoint book and is not reused by another application.',
                'public_flag' => true,
                'diary_note' => 'Small Business Dashboard diary 3 · An Kim Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3185.00 PHP. It belongs on the Diary · Civicpoint book and is not reused by another application.'
            ]
        );
        SmallBusinessDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Small Business Dashboard diary 4 · Riku Park Civicpoint · Civicpoint'],
            [
                'entry_title' => 'Small Business Dashboard diary 4 · Riku Park Civicpoint · Civicpoint',
                'happened_on' => '2026-12-04',
                'happened_at' => '2026-12-04 11:15:00',
                'entry_body' => 'Small Business Dashboard diary 4 · Riku Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3209.00 PHP. It belongs on the Diary · Civicpoint book and is not reused by another application.',
                'public_flag' => false,
                'diary_note' => 'Small Business Dashboard diary 4 · Riku Park Civicpoint · Civicpoint is a local business row for Civicpoint in Manila, Philippines. The amount on this row is 3209.00 PHP. It belongs on the Diary · Civicpoint book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'small-business-dashboard-open'],
            [
                'title' => 'How Civicpoint opens Small Business Dashboard',
                'excerpt' => 'Manila is where Civicpoint put Small Business Dashboard. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Civicpoint in Manila runs Small Business Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'small-business-dashboard-monday'],
            [
                'title' => 'Small Business Dashboard Monday checklist',
                'category' => 'local business',
                'body' => 'Open Small Business Dashboard, then Money · Civicpoint, then Diary · Civicpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
