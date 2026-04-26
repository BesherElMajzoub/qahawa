<?php

namespace Database\Seeders;

use App\Models\PostCategory;
use App\Models\StaticPage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NicheCleanupSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('post_post_category')->truncate();
        DB::table('post_slugs')->truncate();
        DB::table('posts')->truncate();
        DB::table('programmatic_pages')->truncate();
        DB::table('post_categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        foreach ([
            ['نصائح الضيافة', 'نصائح-الضيافة'],
            ['مناسبات', 'مناسبات'],
            ['القهوة العربية', 'القهوة-العربية'],
            ['تجارب العملاء', 'تجارب-العملاء'],
        ] as [$name, $slug]) {
            PostCategory::create(['name' => $name, 'slug' => $slug]);
        }

        foreach ([
            ['home', 'قهوجيين وصبابين قهوة بالرياض', 'قهوجيين وصبابين قهوة بالرياض | ضيافة مناسبات احترافية', 'قهوجيين وصبابين قهوة بالرياض للمناسبات والزواجات والمجالس والمعارض.'],
            ['contact', 'تواصل معنا', 'تواصل معنا — احجز طاقم ضيافتك الآن', 'تواصل مع ضيافة الرياض الاحترافية لحجز قهوجيين وصبابين قهوة ومباشرات للمناسبات في الرياض.'],
            ['faq', 'الأسئلة الشائعة', 'الأسئلة الشائعة عن خدمات الضيافة والقهوجيين', 'إجابات شاملة عن حجز قهوجيين وصبابين قهوة ومباشرات ضيافة بالرياض.'],
        ] as [$slug, $title, $metaTitle, $metaDescription]) {
            StaticPage::updateOrCreate(
                ['slug' => $slug],
                ['title' => $title, 'meta_title' => $metaTitle, 'meta_description' => $metaDescription]
            );
        }
    }
}
