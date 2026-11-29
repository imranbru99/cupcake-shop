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
                'phone' => '(206) 555-0158',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@swirlfinch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0158',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@swirlfinch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0158',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swirlfinch Cupcakes',
            'company_phone' => '(206) 555-0158',
            'company_email' => 'hello@swirlfinch.example',
            'whatsapp' => '12065550158',
            'service_area' => 'Seattle, Bellevue, Kirkland, Ballard & Eastside pickup',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Custom Dozen Box', 'sku' => 'CUP-DOZ', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 36, 'stock_qty' => 999],
            ['name' => 'Daily Counter Cupcake', 'sku' => 'CUP-DAY', 'category' => 'supplies', 'unit_cost' => 1.5, 'unit_price' => 4.5, 'stock_qty' => 200],
            ['name' => 'Mini Flight Box (12)', 'sku' => 'CUP-MINI', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Event Tower (36)', 'sku' => 'CUP-TOWER', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Corporate Gift Set', 'sku' => 'CUP-CORP', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 58, 'stock_qty' => 999],
            ['name' => 'Cupcake Box Pack', 'sku' => 'SUP-BOX', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Frosting Color Set', 'sku' => 'SUP-FRST', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 14, 'stock_qty' => 60],
            ['name' => 'Eastside Hold Slot', 'sku' => 'CUP-HOLD', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 12, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lila Grant', 'email' => 'lila@example.com', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '1000 1st Ave'],
            ['name' => 'Omar Diaz', 'email' => 'omar@pikeevents.com', 'phone' => '(206) 555-3310', 'company' => 'Pike Events Co', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '1500 Pike Pl'],
            ['name' => 'Elena Park', 'email' => 'ops@bellevueoffice.org', 'phone' => '(206) 555-3399', 'company' => 'Bellevue Office Desk', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 108th Ave NE'],
            ['name' => 'Theo Nash', 'email' => 'theo.nash@example.com', 'phone' => '(206) 555-3188', 'company' => null, 'city' => 'Ballard', 'state' => 'WA', 'zip' => '98107', 'address' => '5400 Ballard Ave NW'],
            ['name' => 'Mira Cole', 'email' => 'mira@kirklandwell.com', 'phone' => '(206) 555-3177', 'company' => 'Kirkland Wellness', 'city' => 'Kirkland', 'state' => 'WA', 'zip' => '98033', 'address' => '200 Central Way'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Custom dozen — Grant birthday', 'service_type' => 'dozen', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 72],
            ['customer' => 1, 'title' => 'Event tower — Pike Events', 'service_type' => 'tower', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 145],
            ['customer' => 2, 'title' => 'Corporate gifts — Bellevue desk', 'service_type' => 'corporate', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 290],
            ['customer' => 3, 'title' => 'Mini flight — Nash office', 'service_type' => 'mini', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 56, 'final_amount' => 56],
            ['customer' => 4, 'title' => 'Eastside hold — Kirkland', 'service_type' => 'pickup', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 12, 'final_amount' => 12],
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
                    'notes' => 'Seeded demo job for Swirlfinch ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Dozen pickup — Grant'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Tower setup — Pike Events'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'event',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Reading the Morning Cupcake Board',
                'excerpt' => 'What is listed is what was baked.',
                'cover' => 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Swirlfinch updates allergen tags with every counter rotation so guests can choose confidently.",
            ],
            [
                'title' => 'Custom Dozens Without Color Chaos',
                'excerpt' => 'Frosting hex codes belong on the order.',
                'cover' => 'https://images.unsplash.com/photo-1603532648955-039310d9ed75?auto=format&fit=crop&w=1200&q=80',
                'body' => "We confirm colors and fillings before bake day so boxes match the celebration.",
            ],
            [
                'title' => 'Event Towers That Survive Transport',
                'excerpt' => 'Stands are inventory — not an afterthought.',
                'cover' => 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tower jobs reserve stands and note on-site assembly so venues are not waiting.",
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
            ['category' => 'issues', 'title' => 'Dozen not ready at promised pickup', 'body' => "1. Check flavor change notes.
2. Confirm bake batch time.
3. Offer counter swaps if delayed.
4. Update the job record."],
            ['category' => 'issues', 'title' => 'Allergen question at the counter', 'body' => "Check the morning board tags, confirm with kitchen, and never guess on nut or dairy status."],
            ['category' => 'guides', 'title' => 'Ordering a custom dozen', 'body' => "1. Pick flavors and colors.
2. Confirm guest count.
3. Note allergens.
4. Choose a pickup window."],
            ['category' => 'guides', 'title' => 'From mix to handoff', 'body' => "Batch ticket.
Bake.
Frost.
Box.
Stage for pickup.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an order/batch job.
3. Schedule pickups.
4. Track boxes and frosting kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: counter and kitchen updates."],
            ['category' => 'troubleshoot', 'title' => 'Cupcake boxes show zero mid-week', 'body' => "Return unused boxes on completed orders. Adjust stock after delivery. Check open jobs holding supplies."],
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
