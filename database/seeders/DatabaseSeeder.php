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
                'phone' => '(713) 555-0177',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@verdantchem.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-0177',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'plant@verdantchem.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-0177',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Verdantchem Specialty',
            'company_phone' => '(713) 555-0177',
            'company_email' => 'hello@verdantchem.example',
            'whatsapp' => '17135550177',
            'service_area' => 'Houston, Pasadena, Baytown, Sugar Land & Gulf Coast TX',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Solvent Grade A Drum', 'sku' => 'CHEM-SOL-A', 'category' => 'raw', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Surfactant Concentrate', 'sku' => 'CHEM-SURF', 'category' => 'raw', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Catalyst Kit', 'sku' => 'CHEM-CAT', 'category' => 'raw', 'unit_cost' => 220, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => '55gal Drum Shell', 'sku' => 'CHEM-DRM55', 'category' => 'packaging', 'unit_cost' => 42, 'unit_price' => 75, 'stock_qty' => 80],
            ['name' => 'Tote IBC Shell', 'sku' => 'CHEM-IBC', 'category' => 'packaging', 'unit_cost' => 180, 'unit_price' => 320, 'stock_qty' => 20],
            ['name' => 'Label Print Lot', 'sku' => 'CHEM-LBL', 'category' => 'packaging', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 100],
            ['name' => 'Reactor Hour', 'sku' => 'SVC-RX-HR', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'QC Assay Panel', 'sku' => 'SVC-QC-PNL', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 160, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Ortega', 'email' => 'dana@gulfcoastcoatings.example', 'phone' => '(713) 555-4401', 'company' => 'Gulf Coast Coatings', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77002', 'address' => '1001 Fannin St'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@pasadenaprocess.example', 'phone' => '(281) 555-4410', 'company' => 'Pasadena Process LLC', 'city' => 'Pasadena', 'state' => 'TX', 'zip' => '77506', 'address' => '200 S Shaver St'],
            ['name' => 'Helen Cho', 'email' => 'helen@baytownpolymers.example', 'phone' => '(281) 555-4499', 'company' => 'Baytown Polymers', 'city' => 'Baytown', 'state' => 'TX', 'zip' => '77520', 'address' => '500 W Texas Ave'],
            ['name' => 'Rico Alvarez', 'email' => 'rico.alvarez@example.com', 'phone' => '(281) 555-4488', 'company' => null, 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77478', 'address' => '2245 Texas Dr'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@coastalfluids.example', 'phone' => '(713) 555-4477', 'company' => 'Coastal Fluids Inc', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77012', 'address' => '8500 East Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Custom blend — Coatings line', 'service_type' => 'blend', 'status' => 'scheduled', 'sq_ft' => 2200, 'quoted_amount' => 28600],
            ['customer' => 1, 'title' => 'Toll batch — Pasadena', 'service_type' => 'toll', 'status' => 'in_progress', 'sq_ft' => 1800, 'quoted_amount' => 21400],
            ['customer' => 2, 'title' => 'Pilot surfactant — Baytown', 'service_type' => 'pilot', 'status' => 'quoted', 'sq_ft' => 200, 'quoted_amount' => 4800],
            ['customer' => 3, 'title' => 'Drum pack — Coastal', 'service_type' => 'drum', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 6200, 'final_amount' => 6100],
            ['customer' => 4, 'title' => 'Release window — Sugar Land', 'service_type' => 'release', 'status' => 'invoiced', 'sq_ft' => 1200, 'quoted_amount' => 3900, 'final_amount' => 3900],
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
                    'notes' => 'Seeded demo job for Verdantchem ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'BOM review — Coatings'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'QC release — Pasadena'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'release',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Lot Genealogy Is Not Optional',
                'excerpt' => 'Buyers ask for the chain — keep it ready.',
                'cover' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1200&q=80',
                'body' => "Verdantchem links raw and finished lots on every batch job.",
            ],
            [
                'title' => 'Pilots Save Full-Scale Remakes',
                'excerpt' => 'Small runs teach the reactor before the truck arrives.',
                'cover' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1200&q=80',
                'body' => "We capture process notes so scale-up inherits what worked.",
            ],
            [
                'title' => 'Release Windows Keep Docks Honest',
                'excerpt' => 'COA timing belongs on the calendar.',
                'cover' => 'https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1200&q=80',
                'body' => "Scheduled release appointments align QC, warehouse, and carriers.",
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
            ['category' => 'issues', 'title' => 'Assay out of spec after blend', 'body' => "1. Quarantine the lot.
2. Recheck raw lots.
3. Document deviation.
4. Decide rework or scrap with buyer."],
            ['category' => 'issues', 'title' => 'Missing SDS on outbound', 'body' => "Hold shipment, attach SDS pack, update job, then release."],
            ['category' => 'guides', 'title' => 'Buyer prep for specialty quote', 'body' => "1. Share target specs.
2. Note packaging type.
3. Provide SDS constraints.
4. State delivery window."],
            ['category' => 'guides', 'title' => 'From BOM to drum', 'body' => "Quote.
BOM.
Mix.
QC.
Package.
Release.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a batch job.
3. Schedule release.
4. Track raw and packaging.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: batch notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Raw inventory shows zero solvent', 'body' => "Receive inbound drums, return unused from completed batches, recount."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
