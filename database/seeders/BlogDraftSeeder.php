<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class BlogDraftSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            'نصائح-الضيافة' => $this->category('نصائح-الضيافة', 'نصائح الضيافة'),
            'مناسبات' => $this->category('مناسبات', 'مناسبات'),
            'القهوة-العربية' => $this->category('القهوة-العربية', 'القهوة العربية'),
            'تجارب-العملاء' => $this->category('تجارب-العملاء', 'تجارب العملاء'),
        ]);

        $posts = [
            [
                'title' => 'كيف تختار قهوجي مناسب لمناسبتك بالرياض',
                'slug' => 'كيف-تختار-قهوجي-مناسب',
                'focus_keyword' => 'اختيار قهوجي',
                'category' => 'نصائح-الضيافة',
                'link' => '/services/قهوجيين-بالرياض',
                'link_text' => 'قهوجيين بالرياض',
                'outline' => ['معايير اختيار القهوجي', 'المظهر واللباقة', 'عدد الضيوف وحجم المناسبة', 'أسئلة مهمة قبل الحجز'],
            ],
            [
                'title' => 'أفضل أنواع القهوة العربية للمناسبات',
                'slug' => 'افضل-انواع-القهوة-العربية-للمناسبات',
                'focus_keyword' => 'قهوة عربية للمناسبات',
                'category' => 'القهوة-العربية',
                'link' => '/services/صبابين-قهوة-بالرياض',
                'link_text' => 'صبابين قهوة بالرياض',
                'outline' => ['اختيار البن المناسب', 'الهيل والزعفران', 'طريقة التقديم', 'أخطاء شائعة في تجهيز القهوة'],
            ],
            [
                'title' => 'دليل ضيافة حفل الزواج الكامل',
                'slug' => 'دليل-ضيافة-حفل-الزواج',
                'focus_keyword' => 'ضيافة حفل زواج',
                'category' => 'مناسبات',
                'link' => '/services/ضيافة-زواجات-بالرياض',
                'link_text' => 'ضيافة زواجات بالرياض',
                'outline' => ['تخطيط الضيافة قبل الزواج', 'عدد القهوجيين والصبابين', 'القسم الرجالي والنسائي', 'جدول الخدمة أثناء الحفل'],
            ],
            [
                'title' => 'الفرق بين القهوجي والصباب — أيهما تحتاج؟',
                'slug' => 'الفرق-بين-القهوجي-والصباب',
                'focus_keyword' => 'الفرق بين قهوجي وصباب',
                'category' => 'نصائح-الضيافة',
                'link' => '/services/قهوجيين-بالرياض',
                'link_text' => 'قهوجيين بالرياض',
                'outline' => ['مهام القهوجي', 'مهام صباب القهوة', 'متى تحتاج الاثنين معا', 'أمثلة حسب نوع المناسبة'],
            ],
            [
                'title' => 'كم تكلفة استئجار قهوجي بالرياض',
                'slug' => 'تكلفة-استئجار-قهوجي-بالرياض',
                'focus_keyword' => 'تكلفة قهوجي بالرياض',
                'category' => 'نصائح-الضيافة',
                'link' => '/services/قهوجيين-بالرياض',
                'link_text' => 'حجز قهوجيين بالرياض',
                'outline' => ['العوامل المؤثرة في السعر', 'مدة المناسبة', 'عدد أفراد الطاقم', 'كيف تحصل على عرض واضح'],
            ],
            [
                'title' => '١٠ نصائح لتقديم ضيافة مميزة في مجلسك',
                'slug' => 'نصائح-ضيافة-مجلس',
                'focus_keyword' => 'ضيافة مجالس',
                'category' => 'نصائح-الضيافة',
                'link' => '/services/ضيافة-مناسبات-بالرياض',
                'link_text' => 'ضيافة مناسبات بالرياض',
                'outline' => ['ترتيب المجلس', 'القهوة والشاي', 'توزيع الضيافة', 'متى تحتاج فريق ضيافة'],
            ],
            [
                'title' => 'ضيافة المعارض والمؤتمرات — ماذا تحتاج؟',
                'slug' => 'ضيافة-معارض-ومؤتمرات',
                'focus_keyword' => 'ضيافة معارض',
                'category' => 'مناسبات',
                'link' => '/services/ضيافة-مناسبات-بالرياض',
                'link_text' => 'خدمات ضيافة بالرياض',
                'outline' => ['طبيعة ضيافة المعارض', 'عدد الصبابين المناسب', 'المظهر المهني', 'تنظيم الخدمة للزوار'],
            ],
            [
                'title' => 'مباشرات القهوة — الدليل الشامل',
                'slug' => 'دليل-مباشرات-القهوة',
                'focus_keyword' => 'مباشرات قهوة',
                'category' => 'نصائح-الضيافة',
                'link' => '/services/مباشرات-قهوة-بالرياض',
                'link_text' => 'مباشرات قهوة بالرياض',
                'outline' => ['ما هي المباشرة', 'مهام مباشرات القهوة', 'المناسبات المناسبة', 'كيف تحدد العدد'],
            ],
            [
                'title' => 'كيف تجهز ضيافة عزاء محترمة بالرياض',
                'slug' => 'ضيافة-عزاء-بالرياض',
                'focus_keyword' => 'ضيافة عزاء',
                'category' => 'مناسبات',
                'link' => '/services/ضيافة-مناسبات-بالرياض',
                'link_text' => 'ضيافة مناسبات بالرياض',
                'outline' => ['طبيعة ضيافة العزاء', 'الهدوء والاحترام', 'القهوة والشاي والماء', 'اختيار طاقم مناسب'],
            ],
            [
                'title' => 'قائمة المشروبات المثالية للمناسبات السعودية',
                'slug' => 'مشروبات-مناسبات-سعودية',
                'focus_keyword' => 'مشروبات مناسبات',
                'category' => 'القهوة-العربية',
                'link' => '/services/صبابين-قهوة-بالرياض',
                'link_text' => 'صبابين قهوة بالرياض',
                'outline' => ['القهوة العربية', 'الشاي', 'الماء والعصائر', 'ترتيب المشروبات حسب وقت المناسبة'],
            ],
            [
                'title' => 'أخطاء شائعة عند حجز خدمة ضيافة',
                'slug' => 'اخطاء-حجز-خدمة-ضيافة',
                'focus_keyword' => 'حجز خدمة ضيافة',
                'category' => 'نصائح-الضيافة',
                'link' => '/services/ضيافة-مناسبات-بالرياض',
                'link_text' => 'ضيافة مناسبات بالرياض',
                'outline' => ['تأخير الحجز', 'تقدير عدد الضيوف', 'عدم تحديد مدة الخدمة', 'اختيار عدد طاقم غير مناسب'],
            ],
            [
                'title' => 'ضيافة حفلات التخرج — أفكار وترتيبات',
                'slug' => 'ضيافة-حفلات-تخرج',
                'focus_keyword' => 'ضيافة حفل تخرج',
                'category' => 'مناسبات',
                'link' => '/services/ضيافة-مناسبات-بالرياض',
                'link_text' => 'ضيافة حفلات بالرياض',
                'outline' => ['طابع حفلات التخرج', 'اختيار الضيافة', 'توزيع القهوة والشاي', 'التنسيق مع العائلة'],
            ],
            [
                'title' => 'قهوجيات للمناسبات النسائية بالرياض',
                'slug' => 'قهوجيات-مناسبات-نسائية',
                'focus_keyword' => 'قهوجيات مناسبات نسائية',
                'category' => 'مناسبات',
                'link' => '/services/قهوجيات-وصبابات-بالرياض',
                'link_text' => 'قهوجيات وصبابات بالرياض',
                'outline' => ['خصوصية المناسبات النسائية', 'متى تحتاج قهوجيات', 'صبابات قهوة للحفلات', 'الحجز المبكر'],
            ],
            [
                'title' => 'كيف تحسب عدد طاقم الضيافة لمناسبتك',
                'slug' => 'حساب-عدد-طاقم-الضيافة',
                'focus_keyword' => 'عدد طاقم ضيافة',
                'category' => 'نصائح-الضيافة',
                'link' => '/services/قهوجيين-بالرياض',
                'link_text' => 'قهوجيين وصبابين بالرياض',
                'outline' => ['عدد الضيوف', 'مساحة المكان', 'مدة المناسبة', 'القسم الرجالي والنسائي'],
            ],
            [
                'title' => 'تاريخ القهوة العربية وأصول الكرم السعودي',
                'slug' => 'تاريخ-القهوة-العربية',
                'focus_keyword' => 'القهوة العربية السعودية',
                'category' => 'القهوة-العربية',
                'link' => '/services/تقديم-قهوة-وشاي-بالرياض',
                'link_text' => 'تقديم قهوة وشاي بالرياض',
                'outline' => ['مكانة القهوة العربية', 'رمزية الفنجان', 'القهوة في المناسبات', 'الكرم السعودي اليوم'],
            ],
        ];

        foreach ($posts as $data) {
            $category = $categories[$data['category']];

            $payload = $this->onlyExistingPostColumns([
                'title' => $data['title'],
                'slug' => $data['slug'],
                'excerpt' => $this->excerpt($data),
                'content' => $this->content($data),
                'featured_image_alt' => $data['title'] . ' في الرياض',
                'status' => 'draft',
                'published_at' => null,
                'meta_title' => mb_substr($data['title'] . ' | ضيافة الرياض الاحترافية', 0, 70),
                'meta_description' => mb_substr($this->excerpt($data), 0, 160),
                'focus_keyword' => $data['focus_keyword'],
                'schema_type' => 'BlogPosting',
                'schema_faq' => null,
                'reading_time' => 4,
                'author_name' => 'ضيافة الرياض الاحترافية',
                'enable_auto_internal_links' => true,
                'post_category_id' => $category->id,
                'category_id' => $category->id,
            ]);

            $post = Post::updateOrCreate(
                ['slug' => $data['slug']],
                $payload
            );

            if (method_exists($post, 'categories')) {
                $post->categories()->sync([$category->id]);
            }
        }
    }

    private function category(string $slug, string $name): PostCategory
    {
        $payload = ['name' => $name];

        if (Schema::hasColumn('post_categories', 'slug')) {
            return PostCategory::updateOrCreate(
                ['slug' => $slug],
                $payload
            );
        }

        return PostCategory::firstOrCreate($payload);
    }

    private function onlyExistingPostColumns(array $data): array
    {
        $table = (new Post())->getTable();

        return collect($data)
            ->filter(fn ($value, $column) => Schema::hasColumn($table, $column))
            ->all();
    }

    private function excerpt(array $data): string
    {
        return "مسودة مقال SEO عن {$data['focus_keyword']} لزوار الرياض، مع نصائح عملية وروابط داخلية إلى خدمات الضيافة المناسبة.";
    }

    private function content(array $data): string
    {
        $outline = collect($data['outline'])
            ->map(function ($heading) use ($data) {
                return <<<HTML
<h2>{$heading}</h2>
<p>اكتب هنا محتوى تفصيليا يخدم نية البحث حول <strong>{$data['focus_keyword']}</strong>، مع أمثلة محلية من الرياض ونصائح عملية تساعد العميل على اتخاذ قرار الحجز.</p>
HTML;
            })
            ->implode("\n\n");

        return <<<HTML
<p>هذه مسودة أولية لمقال بعنوان <strong>{$data['title']}</strong>. الهدف من المقال جذب الباحثين في الرياض بمحتوى معلوماتي مفيد، ثم توجيههم بشكل طبيعي إلى الخدمة المناسبة.</p>

{$outline}

<h2>متى تحتاج إلى خدمة ضيافة محترفة؟</h2>
<p>إذا كانت المناسبة تضم عددا كبيرا من الضيوف أو تحتاج إلى تقديم قهوة وشاي بشكل مستمر، فإن الاستعانة بطاقم ضيافة يوفر على صاحب المناسبة الوقت والجهد ويحافظ على مستوى الخدمة.</p>

<h2>خدمة مرتبطة</h2>
<p>للحجز أو معرفة التفاصيل يمكنكم زيارة صفحة <a href="{$data['link']}">{$data['link_text']}</a> والتواصل معنا عبر واتساب أو الاتصال المباشر.</p>
HTML;
    }
}