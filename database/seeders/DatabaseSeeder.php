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
                'phone' => '(512) 555-4602',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@openreachuniv.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-4602',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'advising@openreachuniv.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-4602',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Openreach University',
            'company_phone' => '(512) 555-4602',
            'company_email' => 'hello@openreachuniv.example',
            'whatsapp' => '15125554602',
            'service_area' => 'Austin, Round Rock, Cedar Park, Georgetown & Central Texas',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Starter Module Pack (12 credits)', 'sku' => 'ORU-MOD-12', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 1480, 'stock_qty' => 999],
            ['name' => 'RPL Portfolio Review', 'sku' => 'ORU-RPL', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Open Enrollment Fee', 'sku' => 'ORU-ENR', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Graduation Audit & Parchment', 'sku' => 'ORU-GRAD', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Study Support Term Pack', 'sku' => 'ORU-SS', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Alumni Certificate Module', 'sku' => 'ORU-ALM', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Module Reader & Workbook Kit', 'sku' => 'ORU-KIT', 'category' => 'supplies', 'unit_cost' => 150, 'unit_price' => 0, 'stock_qty' => 38],
            ['name' => 'Digital Credential Badge', 'sku' => 'ORU-BDG', 'category' => 'supplies', 'unit_cost' => 300, 'unit_price' => 0, 'stock_qty' => 15],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Morgan Ellis', 'email' => 'morgan.ellis@example.com', 'phone' => '(512) 555-4721', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '210 Congress Ave'],
            ['name' => 'Central Texas Employers Guild', 'email' => 'employers@ctxguild.example', 'phone' => '(512) 555-4730', 'company' => 'Central Texas Employers Guild', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '800 Main St'],
            ['name' => 'Devon Ruiz', 'email' => 'devon.ruiz@example.com', 'phone' => '(512) 555-4709', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '44 Learner Lane'],
            ['name' => 'Georgetown Skills Cooperative', 'email' => 'skills@gtowncoop.example', 'phone' => '(512) 555-4698', 'company' => 'Georgetown Skills Cooperative', 'city' => 'Georgetown', 'state' => 'TX', 'zip' => '78626', 'address' => '90 Workshop Way'],
            ['name' => 'Hill Country Workforce Alliance', 'email' => 'workforce@hillcountrywa.example', 'phone' => '(512) 555-4687', 'company' => 'Hill Country Workforce Alliance', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '500 E Cesar Chavez'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Open enrollment — Ellis', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 65],
            ['customer' => 1, 'title' => 'Module pack — Employers Guild', 'service_type' => 'undergraduate', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 2960],
            ['customer' => 2, 'title' => 'RPL portfolio — Ruiz', 'service_type' => 'graduate', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 320],
            ['customer' => 3, 'title' => 'Graduation audit — Skills Cooperative', 'service_type' => 'housing', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 185, 'final_amount' => 185],
            ['customer' => 4, 'title' => 'Alumni modules — Workforce Alliance', 'service_type' => 'continuing', 'status' => 'invoiced', 'sq_ft' => 18, 'quoted_amount' => 4950, 'final_amount' => 4950],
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
                    'notes' => 'Seeded demo job for Openreach ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Enrollment consult — Morgan Ellis'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Study support callback — Devon Ruiz'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'student_services',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Open Enrollment Should Not Mean Lost Learners',
                'excerpt' => 'Starter modules need visible next steps.',
                'cover' => 'https://images.unsplash.com/photo-1541332197863-1bdb4c7e7a02?auto=format&fit=crop&w=1200&q=80',
                'body' => "Openreach publishes module maps on the learner portal before degree commitment.",
            ],
            [
                'title' => 'RPL Credit Belongs on the Same Transcript',
                'excerpt' => 'Assessors and registrars must read the same ledger.',
                'cover' => 'https://images.unsplash.com/photo-1524174226616-22c86f2dfbd6?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP RPL awards sync to transcripts graduation desks both trust.",
            ],
            [
                'title' => 'Graduation Holds Belong on One Status Page',
                'excerpt' => 'Learners deserve clarity before parchment orders.',
                'cover' => 'https://images.unsplash.com/photo-1434030214721-072634204663?auto=format&fit=crop&w=1200&q=80',
                'body' => "Graduation audits and module holds merge on a single ERP dashboard.",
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
            ['category' => 'issues', 'title' => 'Learner stuck between module packs', 'body' => "1. Review completed units.
2. Suggest bridge module.
3. Log adviser note.
4. Update enrollment map."],
            ['category' => 'issues', 'title' => 'RPL evidence rejected late in term', 'body' => "Escalate to RPL lead; request supplemental portfolio; adjust graduation timeline."],
            ['category' => 'guides', 'title' => 'First term after open enrollment', 'body' => "1. Pay enrollment fee.
2. Pick starter modules.
3. Book study support.
4. Set graduation goal year.
5. Save digital badge settings."],
            ['category' => 'guides', 'title' => 'From alumni module to stacked degree', 'body' => "Finish certificate module.
Apply for degree map.
Transfer ERP profile.
Meet graduation adviser."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners and modules.
2. Create enrollment and RPL jobs.
3. Schedule callbacks.
4. Track reader kits and badges.
5. Invoice modules.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: modules, RPL, invoices, graduation.
Staff: study support and appointment updates."],
            ['category' => 'issues', 'title' => 'Module reader kit out of stock', 'body' => "Pause holds; reorder vendor; notify affected cohorts."],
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
    }
}
