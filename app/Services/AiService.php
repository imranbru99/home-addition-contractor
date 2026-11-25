<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    protected array $faq = [
        'estimate' => 'Timberline Roomworks offers complimentary design consults and site estimates across Denver–Boulder. Most visits take 45–90 minutes for measuring, foundation review, and style goals. Call (303) 555-0187 or use the contact form.',
        'addition' => 'Single-story room additions on the Front Range typically run 8–16 weeks from permit to punch list, depending on foundation type, weather, and finishes. We share a Gantt-style milestone plan before groundbreaking.',
        'second' => 'Second-story additions need structural engineering, temporary roofing, and careful sequencing. Expect longer lead times for steel, lumber, and inspection windows — we stage weather protection first.',
        'adu' => 'Accessory dwelling units (ADUs / casitas) follow local zoning, setbacks, and utility capacity rules. Timberline handles design coordination, permitting support, and build-out for garage conversions or detached studios.',
        'permit' => 'Most additions require building, electrical, plumbing, and mechanical permits. We prepare drawings with our design partners and walk them through city/county review so you are never guessing the status.',
        'foundation' => 'We evaluate soil reports, frost depth, drainage, and existing footing ties before recommending slab, crawlspace, or basement foundations for your addition footprint.',
        'cost' => 'Front Range room additions commonly range $250–$450+ per finished sq ft depending on complexity, fenestration, and finishes. Exact pricing follows design development and a site visit.',
        'warranty' => 'Structural and craftsmanship workmanship is warranted for 2 years; manufacturer warranties cover windows, roofing, and HVAC equipment as specified.',
        'schedule' => 'Peak demand is late spring through early fall. Book design consults 4–8 weeks ahead; winter builds continue indoors once the shell is dried-in.',
        'payment' => 'We accept ACH, card, and check. Progress draws follow milestone inspections: deposit, foundation, dried-in, finishes, and final.',
    ];

    public function chat(string $message, string $context = 'public'): string
    {
        $message = trim($message);
        if ($message === '') {
            return 'Ask us anything about home additions, ADUs, second stories, permits, or timelines.';
        }

        if ($reply = $this->callProvider($message, $context)) {
            return $reply;
        }

        return $this->demoReply($message, $context);
    }

    public function generateContent(string $prompt, string $type = 'blog'): string
    {
        $system = match ($type) {
            'service' => 'Write a concise home addition service description for Timberline Roomworks in Denver–Boulder, CO.',
            'automation' => 'Suggest practical ERP automation ideas for a home addition contractor.',
            'troubleshoot' => 'Help a home addition company admin troubleshoot operations, scheduling, permits, or inventory.',
            default => 'Write helpful blog content for homeowners about home additions and expansions.',
        };

        if ($reply = $this->callProvider($prompt, $type, $system)) {
            return $reply;
        }

        return $this->demoContent($prompt, $type);
    }

    protected function callProvider(string $message, string $context, ?string $system = null): ?string
    {
        $system ??= 'You are the helpful assistant for Timberline Roomworks, a Denver–Boulder home addition contractor. Be concise, practical, and friendly. Never invent fake licenses.';

        $openaiKey = config('services.openai.key') ?: env('OPENAI_API_KEY');
        if ($openaiKey) {
            try {
                $response = Http::withToken($openaiKey)
                    ->timeout(25)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                        'messages' => [
                            ['role' => 'system', 'content' => $system],
                            ['role' => 'user', 'content' => $message],
                        ],
                        'temperature' => 0.5,
                    ]);

                if ($response->successful()) {
                    return trim((string) data_get($response->json(), 'choices.0.message.content'));
                }
            } catch (\Throwable) {
                // fall through
            }
        }

        $geminiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');
        if ($geminiKey) {
            try {
                $response = Http::timeout(25)
                    ->post('https://generativelanguage.googleapis.com/v1beta/models/'.env('GEMINI_MODEL', 'gemini-1.5-flash').':generateContent?key='.$geminiKey, [
                        'contents' => [
                            ['parts' => [['text' => $system."\n\nUser: ".$message]]],
                        ],
                    ]);

                if ($response->successful()) {
                    return trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text'));
                }
            } catch (\Throwable) {
                // fall through
            }
        }

        return null;
    }

    protected function demoReply(string $message, string $context): string
    {
        $lower = Str::lower($message);

        foreach ($this->faq as $key => $answer) {
            if (Str::contains($lower, $key) || Str::contains($lower, Str::plural($key))) {
                return $answer.' (Demo FAQ mode — add OPENAI_API_KEY or GEMINI_API_KEY for live AI.)';
            }
        }

        if (Str::contains($lower, ['price', 'cost', 'how much', 'quote', 'budget'])) {
            return $this->faq['cost'].' (Demo FAQ mode.)';
        }

        if (Str::contains($lower, ['book', 'appoint', 'when', 'avail', 'timeline'])) {
            return $this->faq['schedule'].' (Demo FAQ mode.)';
        }

        if (Str::contains($lower, ['sunroom', 'kitchen', 'master', 'bedroom', 'garage'])) {
            return 'Timberline designs room additions, kitchen expansions, master suites, sunrooms, and garage ADUs to match your home’s architecture and Front Range climate. Share your goals via the contact form for a consult. (Demo FAQ mode.)';
        }

        if ($context === 'troubleshoot') {
            return 'Check permit status, material lead times, and inspection holds first. Confirm lumber/window SKUs on the job ticket match inventory reservations, then re-sync the field calendar. (Demo mode.)';
        }

        return 'Thanks for reaching out to Timberline Roomworks. We design and build home additions, second stories, ADUs, and kitchen expansions across Denver–Boulder. Ask about estimates, permits, foundations, or timelines — or call (303) 555-0187. (Demo FAQ mode.)';
    }

    protected function demoContent(string $prompt, string $type): string
    {
        return match ($type) {
            'service' => "## Crafted for {$prompt}\n\nTimberline Roomworks sequences foundation, framing, envelope, and finishes so your addition feels original to the house. Expect clear milestones, weather-aware scheduling, and tidy jobsites on the Front Range.",
            'automation' => "1. Auto-create design consults from web leads.\n2. Low-stock alerts for framing hardware and flashing.\n3. Weather-based exterior framing reschedule suggestions.\n4. Invoice draft when inspection status hits final.\n5. Follow-up SMS 14 days after punch list closeout.\n\nPrompt: {$prompt}",
            'troubleshoot' => "Likely causes for \"{$prompt}\": inspection hold, missing material reservation, or unpaid progress draw blocking the next phase. Verify the addition job record, inventory pulls, and invoice status before reassigning crews.",
            default => "# {$prompt}\n\nHomeowners often underestimate permit and foundation time. Design, engineer, permit, then build. Timberline documents each stage so your addition stays dry through Colorado snow and hail seasons.\n\n(Demo generator — configure API keys for live content.)",
        };
    }
}
