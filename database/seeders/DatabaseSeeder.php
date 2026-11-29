<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Job;
use App\Models\KbArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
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

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Timberline Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(303) 555-0187',
            ]
        );
        $admin->syncRoles(['admin']);

        $manager = User::query()->updateOrCreate(
            ['email' => 'manager@timberline.example'],
            [
                'name' => 'Avery Quinn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0191',
            ]
        );
        $manager->syncRoles(['manager']);

        $staff = User::query()->updateOrCreate(
            ['email' => 'crew@timberline.example'],
            [
                'name' => 'Diego Morales',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0194',
            ]
        );
        $staff->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Timberline Roomworks',
            'phone' => '(303) 555-0187',
            'email' => 'hello@timberlineroomworks.example',
            'address' => '1640 Pearl St, Boulder, CO 80302',
            'whatsapp' => '+13035550187',
            'service_area' => 'Denver, Boulder, Louisville, Lafayette, Longmont, Superior',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $services = [
            [
                'name' => 'Single-Story Room Addition',
                'slug' => 'single-story-room-addition',
                'tagline' => 'Seamless square footage that matches your home',
                'summary' => 'Family rooms, bedrooms, and flex spaces with matched roof lines and envelope detailing.',
                'description' => "We survey structure, drainage, and utility capacity before drawing the footprint.\nFoundation, framing, windows, and finishes are sequenced so the addition feels original — not bolted on.\nTypical timeline: 8–16 weeks after permits, weather permitting.",
                'image_url' => 'https://images.unsplash.com/photo-1600607687644-c7171b42498f?auto=format&fit=crop&w=1200&q=80',
                'base_price' => 85000,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Second-Story Addition',
                'slug' => 'second-story-addition',
                'tagline' => 'Go up when the lot says stay put',
                'summary' => 'Structural engineering, temporary weather protection, and carefully staged framing above living space.',
                'description' => "Second stories demand engineering, temporary roofing, and quiet logistics for occupied homes.\nTimberline coordinates steel, lumber, and inspection windows so your first floor stays livable.\nIdeal when setbacks block ground-level expansion.",
                'image_url' => 'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=1200&q=80',
                'base_price' => 180000,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Kitchen Expansion',
                'slug' => 'kitchen-expansion',
                'tagline' => 'More workspace without losing the soul of the house',
                'summary' => 'Bump-outs and open plans that respect load paths, plumbing stacks, and daylight.',
                'description' => "Kitchen expansions blend cabinetry planning with structural openings and envelope upgrades.\nWe stage temporary kitchens when needed and protect adjacent living areas.\nExpect coordinated electrical, HVAC, and finish schedules.",
                'image_url' => 'https://images.unsplash.com/photo-1600489000027-7c3546ecb8e8?auto=format&fit=crop&w=1200&q=80',
                'base_price' => 65000,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Sunroom & Four-Season Room',
                'slug' => 'sunroom-four-season',
                'tagline' => 'Daylight that works in Colorado winters',
                'summary' => 'Insulated glass, thermal breaks, and HVAC integration for year-round comfort.',
                'description' => "Front Range sunrooms need more than screens — they need glass performance, shading strategy, and moisture control.\nWe specify systems rated for hail and UV, then tie into existing heating and cooling.",
                'image_url' => 'https://images.unsplash.com/photo-1600047509782-cfed053f6cc3?auto=format&fit=crop&w=1200&q=80',
                'base_price' => 48000,
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'ADU / Casita Build',
                'slug' => 'adu-casita-build',
                'tagline' => 'Guest suites and rental-ready studios',
                'summary' => 'Garage conversions and detached ADUs aligned with local zoning and utility capacity.',
                'description' => "Accessory dwellings unlock multi-generational living and flexible income.\nTimberline navigates setbacks, parking, and separate metering options while delivering finished living space.",
                'image_url' => 'https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?auto=format&fit=crop&w=1200&q=80',
                'base_price' => 120000,
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Master Suite Addition',
                'slug' => 'master-suite-addition',
                'tagline' => 'Private retreats with spa baths and quiet HVAC',
                'summary' => 'Primary bedroom and bath additions with acoustic detailing and balanced daylight.',
                'description' => "Master suites need privacy, ventilation, and finishes that feel intentional.\nWe plan plumbing stacks, radiant or forced-air zones, and closet systems before framing starts.",
                'image_url' => 'https://images.unsplash.com/photo-1600210492489-529f142f1aa9?auto=format&fit=crop&w=1200&q=80',
                'base_price' => 95000,
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }

        $products = [
            ['name' => 'Engineered LVL Beam 5.25x11.875', 'sku' => 'FRM-LVL-525', 'category' => 'Framing', 'unit_cost' => 186, 'unit_price' => 265, 'stock_qty' => 18, 'unit' => 'each', 'reorder_level' => 4],
            ['name' => 'Hurricane Tie H1Z', 'sku' => 'HDW-H1Z-50', 'category' => 'Hardware', 'unit_cost' => 1.8, 'unit_price' => 3.6, 'stock_qty' => 240, 'unit' => 'each', 'reorder_level' => 60],
            ['name' => 'Ice & Water Shield Roll', 'sku' => 'ENV-IWS-36', 'category' => 'Envelope', 'unit_cost' => 92, 'unit_price' => 145, 'stock_qty' => 22, 'unit' => 'roll', 'reorder_level' => 6],
            ['name' => 'Flashing Coil Stock Aluminum', 'sku' => 'ENV-FLA-AL', 'category' => 'Envelope', 'unit_cost' => 48, 'unit_price' => 79, 'stock_qty' => 30, 'unit' => 'coil', 'reorder_level' => 8],
            ['name' => 'Vinyl Window Double-Hung 36x60', 'sku' => 'WIN-DH-3660', 'category' => 'Windows', 'unit_cost' => 310, 'unit_price' => 485, 'stock_qty' => 12, 'unit' => 'each', 'reorder_level' => 3],
            ['name' => 'Spray Foam Kit Closed-Cell', 'sku' => 'INS-SPF-CC', 'category' => 'Insulation', 'unit_cost' => 420, 'unit_price' => 590, 'stock_qty' => 8, 'unit' => 'kit', 'reorder_level' => 2],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product);
        }

        $customers = [
            ['name' => 'Nora Ellison', 'email' => 'nora.ellison@example.com', 'phone' => '(303) 555-3301', 'address' => '412 Mapleton Ave', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80304'],
            ['name' => 'James Whitaker', 'email' => 'james.whitaker@example.com', 'phone' => '(303) 555-3308', 'address' => '88 Sycamore Ct', 'city' => 'Louisville', 'state' => 'CO', 'zip' => '80027'],
            ['name' => 'Sofia Rahman', 'email' => 'sofia.rahman@example.com', 'phone' => '(303) 555-3315', 'address' => '1209 Spruce St', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80218'],
            ['name' => 'The Patel Household', 'email' => 'patel.home@example.com', 'phone' => '(303) 555-3320', 'address' => '55 Horizon Ridge', 'city' => 'Lafayette', 'state' => 'CO', 'zip' => '80026'],
        ];
        $customerModels = [];
        foreach ($customers as $customer) {
            $customerModels[] = Customer::query()->updateOrCreate(['email' => $customer['email']], $customer);
        }

        $room = Service::query()->where('slug', 'single-story-room-addition')->first();
        $second = Service::query()->where('slug', 'second-story-addition')->first();

        $jobs = [
            [
                'job_number' => 'TR-2401',
                'customer_id' => $customerModels[0]->id,
                'service_id' => $room?->id,
                'assigned_to' => $staff->id,
                'title' => 'Ellison family room bump-out',
                'status' => 'completed',
                'priority' => 'normal',
                'property_address' => '412 Mapleton Ave, Boulder',
                'scheduled_start' => now()->subDays(90)->toDateString(),
                'scheduled_end' => now()->subDays(40)->toDateString(),
                'estimated_amount' => 92000,
                'final_amount' => 96850,
            ],
            [
                'job_number' => 'TR-2408',
                'customer_id' => $customerModels[1]->id,
                'service_id' => $second?->id,
                'assigned_to' => $staff->id,
                'title' => 'Whitaker second-story master',
                'status' => 'in_progress',
                'priority' => 'high',
                'property_address' => '88 Sycamore Ct, Louisville',
                'scheduled_start' => now()->subDays(14)->toDateString(),
                'scheduled_end' => now()->addDays(45)->toDateString(),
                'estimated_amount' => 215000,
                'final_amount' => null,
            ],
            [
                'job_number' => 'TR-2412',
                'customer_id' => $customerModels[2]->id,
                'service_id' => $room?->id,
                'assigned_to' => $manager->id,
                'title' => 'Rahman sunroom-to-office',
                'status' => 'scheduled',
                'priority' => 'normal',
                'property_address' => '1209 Spruce St, Denver',
                'scheduled_start' => now()->addDays(12)->toDateString(),
                'scheduled_end' => now()->addDays(55)->toDateString(),
                'estimated_amount' => 54000,
                'final_amount' => null,
            ],
        ];

        $jobModels = [];
        foreach ($jobs as $job) {
            $jobModels[] = Job::query()->updateOrCreate(['job_number' => $job['job_number']], $job);
        }

        $invoice = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-2401'],
            [
                'customer_id' => $customerModels[0]->id,
                'job_id' => $jobModels[0]->id,
                'issue_date' => now()->subDays(35)->toDateString(),
                'due_date' => now()->subDays(5)->toDateString(),
                'status' => 'paid',
                'subtotal' => 96850,
                'tax' => 7748,
                'total' => 104598,
                'amount_paid' => 104598,
                'notes' => 'Thank you for choosing Timberline Roomworks.',
            ]
        );

        Payment::query()->updateOrCreate(
            ['reference' => 'ACH-99102'],
            [
                'invoice_id' => $invoice->id,
                'amount' => 104598,
                'paid_at' => now()->subDays(20)->toDateString(),
                'method' => 'ach',
                'notes' => 'Final milestone payment',
            ]
        );

        Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-2408'],
            [
                'customer_id' => $customerModels[1]->id,
                'job_id' => $jobModels[1]->id,
                'issue_date' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(14)->toDateString(),
                'status' => 'sent',
                'subtotal' => 45000,
                'tax' => 3600,
                'total' => 48600,
                'amount_paid' => 20000,
                'notes' => 'Progress draw — dried-in milestone',
            ]
        );

        Appointment::query()->updateOrCreate(
            ['title' => 'Rahman design consult'],
            [
                'customer_id' => $customerModels[2]->id,
                'job_id' => $jobModels[2]->id,
                'assigned_to' => $manager->id,
                'type' => 'estimate',
                'status' => 'confirmed',
                'starts_at' => now()->addDays(3)->setTime(10, 0),
                'ends_at' => now()->addDays(3)->setTime(11, 30),
                'location' => '1209 Spruce St, Denver',
            ]
        );

        Appointment::query()->updateOrCreate(
            ['title' => 'Whitaker framing walkthrough'],
            [
                'customer_id' => $customerModels[1]->id,
                'job_id' => $jobModels[1]->id,
                'assigned_to' => $staff->id,
                'type' => 'walkthrough',
                'status' => 'scheduled',
                'starts_at' => now()->addDay()->setTime(14, 0),
                'ends_at' => now()->addDay()->setTime(15, 0),
                'location' => '88 Sycamore Ct, Louisville',
            ]
        );

        $posts = [
            [
                'title' => 'When a bump-out beats a full second story',
                'slug' => 'bump-out-vs-second-story',
                'excerpt' => 'Lot setbacks, foundation capacity, and budget usually decide — here is how Timberline weighs the options.',
                'body' => "Going up looks dramatic, but a well-designed bump-out often solves circulation and daylight without temporary roofing drama.\n\nWe compare structural capacity, drainage, and HOA sightlines before recommending a path. Sometimes the answer is a hybrid: expand the kitchen on grade and reclaim attic volume later.\n\nBring sketches or Pinterest boards — we turn them into buildable plans with permit-ready details.",
                'cover_image' => 'https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=1200&q=80',
                'category' => 'planning',
                'is_published' => true,
                'published_at' => now()->subDays(14),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Front Range envelope details that survive hail season',
                'slug' => 'front-range-envelope-hail',
                'excerpt' => 'Flashing, ice shield, and impact-rated glass matter more than pretty elevations.',
                'body' => "Colorado weather punishes lazy roof-to-wall junctions. Timberline specs ice-and-water membranes at valleys and eaves, then details kick-out flashing at every roof-wall intersection.\n\nWindows get impact ratings matched to exposure. Skipping those steps is how leaks show up after the first May storm.",
                'cover_image' => 'https://images.unsplash.com/photo-1600585154084-4e5fe7c39198?auto=format&fit=crop&w=1200&q=80',
                'category' => 'envelope',
                'is_published' => true,
                'published_at' => now()->subDays(8),
                'author_id' => $manager->id,
            ],
            [
                'title' => 'How long will my addition disrupt daily life?',
                'slug' => 'addition-living-through-build',
                'excerpt' => 'Dust control, temporary access, and milestone communication keep families sane.',
                'body' => "Most single-story additions keep the existing home livable with plastic barriers and temporary HVAC balancing.\n\nSecond stories are louder during framing weeks — we schedule noisy work windows and keep a daily superintendent note in the ERP so you always know tomorrow’s plan.",
                'cover_image' => 'https://images.unsplash.com/photo-1600210492489-529f142f1aa9?auto=format&fit=crop&w=1200&q=80',
                'category' => 'tips',
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'author_id' => $admin->id,
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(['slug' => $post['slug']], $post);
        }

        $articles = [
            [
                'title' => 'Settlement cracks after a poorly tied foundation',
                'slug' => 'settlement-poor-foundation-tie',
                'category' => 'common-issues',
                'summary' => 'New additions that skip proper footing ties can crack drywall within a season.',
                'body' => "1. Confirm geotech recommendations for frost depth and soil bearing.\n2. Tie new footings into existing with engineered details.\n3. Control moisture at the perimeter drain.\n4. Monitor crack gauges after drywall.\nTimberline flags this during estimates whenever we see mismatched slab edges.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Step-by-step: preparing your home for addition day one',
                'slug' => 'prep-home-addition-day-one',
                'category' => 'guides',
                'summary' => 'What homeowners can do the week before groundbreaking.',
                'body' => "1. Clear the work zone and garden beds.\n2. Confirm temporary fence and dumpster placement.\n3. Lock pets indoors during excavation.\n4. Review color/fixture selections if finishes are packaged.\n5. Reserve driveway space for deliveries.\nWe handle utilities locate, erosion control, and neighbor notices.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Admin manual: creating an addition project in ERP',
                'slug' => 'admin-manual-create-project',
                'category' => 'admin-manual',
                'summary' => 'How staff open projects, assign crews, and link invoices.',
                'body' => "1. Create or select the customer.\n2. Open Addition Projects → Create.\n3. Assign service type and superintendent.\n4. Set status to scheduled once deposit is logged.\n5. Add appointments for consults and inspections.\n6. When milestones complete, create invoice and record payment.\nManagers can override priority; staff should not void invoices.",
                'sort_order' => 3,
            ],
            [
                'title' => 'Troubleshooting: window SKUs show negative stock',
                'slug' => 'troubleshoot-negative-window-stock',
                'category' => 'troubleshooting',
                'summary' => 'Usually a missed receiving entry or double job reservation.',
                'body' => "1. Check recent project material notes.\n2. Confirm purchase receipts were entered.\n3. Adjust stock with a counted physical inventory.\n4. Raise reorder_level if crews stage extras for breakage.\nUse AI Assistants → Troubleshooting for suggested automation rules.",
                'sort_order' => 4,
            ],
            [
                'title' => 'Permit sequence for Boulder County additions',
                'slug' => 'permit-sequence-boulder-county',
                'category' => 'guides',
                'summary' => 'Design, energy, structural, then building — and why order matters.',
                'body' => "Most Front Range jurisdictions want architectural plans, structural calcs, and energy compliance before issuing a building permit.\nElectrical, plumbing, and mechanical follow as sub-permits. Ask during consults if your HOA adds a design review layer — we schedule it early.",
                'sort_order' => 5,
            ],
            [
                'title' => 'Admin manual: AI content & chatbot modes',
                'slug' => 'admin-manual-ai-tools',
                'category' => 'admin-manual',
                'summary' => 'How demo FAQ mode and live API keys work.',
                'body' => "Public chatbot uses FAQ fallbacks when OPENAI_API_KEY and GEMINI_API_KEY are empty.\nIn /admin → AI Assistants you can generate blog drafts, service copy, automation ideas, and troubleshooting notes.\nNever paste customer secrets into prompts.",
                'sort_order' => 6,
            ],
        ];
        foreach ($articles as $article) {
            KbArticle::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article + ['is_published' => true]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
