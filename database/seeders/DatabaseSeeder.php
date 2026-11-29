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
                'phone' => '(214) 555-0613',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@podiumcroft.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(214) 555-0613',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@podiumcroft.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(214) 555-0613',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Podiumcroft Auction',
            'company_phone' => '(214) 555-0613',
            'company_email' => 'hello@podiumcroft.example',
            'whatsapp' => '12145550613',
            'service_area' => 'Dallas, Fort Worth, Plano, Arlington & North Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Consignment Intake', 'sku' => 'PC-INT', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Lot Cataloging Block', 'sku' => 'PC-CAT', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Estate Auction Slot', 'sku' => 'PC-EST', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Collection Auction Slot', 'sku' => 'PC-COL', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Commercial Surplus Sale', 'sku' => 'PC-SUR', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Settlement Processing', 'sku' => 'PC-SET', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Lot Photo Lights', 'sku' => 'SUP-LIGHT', 'category' => 'supplies', 'unit_cost' => 65, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Bidder Paddle Set', 'sku' => 'SUP-PAD', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 15],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sylvia Grant', 'email' => 'sylvia.grant@example.com', 'phone' => '(214) 555-4101', 'company' => null, 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75205', 'address' => '5500 Preston Rd'],
            ['name' => 'Omar Haddad', 'email' => 'omar.haddad@example.com', 'phone' => '(214) 555-4110', 'company' => null, 'city' => 'Plano', 'state' => 'TX', 'zip' => '75024', 'address' => '7200 Preston Rd'],
            ['name' => 'Beacon Surplus Co', 'email' => 'ops@beaconsurplus.example', 'phone' => '(214) 555-4199', 'company' => 'Beacon Surplus Co', 'city' => 'Arlington', 'state' => 'TX', 'zip' => '76011', 'address' => '2000 E Randol Mill Rd'],
            ['name' => 'Claire Nguyen', 'email' => 'claire.nguyen@example.com', 'phone' => '(214) 555-4188', 'company' => null, 'city' => 'Fort Worth', 'state' => 'TX', 'zip' => '76107', 'address' => '3000 Camp Bowie Blvd'],
            ['name' => 'Reed Family Trust', 'email' => 'trustee@reedfamilytrust.example', 'phone' => '(214) 555-4177', 'company' => 'Reed Family Trust', 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75201', 'address' => '1717 Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Estate catalog — Grant Dallas', 'service_type' => 'estate_auc', 'status' => 'scheduled', 'sq_ft' => 180, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Tool collection — Haddad Plano', 'service_type' => 'collection', 'status' => 'in_progress', 'sq_ft' => 95, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Warehouse surplus — Beacon Arlington', 'service_type' => 'surplus', 'status' => 'quoted', 'sq_ft' => 420, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Cataloging block — Nguyen Fort Worth', 'service_type' => 'catalog', 'status' => 'completed', 'sq_ft' => 60, 'quoted_amount' => 480, 'final_amount' => 480],
            ['customer' => 4, 'title' => 'Settlement — Reed Family Trust', 'service_type' => 'settlement', 'status' => 'invoiced', 'sq_ft' => 140, 'quoted_amount' => 125, 'final_amount' => 125],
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
                    'notes' => 'Seeded demo job for Podiumcroft ERP.',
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
            ['title' => 'Intake — Grant estate Dallas'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Photo day — Haddad Plano'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'catalog',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Catalog Photos Close More Bids',
                'excerpt' => 'Condition notes beat mystery thumbnails.',
                'cover' => 'https://images.unsplash.com/photo-1578321272176-b7bbc0679853?auto=format&fit=crop&w=1200&q=80',
                'body' => "Podiumcroft lights every lot so Dallas bidders know what they are raising on.",
            ],
            [
                'title' => 'Settlement Should Not Be a Black Box',
                'excerpt' => 'Consignors track premiums and proceeds on one job.',
                'cover' => 'https://images.unsplash.com/photo-1518998053901-5348d3961a04?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our ERP records buyer invoices and seller payouts against the sale calendar.",
            ],
            [
                'title' => 'Surplus Auctions Need Pickup Discipline',
                'excerpt' => 'Volume lots fail without clear removal windows.',
                'cover' => 'https://images.unsplash.com/photo-1563213126-a4273aed2016?auto=format&fit=crop&w=1200&q=80',
                'body' => "Commercial sales publish pickup SLAs before the hammer.",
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
            ['category' => 'issues', 'title' => 'Reserve not met on specialty lot', 'body' => "1. Confirm reserve on the lot.
2. Note underbid.
3. Discuss re-offer or return.
4. Update consignor."],
            ['category' => 'issues', 'title' => 'Bidder registration incomplete', 'body' => "Collect ID and deposit rules. Complete registration. Log on sale record."],
            ['category' => 'guides', 'title' => 'How to consign with Podiumcroft', 'body' => "1. Request intake.
2. Agree sale path.
3. Catalog lots.
4. Review settlement after sale."],
            ['category' => 'guides', 'title' => 'From intake to payout', 'body' => "Intake.
Catalog.
Market.
Auction.
Settle.
Payout."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add consignors.
2. Create an auction job.
3. Schedule catalog and sale days.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: auctions, inventory, invoices, scheduling.
Staff: catalog notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Buyer premium missing on invoice', 'body' => "Confirm sale settings. Recreate invoice lines. Record payment when paid."],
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
