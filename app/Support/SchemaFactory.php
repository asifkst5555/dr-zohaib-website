<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Location;
use App\Models\Page;
use App\Models\Post;
use App\Models\Procedure;
use App\Models\ServiceCategory;
use App\Models\Setting;
use Illuminate\Support\Collection;

/**
 * Builds Schema.org JSON-LD nodes from real site data only.
 * Nodes reference each other by @id so search engines can join them into one graph.
 */
class SchemaFactory
{
    public static function id(string $fragment): string
    {
        return url('/').'#'.$fragment;
    }

    /** The doctor: Physician (a MedicalBusiness) plus a Person for authorship. */
    public static function physician(): array
    {
        $s = Setting::allCached();
        $locations = Location::published()->get();
        $sameAs = array_values(array_filter([$s['facebook_url'] ?? null, $s['instagram_url'] ?? null, $s['linkedin_url'] ?? null, $s['marham_url'] ?? null]));

        return array_filter([
            '@type' => 'Physician',
            '@id' => static::id('physician'),
            'name' => $s['doctor_name'] ?? Seo::SITE_NAME,
            'url' => url('/'),
            'image' => Seo::imageUrl($s['doctor_photo'] ?? '/images/dr/headshot.jpg'),
            'medicalSpecialty' => 'Orthopedic',
            'logo' => Seo::imageUrl(Seo::LOGO),
            'brand' => ['@type' => 'Brand', 'name' => Seo::BRAND, 'logo' => Seo::imageUrl(Seo::LOGO)],
            'slogan' => 'Advanced Hip & Knee Replacement Specialist',
            'telephone' => $s['phone'] ?? null,
            'address' => ($l = $locations->first()) ? static::address($l) : null,
            'hospitalAffiliation' => $locations->map(fn ($l) => ['@type' => 'Hospital', 'name' => $l->name, 'address' => static::address($l)])->values()->all() ?: null,
            'availableService' => ServiceCategory::published()->orderBy('sort_order')->get()
                ->map(fn ($c) => ['@type' => 'MedicalTherapy', 'name' => $c->title, 'url' => $c->url()])->all() ?: null,
            'sameAs' => $sameAs ?: null,
        ]);
    }

    public static function person(): array
    {
        $s = Setting::allCached();

        return array_filter([
            '@type' => 'Person',
            '@id' => static::id('person'),
            'name' => $s['doctor_name'] ?? Seo::SITE_NAME,
            'jobTitle' => $s['doctor_title'] ?? null,
            'honorificSuffix' => $s['qualifications'] ?? null,
            // Professional bodies from Admin → Settings → Professional affiliations ("Organization (ABBR) | Role")
            'memberOf' => collect(Text::rows($s['memberships'] ?? ''))
                ->filter(fn ($r) => str_contains($r[0], '('))
                ->map(fn ($r) => ['@type' => 'Organization', 'name' => trim(preg_replace('/\s*\(.*\)\s*/', '', $r[0])), 'alternateName' => preg_match('/\(([^)]+)\)/', $r[0], $m) ? $m[1] : null])
                ->values()->all() ?: null,
            'worksFor' => ['@id' => static::id('physician')],
            'url' => url('/about'),
        ]);
    }

    public static function website(): array
    {
        return ['@type' => 'WebSite', '@id' => static::id('website'), 'name' => Seo::BRAND, 'alternateName' => Seo::SITE_NAME, 'url' => url('/'), 'inLanguage' => ['en', 'ur'], 'publisher' => ['@id' => static::id('physician')]];
    }

    public static function address(Location $l): array
    {
        return array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $l->address,
            'addressLocality' => $l->city,
            'addressRegion' => 'Punjab',
            'addressCountry' => 'PK',
        ]);
    }

    /** @param array<int, array{0:string,1:?string}> $items */
    public static function breadcrumbs(array $items): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $i) => array_filter([
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item[0],
                'item' => $item[1] ?? url()->current(),
            ]))->all(),
        ];
    }

    /** @param Collection<int, Faq> $faqs */
    public static function faqPage(Collection $faqs): array
    {
        if ($faqs->isEmpty()) {
            return [];
        }

        return [
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn (Faq $f) => [
                '@type' => 'Question',
                'name' => $f->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
            ])->values()->all(),
        ];
    }

    public static function webPage(string $type, string $name, ?string $description, ?\DateTimeInterface $modified = null): array
    {
        return array_filter([
            '@type' => $type,
            '@id' => url()->current().'#webpage',
            'url' => url()->current(),
            'name' => $name,
            'description' => $description,
            'isPartOf' => ['@id' => static::id('website')],
            'about' => ['@id' => static::id('physician')],
            'dateModified' => $modified?->format(DATE_ATOM),
            'inLanguage' => 'en',
        ]);
    }

    public static function medicalProcedure(Procedure $p): array
    {
        return array_filter([
            '@type' => 'MedicalProcedure',
            'name' => $p->title,
            'alternateName' => $p->urdu_title,
            'description' => $p->summary,
            'url' => $p->url(),
            'bodyLocation' => null,
            'howPerformed' => null,
            'procedureType' => 'https://schema.org/SurgicalProcedure',
            'relevantSpecialty' => 'https://schema.org/Musculoskeletal',
        ]);
    }

    public static function medicalWebPageForProcedure(Procedure $p, string $description): array
    {
        $node = static::webPage('MedicalWebPage', $p->heading(), $description, $p->updated_at);
        $node['mainEntity'] = static::medicalProcedure($p);
        if ($p->medically_reviewed_at) {
            $node['lastReviewed'] = $p->medically_reviewed_at->format('Y-m-d');
            $node['reviewedBy'] = ['@id' => static::id('person')];
        }

        return $node;
    }

    public static function blogPosting(Post $post, ?string $image): array
    {
        return array_filter([
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->excerpt,
            'image' => $image,
            'datePublished' => $post->published_at?->format(DATE_ATOM),
            'dateModified' => $post->updated_at?->format(DATE_ATOM),
            'author' => ['@id' => static::id('person')],
            'publisher' => ['@id' => static::id('physician')],
            'mainEntityOfPage' => $post->url(),
            'articleSection' => $post->category,
            'inLanguage' => 'en',
        ]);
    }

    public static function hospital(Location $l): array
    {
        return array_filter([
            '@type' => 'Hospital',
            'name' => $l->name,
            'address' => static::address($l),
            'telephone' => $l->phone,
            'openingHours' => $l->days && $l->hours ? $l->days.' '.$l->hours : null,
            'hasMap' => $l->mapsUrl(),
        ]);
    }

    /** Wrap nodes into a single @graph document. */
    public static function graph(array $nodes): array
    {
        return ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($nodes))];
    }
}
