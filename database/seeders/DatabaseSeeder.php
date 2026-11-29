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
                'phone' => '(303) 555-0291',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hearthbowl.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0291',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'line@hearthbowl.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0291',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthbowl Kitchen',
            'company_phone' => '(303) 555-0291',
            'company_email' => 'hello@hearthbowl.example',
            'whatsapp' => '13035550291',
            'service_area' => 'Denver, LoHi, RiNo, Downtown & central Metro catering',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Signature Bowl', 'sku' => 'HB-BOWL', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 14, 'stock_qty' => 999],
            ['name' => 'Protein Plate', 'sku' => 'HB-PLATE', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 16, 'stock_qty' => 999],
            ['name' => 'Kids Meal', 'sku' => 'HB-KIDS', 'category' => 'service', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 999],
            ['name' => 'Catering Tray (10)', 'sku' => 'HB-TRAY-10', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 40],
            ['name' => 'Meal-Prep Pack (5)', 'sku' => 'HB-PREP-5', 'category' => 'package', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 50],
            ['name' => 'Extra Protein Scoop', 'sku' => 'HB-PROT', 'category' => 'inventory', 'unit_cost' => 1, 'unit_price' => 3, 'stock_qty' => 200],
            ['name' => 'House Hot Sauce Bottle', 'sku' => 'RTL-SAUCE', 'category' => 'retail', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 90],
            ['name' => 'Seasonal Bowl Special', 'sku' => 'HB-SEAS', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 15, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Ortega', 'email' => 'nina@riNoops.example', 'phone' => '(303) 555-5501', 'company' => 'RiNo Ops Hub', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2500 Larimer St'],
            ['name' => 'Tyler Grant', 'email' => 'tyler.grant@example.com', 'phone' => '(303) 555-5510', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Wewatta'],
            ['name' => 'Samira Ali', 'email' => 'samira@lohi.example', 'phone' => '(303) 555-5599', 'company' => 'LoHi Creative', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80211', 'address' => '2500 16th St'],
            ['name' => 'Owen Blake', 'email' => 'owen.blake@example.com', 'phone' => '(303) 555-5188', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80203', 'address' => '1000 Broadway'],
            ['name' => 'Priya Desai', 'email' => 'priya@unionstation.example', 'phone' => '(303) 555-5177', 'company' => 'Union Station Team', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1701 Wynkoop'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Office trays — RiNo Ops', 'service_type' => 'catering', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 480],
            ['customer' => 1, 'title' => 'Meal prep — Grant', 'service_type' => 'mealprep', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 65],
            ['customer' => 2, 'title' => 'Lunch bowls — LoHi Creative', 'service_type' => 'bowl', 'status' => 'quoted', 'sq_ft' => 25, 'quoted_amount' => 350],
            ['customer' => 3, 'title' => 'Kids party trays — Blake', 'service_type' => 'kids', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 96, 'final_amount' => 96],
            ['customer' => 4, 'title' => 'Seasonal drop — Union Station', 'service_type' => 'seasonal', 'status' => 'invoiced', 'sq_ft' => 60, 'quoted_amount' => 900, 'final_amount' => 900],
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
                    'notes' => 'Seeded demo job for Hearthbowl ERP.',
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
            ['title' => 'Catering walkthrough — Ortega'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Prep pickup — Grant'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(17, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Our Protein Pars Beat Guesswork',
                'excerpt' => 'Lunch dies when the chicken board lies.',
                'cover' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hearthbowl recounts proteins at open and mid-rush so the line stays honest.",
            ],
            [
                'title' => 'Catering Cutoffs Offices Can Trust',
                'excerpt' => 'Trays need prep time, not hope.',
                'cover' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Order windows live in ERP with delivery slots managers cannot silently override.",
            ],
            [
                'title' => 'Meal Prep Is Preorder Work',
                'excerpt' => 'Leftovers are not a meal-prep strategy.',
                'cover' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1200&q=80',
                'body' => "Packs are produced against confirmed counts before the week starts.",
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
            ['category' => 'issues', 'title' => 'Protein 86\'d mid-rush', 'body' => "1. Update the line board.
2. Adjust inventory.
3. Offer alternate proteins.
4. Note the 86 time for prep review."],
            ['category' => 'issues', 'title' => 'Catering tray late to office', 'body' => "Check dispatch notes, call the client, and log the delay reason on the job."],
            ['category' => 'guides', 'title' => 'New catering first order checklist', 'body' => "1. Confirm headcount.
2. Capture dietary splits.
3. Lock cutoff.
4. Assign delivery window.
5. Invoice deposit if required."],
            ['category' => 'guides', 'title' => 'From walk-in bowl to weekly meal prep', 'body' => "Try the line.
Pick proteins.
Preorder a pack.
Set pickup day.
Track feedback."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create catering or bowl jobs.
3. Schedule pickups.
4. Track prep inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: line and catering updates."],
            ['category' => 'troubleshoot', 'title' => 'Tray SKU shows stock but cooler is empty', 'body' => "Adjust inventory after prep. Link catering to open protein SKUs. Recount nightly."],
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
