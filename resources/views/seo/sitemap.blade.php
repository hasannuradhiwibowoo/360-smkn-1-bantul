@php
    $urls = collect($staticUrls)
        ->merge($programs)
        ->merge($news)
        ->merge($organizations)
        ->merge($alumni ?? [])
        ->merge($partners ?? [])
        ->filter()
        ->unique()
        ->values();
@endphp
{!! '<?xml version="1.0" encoding="UTF-8"?>'."\n" !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach($urls as $url)
    <url>
        <loc>{{ $url }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>{{ $loop->first ? '1.0' : '0.7' }}</priority>
    </url>
@endforeach
</urlset>
