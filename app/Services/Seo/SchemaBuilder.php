<?php

namespace App\Services\Seo;

use App\Models\Post;
use App\Models\ProgrammaticPage;
use App\Models\ServicePage;

class SchemaBuilder
{
    public function forPost(Post $post): string
    {
        $schema = match ($post->schema_type) {
            'FAQPage' => $this->faqPage($post),
            'BlogPosting' => $this->blogPosting($post),
            'NewsArticle' => $this->newsArticle($post),
            default => $this->article($post),
        };

        return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function forProgrammaticPage(ProgrammaticPage $page): string
    {
        return json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $page->title,
            'description' => $page->meta_description,
            'url' => $page->getEffectiveCanonical(),
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function forServicePage(ServicePage $service): string
    {
        return json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'serviceType' => $service->title,
            'url' => $service->getEffectiveCanonical(),
            'description' => $service->meta_description,
            'provider' => [
                '@type' => 'LocalBusiness',
                'name' => config('business.name'),
                'telephone' => config('business.phone'),
            ],
            'areaServed' => [
                '@type' => 'City',
                'name' => config('business.city', 'الرياض'),
            ],
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'SAR',
                'availability' => 'https://schema.org/InStock',
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function breadcrumb(array $items): string
    {
        $listItems = [];
        foreach ($items as $i => $item) {
            $listItems[] = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function localBusiness(): string
    {
        return json_encode([
            '@context' => 'https://schema.org',
            '@type' => ['LocalBusiness', 'EventPlanner'],
            'name' => config('business.name'),
            'url' => url('/'),
            'telephone' => config('business.phone'),
            'image' => asset(config('business.og_image')),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => config('business.city', 'الرياض'),
                'addressRegion' => config('business.region', 'منطقة الرياض'),
                'addressCountry' => 'SA',
            ],
            'areaServed' => [
                '@type' => 'City',
                'name' => config('business.city', 'الرياض'),
            ],
            'description' => 'خدمات قهوجيين وصبابين قهوة ومباشرات ضيافة محترفين بالرياض للمناسبات والزواجات والمجالس والمعارض.',
            'priceRange' => '$$',
            'openingHours' => 'Sa-Th 08:00-22:00',
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    private function article(Post $post): array
    {
        return $this->baseArticle($post, 'Article');
    }

    private function blogPosting(Post $post): array
    {
        return $this->baseArticle($post, 'BlogPosting');
    }

    private function newsArticle(Post $post): array
    {
        return $this->baseArticle($post, 'NewsArticle');
    }

    private function baseArticle(Post $post, string $type): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => $type,
            'headline' => $post->getEffectiveMetaTitle(),
            'description' => $post->meta_description,
            'url' => $post->getEffectiveCanonical(),
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $post->author_name ?: config('business.name'),
            ],
            'image' => $post->featured_image ? asset('storage/' . $post->featured_image) : null,
        ];
    }

    private function faqPage(Post $post): array
    {
        $faqItems = [];
        foreach ($post->schema_faq ?? [] as $item) {
            if (!empty($item['question']) && !empty($item['answer'])) {
                $faqItems[] = [
                    '@type' => 'Question',
                    'name' => $item['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $item['answer'],
                    ],
                ];
            }
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqItems,
        ];
    }
}
