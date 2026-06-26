<?php
declare(strict_types=1);
/**
 * Aegis It Solutions — SEO & JSON-LD Schema helpers
 */

class Seo {

    /* ── Organization schema ──────────────────────────────────── */
    public static function organization(): string {
        $schema = [
            '@context'  => 'https://schema.org',
            '@type'     => 'Organization',
            'name'      => 'Aegis It Solutions',
            'legalName' => 'Aegis It Solutions LLC',
            'url'       => 'https://aegisitsolutions.org',
            'logo'      => 'https://aegisitsolutions.org/assets/img/logo.svg',
            'sameAs'    => [],
            'address'   => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => '107-58 132nd St',
                'addressLocality' => 'South Richmond Hill',
                'addressRegion'   => 'NY',
                'postalCode'      => '11419',
                'addressCountry'  => 'US',
            ],
            'contactPoint' => [[
                '@type'             => 'ContactPoint',
                'telephone'         => '+1-516-268-2618',
                'contactType'       => 'customer service',
                'email'             => 'support@aegisitsolutions.org',
                'areaServed'        => ['US', 'Worldwide'],
                'availableLanguage' => ['English'],
            ]],
        ];
        return self::tag($schema);
    }

    /* ── ProfessionalService schema (global digital agency) ───── */
    public static function professional_service(): string {
        $schema = [
            '@context'    => 'https://schema.org',
            '@type'       => 'ProfessionalService',
            '@id'         => 'https://aegisitsolutions.org/#agency',
            'name'        => 'Aegis It Solutions',
            'legalName'   => 'Aegis It Solutions LLC',
            'description' => 'Aegis It Solutions is a global digital agency delivering web development, digital marketing, and ecommerce solutions for businesses in the US and worldwide.',
            'url'         => 'https://aegisitsolutions.org',
            'telephone'   => '+1-516-268-2618',
            'email'       => 'support@aegisitsolutions.org',
            'image'       => 'https://aegisitsolutions.org/assets/img/og-image.png',
            'logo'        => 'https://aegisitsolutions.org/assets/img/logo.svg',
            'priceRange'  => '$$',
            'currenciesAccepted' => 'USD',
            'paymentAccepted'    => 'Credit Card, Debit Card, Online Payment, Bank Transfer',
            'areaServed'         => ['US', 'Worldwide'],
            'address' => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => '107-58 132nd St',
                'addressLocality' => 'South Richmond Hill',
                'addressRegion'   => 'NY',
                'postalCode'      => '11419',
                'addressCountry'  => 'US',
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name'  => 'Digital Services',
                'itemListElement' => [
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Web Development',        'url' => 'https://aegisitsolutions.org/services/web-development']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Digital Marketing',      'url' => 'https://aegisitsolutions.org/services/digital-marketing']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Ecommerce Development',  'url' => 'https://aegisitsolutions.org/services/ecommerce-development']],
                ],
            ],
        ];
        return self::tag($schema);
    }

    /* Backwards-compatible alias (some pages still call local_business()). */
    public static function local_business(): string {
        return self::professional_service();
    }

    /* ── Service schema ───────────────────────────────────────── */
    public static function service(array $service): string {
        $schema = [
            '@context'    => 'https://schema.org',
            '@type'       => 'Service',
            'name'        => $service['name'],
            'serviceType' => $service['name'],
            'description' => $service['description'] ?? $service['tagline'] ?? '',
            'provider'    => ['@type' => 'Organization', 'name' => 'Aegis It Solutions'],
            'areaServed'  => ['US', 'Worldwide'],
            'url'         => 'https://aegisitsolutions.org/services/' . ($service['slug'] ?? ''),
        ];
        return self::tag($schema);
    }

    /* ── FAQPage schema ───────────────────────────────────────── */
    public static function faq_page(array $faqs): string {
        $entities = [];
        foreach ($faqs as $faq) {
            $entities[] = [
                '@type'          => 'Question',
                'name'           => $faq['q'] ?? $faq['question'] ?? '',
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a'] ?? $faq['answer'] ?? ''],
            ];
        }
        $schema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => $entities,
        ];
        return self::tag($schema);
    }

    /* ── BreadcrumbList schema ────────────────────────────────── */
    public static function breadcrumbs(array $crumbs): string {
        $items = [];
        foreach ($crumbs as $i => $crumb) {
            $item = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $crumb['name'],
            ];
            if (!empty($crumb['url'])) $item['item'] = $crumb['url'];
            $items[] = $item;
        }
        $schema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
        return self::tag($schema);
    }

    private static function tag(array $schema): string {
        return '<script type="application/ld+json">'
             . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
             . '</script>';
    }
}
