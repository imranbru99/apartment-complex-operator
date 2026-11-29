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
                'phone' => '(704) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@riverglenresidences.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'leasing@riverglenresidences.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverglen Residences',
            'company_phone' => '(704) 555-0191',
            'company_email' => 'hello@riverglenresidences.example',
            'whatsapp' => '17045550191',
            'service_area' => 'Charlotte, Concord, Gastonia & Metro Carolina',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Leasing Tour Package', 'sku' => 'MF-TOUR', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Make-Ready Paint Kit', 'sku' => 'MF-PAINT', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 120],
            ['name' => 'Flooring Punch Allowance', 'sku' => 'MF-FLOOR', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 450, 'stock_qty' => 40],
            ['name' => 'HVAC Filter Pack', 'sku' => 'MF-FILTER', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 400],
            ['name' => 'Appliance Part — Common', 'sku' => 'MF-APPL', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 80],
            ['name' => 'Amenity Event Kit', 'sku' => 'MF-EVENT', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 30],
            ['name' => 'Owner Monthly Pack', 'sku' => 'MF-OWNER', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 200, 'stock_qty' => 60],
            ['name' => 'Emergency After-Hours WO', 'sku' => 'MF-EWO', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 180, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Blake', 'email' => 'jordan@southendliving.example', 'phone' => '(704) 555-5501', 'company' => 'South End Living LP', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '1400 S Boulevard'],
            ['name' => 'Elena Ruiz', 'email' => 'elena@concordflats.example', 'phone' => '(704) 555-5510', 'company' => 'Concord Flats LLC', 'city' => 'Concord', 'state' => 'NC', 'zip' => '28025', 'address' => '50 Union St N'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus@gastoniagreen.example', 'phone' => '(704) 555-5599', 'company' => 'Gastonia Green Apts', 'city' => 'Gastonia', 'state' => 'NC', 'zip' => '28052', 'address' => '300 W Main Ave'],
            ['name' => 'Hannah Lee', 'email' => 'hannah.lee@example.com', 'phone' => '(704) 555-5588', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '100 N Tryon St'],
            ['name' => 'Omar Singh', 'email' => 'omar@uptownholdings.example', 'phone' => '(704) 555-5577', 'company' => 'Uptown Holdings', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '201 S College St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Make-ready — South End 2B', 'service_type' => 'turn', 'status' => 'scheduled', 'sq_ft' => 980, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Leasing push — Concord Flats', 'service_type' => 'leasing', 'status' => 'in_progress', 'sq_ft' => 0, 'quoted_amount' => 2800],
            ['customer' => 2, 'title' => 'HVAC WO batch — Gastonia', 'service_type' => 'maint', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 3600],
            ['customer' => 3, 'title' => 'Amenity summer series — Lee', 'service_type' => 'amenity', 'status' => 'completed', 'sq_ft' => 0, 'quoted_amount' => 2400, 'final_amount' => 2350],
            ['customer' => 4, 'title' => 'Owner pack — Uptown Holdings', 'service_type' => 'owner', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 2000, 'final_amount' => 2000],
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
                    'notes' => 'Seeded demo job for Riverglen ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Unit walk — South End make-ready'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'site',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Leasing kickoff — Concord Flats'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Make-Ready Turns That Hit Lease-Up Dates',
                'excerpt' => 'Paint kits belong on the unit job.',
                'cover' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80',
                'body' => "Riverglen depletes finish inventory against the turn card so leasing knows when keys are truly ready.",
            ],
            [
                'title' => 'Work Orders Residents Actually Trust',
                'excerpt' => 'Photos close tickets faster.',
                'cover' => 'https://images.unsplash.com/photo-1560448204-603b3fc33ddc?auto=format&fit=crop&w=1200&q=80',
                'body' => "Techs attach before/after images and parts SKUs so callbacks drop.",
            ],
            [
                'title' => 'Owner Reports Without Spreadsheet Drama',
                'excerpt' => 'Occupancy should match the ERP.',
                'cover' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80',
                'body' => "Weekly packs pull delinquency and CapEx notes from the same jobs used on site.",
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
            ['category' => 'issues', 'title' => 'Urgent water leak after hours', 'body' => "1. Create emergency WO.
2. Dispatch on-call tech.
3. Issue shutoff guidance.
4. Log parts and photos."],
            ['category' => 'issues', 'title' => 'Make-ready delayed by flooring', 'body' => "Extend lease block, escalate vendor, update unit status, notify leasing."],
            ['category' => 'guides', 'title' => 'Preparing for a Riverglen community tour', 'body' => "1. Share pet and parking needs.
2. Bring ID for application.
3. Ask about move-in specials.
4. Confirm utility setup."],
            ['category' => 'guides', 'title' => 'From notice to new lease', 'body' => "Notice.
Make-ready.
QC.
Marketing.
Lease.
Move-in."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add ownership clients.
2. Create unit jobs.
3. Schedule turns and tours.
4. Track paint and filters.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: units, inventory, invoices, scheduling.
Staff: WO notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Paint kit inventory shows zero', 'body' => "Return kits on completed turns. Adjust after count. Check open make-readies holding stock."],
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
