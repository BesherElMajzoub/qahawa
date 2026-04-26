@extends('layouts.main')

@section('title', 'قهوجيين وصبابين قهوة بالرياض | ضيافة مناسبات احترافية')
@section('meta_description', 'قهوجيين وصبابين قهوة بالرياض للمناسبات والزواجات والمجالس والمعارض. طاقم ضيافة مدرب، أزياء موحدة، والتزام بالمواعيد. احجز عبر واتساب.')

@push('schema')
    <script type="application/ld+json">{!! app(\App\Services\Seo\SchemaBuilder::class)->localBusiness() !!}</script>
@endpush

@section('content')
    <section class="hero">
        <div class="container">
            <div class="hero-shell">
                <div class="hero-inner">
                    <span class="hero-kicker">ضيافة سعودية راقية داخل الرياض</span>
                    <h1>قهوجيين وصبابين قهوة بالرياض… <span class="hero-highlight">خل ضيافة ضيوفك علينا</span></h1>
                    <div class="hero-subhead">قهوجيين وقهوجيات وصبابين وصبابات قهوة بالرياض للزواجات والمجالس والاستقبالات</div>
                    <p>نوفر طاقم ضيافة للرجال والنساء يشمل قهوجيات بالرياض، صبابين قهوة بالرياض، صبابات قهوة، مباشرات قهوة، وضيافة مناسبات بالرياض مع تقديم قهوة وشاي حسب عدد الضيوف ونوع المناسبة</p>
                    <div class="hero-btns">
                        <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="cta_whatsapp_click" data-placement="home_hero" data-target="https://wa.me/{{ config('business.whatsapp') }}">احجز عبر واتساب</a>
                        <a href="tel:{{ config('business.phone') }}" class="btn btn-call" data-track="cta_call_click" data-placement="home_hero" data-target="tel:{{ config('business.phone') }}">اتصل الآن</a>
                    </div>
                    <div class="hero-cta-note">للحجز السريع: 0553797377 — أرسل نوع المناسبة والحي وعدد الضيوف</div>
                    <div class="trust-row">
                        <span class="trust-pill">خدمة داخل الرياض</span>
                        <span class="trust-pill">قهوجيين وقهوجيات</span>
                        <span class="trust-pill">صبابين وصبابات</span>
                        <span class="trust-pill">زي موحد</span>
                        <span class="trust-pill">زواجات ومجالس</span>
                        <span class="trust-pill">استجابة سريعة</span>
                    </div>
                </div>

                <div class="hero-visual" aria-label="مشهد ضيافة سعودية فاخرة">
                    <div class="hero-photo-card">
                        <img src="{{ asset('ChatGPT Image 27 أبريل 2026، 01_58_14 ص.png') }}" alt="قهوجيين وصبابين قهوة بالرياض لتقديم القهوة والشاي في ضيافة المناسبات والزواجات" loading="eager" width="640" height="720">
                        <div class="hero-photo-caption">
                            <strong>تقديم قهوة وشاي بالرياض</strong>
                            <span>تنظيم ضيافة يليق بضيوفكم من أول فنجان</span>
                        </div>
                    </div>
                    <div class="hero-floating-card">
                        <b>حجز سريع</b>
                        <span>واتساب أو اتصال مباشر داخل الرياض</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-badge">خدماتنا</span>
                <h2 class="section-title">خدمات الضيافة التي نقدمها</h2>
                <p class="section-desc">كل مناسبة تحتاج طريقة خدمة مختلفة. لذلك نساعدكم في اختيار عدد القهوجيين والصبابين والمباشرات حسب نوع المناسبة، عدد الضيوف، وموقعها في الرياض.</p>
            </div>
            <div class="grid grid-3">
                @foreach([
                    ['قهوجيين بالرياض', 'تقديم القهوة العربية والشاي واستقبال الضيوف في المجالس والزواجات.', 'قهوجيين-بالرياض', '☕'],
                    ['صبابين قهوة بالرياض', 'صب القهوة والشاي للضيوف بطريقة منظمة وسريعة داخل القاعات والمجالس.', 'صبابين-قهوة-بالرياض', '🫖'],
                    ['قهوجيات وصبابات بالرياض', 'طاقم نسائي للمناسبات الخاصة والأقسام النسائية وحفلات الزفاف.', 'قهوجيات-وصبابات-بالرياض', '✨'],
                    ['مباشرات قهوة بالرياض', 'مباشرات لاستقبال الضيفات وتنظيم الضيافة وتقديم المشروبات.', 'مباشرات-قهوة-بالرياض', '🍵'],
                    ['ضيافة زواجات بالرياض', 'تنسيق طاقم ضيافة كامل لحفلات الزواج والقاعات والاستراحات.', 'ضيافة-زواجات-بالرياض', '💒'],
                    ['ضيافة مناسبات بالرياض', 'حلول مرنة للمجالس والحفلات والمعارض وفعاليات الشركات.', 'ضيافة-مناسبات-بالرياض', '🎉'],
                ] as [$title, $desc, $slug, $icon])
                    <a class="service-card card" href="{{ url('/services/' . $slug) }}">
                        <div class="card-icon">{{ $icon }}</div>
                        <h3>{{ $title }}</h3>
                        <p>{{ $desc }}</p>
                        <span class="card-link">عرض التفاصيل</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff;">
        <div class="container">
            <div class="text-center">
                <span class="section-badge">لماذا نحن؟</span>
                <h2 class="section-title">لماذا تختار ضيافة الرياض؟</h2>
                <p class="section-desc">الضيافة ليست مجرد تقديم قهوة؛ هي ترتيب، حضور، لباقة، ومعرفة بتوقعات الضيوف في المناسبات السعودية.</p>
            </div>
            <div class="grid grid-3">
                <div class="card"><h3>طاقم مدرّب ومحترف</h3><p>نعتمد على أفراد يعرفون آداب تقديم القهوة والشاي والتعامل مع الضيوف بهدوء واحترام.</p></div>
                <div class="card"><h3>أزياء موحدة وأنيقة</h3><p>نحرص على مظهر مناسب يعكس جدية الخدمة ويلائم الزواجات والمجالس والفعاليات الرسمية.</p></div>
                <div class="card"><h3>التزام تام بالمواعيد</h3><p>ننسق وقت الحضور قبل المناسبة حتى يكون الطاقم جاهزا قبل بداية استقبال الضيوف.</p></div>
                <div class="card"><h3>تغطية جميع أحياء الرياض</h3><p>نخدم شمال الرياض وجنوبها وشرقها وغربها، إضافة إلى الأحياء والاستراحات القريبة.</p></div>
                <div class="card"><h3>أسعار تنافسية</h3><p>نقدم عرضا واضحا حسب مدة الخدمة وعدد أفراد الطاقم وموقع المناسبة دون مبالغة.</p></div>
                <div class="card"><h3>خبرة في أنواع المناسبات</h3><p>نخدم الزواجات والمجالس والمعارض والحفلات الخاصة وفعاليات الشركات والمناسبات النسائية.</p></div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-badge">المناسبات</span>
                <h2 class="section-title">المناسبات التي نخدمها</h2>
                <p class="section-desc">نرتب الخدمة بما يناسب طبيعة المناسبة. فزواج كبير يحتاج توزيع طاقم مختلف عن مجلس عائلي أو جناح في معرض.</p>
            </div>
            <div class="grid grid-4">
                @foreach(['زواجات', 'مجالس', 'حفلات تخرج', 'استقبالات', 'معارض', 'فعاليات شركات', 'مناسبات نسائية', 'حفلات خاصة'] as $event)
                    <div class="card text-center"><h3>{{ $event }}</h3><p>تنسيق ضيافة وقهوة حسب عدد الضيوف ومدة المناسبة.</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff;">
        <div class="container">
            <div class="text-center">
                <span class="section-badge">مناطق الرياض</span>
                <h2 class="section-title">نغطي جميع أحياء الرياض</h2>
                <p class="section-desc">أرسلوا موقع المناسبة عبر واتساب وسنؤكد أقرب طاقم متاح. هذه بعض المناطق الأكثر طلبا:</p>
            </div>
            <div class="links-bar" style="justify-content:center;margin-bottom:1.5rem;">
                <a href="{{ url('/districts/قهوجيين-شمال-الرياض') }}">شمال الرياض</a>
                <a href="{{ url('/districts/قهوجيين-جنوب-الرياض') }}">جنوب الرياض</a>
                <a href="{{ url('/districts/قهوجيين-شرق-الرياض') }}">شرق الرياض</a>
                <a href="{{ url('/districts/قهوجيين-غرب-الرياض') }}">غرب الرياض</a>
                <a href="{{ url('/districts/صبابين-قهوة-حي-النرجس') }}">حي النرجس</a>
                <a href="{{ url('/districts/صبابين-قهوة-حي-الملقا') }}">حي الملقا</a>
                <a href="{{ url('/districts/قهوجيين-حي-العليا') }}">حي العليا</a>
                <a href="{{ url('/districts/صبابين-قهوة-حي-الياسمين') }}">حي الياسمين</a>
            </div>
            <div class="cta-banner">
                <h2>احجز طاقم الضيافة حسب موقعك</h2>
                <p>اذكروا الحي أو أرسلوا اللوكيشن، وسنرتب معكم الوقت والعدد المناسب.</p>
                <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="booking_inquiry" data-placement="home_area_cta" data-target="https://wa.me/{{ config('business.whatsapp') }}">احجز طاقم الضيافة</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-badge">طريقة الحجز</span>
                <h2 class="section-title">كيف تحجز خدمة الضيافة؟</h2>
            </div>
            <div class="grid grid-3">
                <div class="card"><h3>1. تواصل معنا</h3><p>أرسلوا نوع المناسبة والحي والتاريخ وعدد الضيوف عبر واتساب أو اتصال مباشر.</p></div>
                <div class="card"><h3>2. نحدد التفاصيل</h3><p>نقترح عدد أفراد الطاقم ومدة الخدمة ونوضح السعر وطريقة التجهيز.</p></div>
                <div class="card"><h3>3. نصلك في الموعد</h3><p>يحضر الطاقم بالزي المتفق عليه قبل بداية المناسبة ليبدأ استقبال الضيوف بهدوء.</p></div>
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff;">
        <div class="container">
            <div class="text-center">
                <span class="section-badge">آراء العملاء</span>
                <h2 class="section-title">تجارب عملائنا</h2>
                <p class="section-desc">هذه نماذج مؤقتة لطريقة عرض التقييمات، وتستبدل بتقييمات حقيقية بعد جمع مراجعات العملاء.</p>
            </div>
            <div class="grid grid-3">
                <div class="card"><h3>أحمد م.</h3><p class="text-muted">حفل زواج - شمال الرياض</p><p>"خدمة ممتازة والطاقم كان محترف جدا. القهوة العربية كانت رائعة وإعجاب جميع الضيوف."</p></div>
                <div class="card"><h3>سارة ع.</h3><p class="text-muted">مجلس نسائي</p><p>"قهوجيات محترفات ومظهرهم أنيق. التنظيم كان ممتاز من البداية للنهاية."</p></div>
                <div class="card"><h3>خالد ر.</h3><p class="text-muted">فعالية شركة</p><p>"حجزنا صبابين قهوة لمعرضنا وكان الأداء فوق التوقعات. سنتعامل معهم مرة ثانية."</p></div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="text-center">
                <span class="section-badge">الأسئلة الشائعة</span>
                <h2 class="section-title">معلومات قبل الحجز</h2>
            </div>
            <div class="card faq-card" style="max-width:900px;margin:auto;">
                <details open><summary>كم قهوجي أحتاج لمناسبتي؟</summary><div class="faq-answer">يعتمد العدد على عدد الضيوف ونوع المكان ومدة الخدمة. نحدد لكم العدد المناسب بعد معرفة التفاصيل.</div></details>
                <details><summary>هل توفرون قهوجيات وصبابات؟</summary><div class="faq-answer">نعم، نوفر طاقما نسائيا للمناسبات الخاصة والأقسام النسائية حسب التوفر والحجز المسبق.</div></details>
                <details><summary>هل تغطون جميع أحياء الرياض؟</summary><div class="faq-answer">نغطي معظم أحياء الرياض، ويكفي إرسال الموقع لتأكيد التوفر ووقت الوصول.</div></details>
                <details><summary>هل يمكن الحجز في نفس اليوم؟</summary><div class="faq-answer">يمكن حسب توفر الطاقم، لكن نوصي بالحجز المبكر خاصة للزواجات ونهاية الأسبوع.</div></details>
                <details><summary>كيف أعرف السعر؟</summary><div class="faq-answer">أرسلوا نوع المناسبة والحي والتاريخ والمدة وعدد الضيوف، وسنقدم عرض سعر واضحا.</div></details>
            </div>
            <div class="text-center" style="margin-top:1rem;">
                <a href="{{ route('faq') }}" class="btn btn-outline">عرض جميع الأسئلة</a>
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff;">
        <div class="container">
            <div class="cta-banner">
                <h2>جاهزين لخدمة مناسبتكم</h2>
                <p>تواصلوا معنا الآن لحجز قهوجيين وصبابين قهوة بالرياض، وسنرتب لكم طاقم الضيافة المناسب.</p>
                <div class="hero-btns" style="justify-content:center;">
                    <a href="https://wa.me/{{ config('business.whatsapp') }}" class="btn btn-whatsapp" target="_blank" rel="nofollow noopener noreferrer" data-track="booking_inquiry" data-placement="home_final_cta" data-target="https://wa.me/{{ config('business.whatsapp') }}">احجز عبر واتساب</a>
                    <a href="tel:{{ config('business.phone') }}" class="btn btn-light" data-track="cta_call_click" data-placement="home_final_cta" data-target="tel:{{ config('business.phone') }}">اتصل الآن</a>
                </div>
            </div>
        </div>
    </section>
@endsection
