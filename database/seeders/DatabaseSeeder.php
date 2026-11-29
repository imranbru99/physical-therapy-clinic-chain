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
                'phone' => '(303) 555-0915',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rangeformpt.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0915',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinics@rangeformpt.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0915',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rangeform Physical Therapy',
            'company_phone' => '(303) 555-0915',
            'company_email' => 'hello@rangeformpt.example',
            'whatsapp' => '13035550915',
            'service_area' => 'Denver, Aurora, Lakewood & Front Range clinic locations',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'PT Evaluation Visit', 'sku' => 'RF-EVAL', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Follow-Up Treatment Visit', 'sku' => 'RF-FUV', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Sports Performance Session', 'sku' => 'RF-SPT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Post-Op Protocol Package', 'sku' => 'RF-POP', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Vestibular Session', 'sku' => 'RF-VES', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Theraband Kit', 'sku' => 'RF-BAND', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 100],
            ['name' => 'Ice Pack Loaner', 'sku' => 'RF-ICE', 'category' => 'equipment', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'HEP Print Pack', 'sku' => 'RF-HEP', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Miles', 'email' => 'jordan@example.com', 'phone' => '(303) 555-4901', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Blake St'],
            ['name' => 'Riley Quinn', 'email' => 'riley@peakrun.example', 'phone' => '(303) 555-4910', 'company' => 'Peakrun Athletics', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '14000 E Alameda Ave'],
            ['name' => 'Sam Torres', 'email' => 'ops@frontspine.org', 'phone' => '(720) 555-4999', 'company' => 'Front Spine Clinic', 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '200 Wadsworth Blvd'],
            ['name' => 'Casey Ng', 'email' => 'casey.ng@example.com', 'phone' => '(303) 555-4188', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Pearl St'],
            ['name' => 'Alex Rivera', 'email' => 'alex@denverhr.example', 'phone' => '(720) 555-4177', 'company' => 'Denver HR Co', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2500 Larimer St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Ortho knee — Miles', 'service_type' => 'ortho', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 1140],
            ['customer' => 1, 'title' => 'Sports ACL — Peakrun', 'service_type' => 'sports', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 2160],
            ['customer' => 2, 'title' => 'Post-op shoulder — Front Spine', 'service_type' => 'postop', 'status' => 'quoted', 'sq_ft' => 16, 'quoted_amount' => 1520],
            ['customer' => 3, 'title' => 'Vestibular — Ng', 'service_type' => 'vestib', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 880, 'final_amount' => 880],
            ['customer' => 4, 'title' => 'Workplace strain — Denver HR', 'service_type' => 'work', 'status' => 'invoiced', 'sq_ft' => 10, 'quoted_amount' => 950, 'final_amount' => 950],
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
                    'notes' => 'Seeded demo job for Rangeform ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Eval — Miles Denver'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Sports session — Peakrun Aurora'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Plan-of-Care Should Travel Clinics',
                'excerpt' => 'Patients move; goals should not reset.',
                'cover' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rangeform keeps visit counts and outcomes on one ID across Denver locations.",
            ],
            [
                'title' => 'Return-to-Play Without Guesswork',
                'excerpt' => 'Load notes beat vibes.',
                'cover' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sports plans log test scores and clearance criteria before release.",
            ],
            [
                'title' => 'Post-Op Protocols That Stick',
                'excerpt' => 'Surgeon notes belong on the visit board.',
                'cover' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach precautions so any therapist continues safely.",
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
            ['category' => 'issues', 'title' => 'Patient wants different clinic mid-plan', 'body' => "1. Transfer plan-of-care.
2. Confirm remaining visits.
3. Sync HEP.
4. Update schedule."],
            ['category' => 'issues', 'title' => 'No-show cascade on Saturday slots', 'body' => "Waitlist from ERP, WhatsApp opens, and note on plan."],
            ['category' => 'guides', 'title' => 'First PT evaluation checklist', 'body' => "1. Bring referral if any.
2. Wear moveable clothes.
3. List goals.
4. Arrive 10 minutes early."],
            ['category' => 'guides', 'title' => 'From eval to discharge', 'body' => "Eval.
Plan.
Visits.
HEP.
Outcomes.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create plan jobs.
3. Schedule visits.
4. Track bands and ice packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: plans, inventory, invoices, scheduling.
Staff: clinic-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Theraband stock shows zero but drawers have kits', 'body' => "Check open plans still holding supplies. Reconcile after physical count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
