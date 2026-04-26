<?php

namespace Database\Seeders;

use App\Models\SeoInternalLink;
use Illuminate\Database\Seeder;

class SeoInternalLinkSeeder extends Seeder
{
    public function run(): void
    {
        SeoInternalLink::truncate();

        foreach ([
            ['قهوجيين بالرياض', '/services/قهوجيين-بالرياض', 100],
            ['صبابين قهوة بالرياض', '/services/صبابين-قهوة-بالرياض', 95],
            ['قهوجيات وصبابات', '/services/قهوجيات-وصبابات-بالرياض', 90],
            ['مباشرات قهوة', '/services/مباشرات-قهوة-بالرياض', 85],
            ['ضيافة زواجات', '/services/ضيافة-زواجات-بالرياض', 80],
            ['ضيافة مناسبات', '/services/ضيافة-مناسبات-بالرياض', 75],
        ] as [$phrase, $targetUrl, $priority]) {
            SeoInternalLink::create([
                'phrase' => $phrase,
                'target_url' => $targetUrl,
                'priority' => $priority,
                'enabled' => true,
            ]);
        }
    }
}
