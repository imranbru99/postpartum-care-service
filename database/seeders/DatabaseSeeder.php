<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(612) 555-0165',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@afterglowpostpartum.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0165',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'care@afterglowpostpartum.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0165',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Afterglow Postpartum Care',
            'company_phone' => '(612) 555-0165',
            'company_email' => 'hello@afterglowpostpartum.example',
            'whatsapp' => '16125550165',
            'service_area' => 'Minneapolis, St. Paul, Bloomington, Edina & Twin Cities Metro',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Day Visit 4 Hours', 'sku' => 'PP-DAY4', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Overnight Shift', 'sku' => 'PP-ONIGHT', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Recovery Plan Consult', 'sku' => 'PP-PLAN', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Meal Prep Kit', 'sku' => 'KIT-MEAL', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 40],
            ['name' => 'Sibling Activity Pack', 'sku' => 'KIT-SIB', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 32, 'stock_qty' => 45],
            ['name' => 'Care Notes Binder', 'sku' => 'DOC-NOTES', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 60],
            ['name' => 'Thermometer Loan', 'sku' => 'EQ-THERM', 'category' => 'equipment', 'unit_cost' => 4, 'unit_price' => 10, 'stock_qty' => 20],
            ['name' => 'Laundry Bundle Add-On', 'sku' => 'PP-LAUN', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 45, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Kim', 'email' => 'nora@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55415', 'address' => '800 S 2nd St'],
            ['name' => 'Marcus Lee', 'email' => 'marcus@stpaulparents.org', 'phone' => '(612) 555-3310', 'company' => 'St Paul Parents Hub', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '350 W 7th St'],
            ['name' => 'Ivy Chen', 'email' => 'ops@edinababies.com', 'phone' => '(612) 555-3399', 'company' => 'Edina Babies Circle', 'city' => 'Edina', 'state' => 'MN', 'zip' => '55439', 'address' => '6800 France Ave S'],
            ['name' => 'Theo Grant', 'email' => 'theo.grant@example.com', 'phone' => '(612) 555-3188', 'company' => null, 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '1800 American Blvd'],
            ['name' => 'Sara Nunez', 'email' => 'sara@metrorecovery.org', 'phone' => '(612) 555-3177', 'company' => 'Metro Recovery Network', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55405', 'address' => '2200 Hennepin Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Day package — Kim', 'service_type' => 'day', 'status' => 'scheduled', 'sq_ft' => 16, 'quoted_amount' => 1040],
            ['customer' => 1, 'title' => 'Overnight block — Lee', 'service_type' => 'overnight', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 2100],
            ['customer' => 2, 'title' => 'Meal logistics — Chen', 'service_type' => 'meals', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 600],
            ['customer' => 3, 'title' => 'Sibling help — Grant', 'service_type' => 'sibling', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 390, 'final_amount' => 380],
            ['customer' => 4, 'title' => 'Recovery plan — Nunez', 'service_type' => 'plan', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 140, 'final_amount' => 135],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Afterglow ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Day visit — Kim'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'day',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(14, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Overnight — Lee'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'overnight',
                'starts_at' => now()->addDays(2)->setTime(21, 0),
                'ends_at' => now()->addDays(2)->setTime(6, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Overnight Handoffs Protect Morning Sanity',
                'excerpt' => 'Notes beat memory.',
                'cover' => 'https://images.unsplash.com/photo-1555255707-c07966088b7b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Afterglow uses structured morning notes so parents do not reconstruct the night from scratch.",
            ],
            [
                'title' => 'Meal Logistics That Survive Week Two',
                'excerpt' => 'Batch before chaos.',
                'cover' => 'https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We plan freezer meals and shopping lists on the family job before energy crashes.",
            ],
            [
                'title' => 'What Non-Clinical Postpartum Support Includes',
                'excerpt' => 'Scope clarity builds trust.',
                'cover' => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1200&q=80',
                'body' => "We help with rest, meals, and newborn routines while medical questions stay with clinicians.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Parent reports concerning bleeding overnight', 'body' => "1. Follow escalation protocol.
2. Contact emergency services if needed.
3. Notify the on-call manager.
4. Document times on the job."],
            ['category' => 'issues', 'title' => 'Overnight caregiver late due to weather', 'body' => "Activate backup coverage, notify the family, and update the shift record."],
            ['category' => 'guides', 'title' => 'Prep home for first postpartum visit', 'body' => "1. Share feeding schedule notes.
2. Clear a rest space.
3. Note pet and parking info.
4. List priority chores."],
            ['category' => 'guides', 'title' => 'From consult to overnight package', 'body' => "Consult.
Package quote.
Deposit.
Day visits.
Overnight shifts.
Closeout."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add families.
2. Create a package job.
3. Schedule day and overnight shifts.
4. Track meal kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: packages, inventory, invoices, scheduling.
Staff: shift notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Meal kit stock zero mid-week', 'body' => "Reconcile open family jobs holding kits. Adjust after physical count. Reorder supplies."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
