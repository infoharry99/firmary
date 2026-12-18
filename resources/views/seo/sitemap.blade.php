{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($staticUrls as $item)
  <url>
    <loc>{{ $item['loc'] }}</loc>
    <changefreq>{{ $item['changefreq'] }}</changefreq>
    <priority>{{ $item['priority'] }}</priority>
@if (!empty($item['image']))
    <image:image>
      <image:loc>{{ $item['image'] }}</image:loc>
      <image:title>{{ $item['image_title'] ?? 'Firmery' }}</image:title>
    </image:image>
@endif
  </url>
@endforeach
@foreach ($insights as $insight)
  <url>
    <loc>{{ route('insights.show', $insight->slug) }}</loc>
    <lastmod>{{ $insight->updated_at->toAtomString() }}</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
    <image:image>
      <image:loc>{{ $workflowImg }}</image:loc>
      <image:title>{{ $insight->title }}</image:title>
    </image:image>
  </url>
@endforeach
</urlset>
