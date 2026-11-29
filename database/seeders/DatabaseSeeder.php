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
                'phone' => '(512) 555-0147',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@velurawax.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0147',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@velurawax.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0147',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velura Wax Studio',
            'company_phone' => '(512) 555-0147',
            'company_email' => 'hello@velurawax.example',
            'whatsapp' => '15125550147',
            'service_area' => 'Austin, South Congress, Round Rock, Cedar Park & Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Brazilian Session', 'sku' => 'WX-BRZ', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Brow Sculpt Session', 'sku' => 'WX-BRW', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Facial Wax Combo', 'sku' => 'WX-FAC', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Hard Wax Beads (lb)', 'sku' => 'SUP-HARD', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Soft Wax Tin', 'sku' => 'SUP-SOFT', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Aftercare Lotion Kit', 'sku' => 'SUP-AC', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 80],
            ['name' => 'Wax Warmer (station)', 'sku' => 'EQ-WRM', 'category' => 'equipment', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'First-Timer Consult', 'sku' => 'WX-CON', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 15, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Santos', 'email' => 'riley@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Congress Ave'],
            ['name' => 'Jordan Hale', 'email' => 'jordan@southsidepm.com', 'phone' => '(512) 555-3310', 'company' => 'Southside Studios', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4200 S 1st St'],
            ['name' => 'Casey Ng', 'email' => 'ops@cedarparkspa.com', 'phone' => '(512) 555-3399', 'company' => 'Cedar Park Spa Co-op', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '200 N Bell Blvd'],
            ['name' => 'Morgan Ellis', 'email' => 'morgan.ellis@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main St'],
            ['name' => 'Avery Kim', 'email' => 'avery@oakandpine.org', 'phone' => '(512) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '301 Congress Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brazilian + underarm membership', 'service_type' => 'brazilian', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 95],
            ['customer' => 1, 'title' => 'Brow sculpt series — Southside', 'service_type' => 'brow', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 112],
            ['customer' => 2, 'title' => 'Full leg package — Cedar Park', 'service_type' => 'legs', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 85],
            ['customer' => 3, 'title' => 'Facial wax combo', 'service_type' => 'facial', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 35, 'final_amount' => 35],
            ['customer' => 4, 'title' => 'First-timer consult + Brazilian', 'service_type' => 'consult', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 80, 'final_amount' => 80],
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
                    'notes' => 'Seeded demo job for Velura ERP.',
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
            ['title' => 'Brazilian — Santos'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brazilian',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Brow sculpt — Southside Studios'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'brow',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Long to Wait Between Brazilian Visits',
                'excerpt' => 'Growth stage matters more than the calendar.',
                'cover' => 'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Velura books when hair is long enough for a clean pull — rushing creates breakage, not smoother skin.",
            ],
            [
                'title' => 'Brow Maps Beat Guesswork',
                'excerpt' => 'Your next artist should not reinvent your arch.',
                'cover' => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store shape notes and photos so brow sculpting stays consistent across the team.",
            ],
            [
                'title' => 'Aftercare That Actually Reduces Bumps',
                'excerpt' => 'Skip the tight workout and the mystery scrub.',
                'cover' => 'https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our aftercare kits and timing notes are part of every first Brazilian — not an afterthought.",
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
            ['category' => 'issues', 'title' => 'Redness lasting more than a day', 'body' => "1. Cool compress.
2. Skip actives 24–48h.
3. Check fragrance in aftercare.
4. Note sensitivity on the client record."],
            ['category' => 'issues', 'title' => 'Ingrowns after leg wax', 'body' => "Exfoliate gently after 48h. Avoid tight fabric early. Book a consult if bumps persist."],
            ['category' => 'guides', 'title' => 'Prep for your first Brazilian', 'body' => "1. Grow hair to ~1/4 inch.
2. Skip retinoids 48h.
3. Wear loose clothes.
4. Arrive hydrated."],
            ['category' => 'guides', 'title' => 'From booking to aftercare', 'body' => "Book.
Prep notes.
Service.
Aftercare kit.
Follow-up reminder."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an appointment job.
3. Schedule chairs.
4. Track wax and aftercare stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: chair-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Hard wax beads show zero mid-week', 'body' => "Confirm deliveries. Adjust stock after open. Hold lots against open booking days."],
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
