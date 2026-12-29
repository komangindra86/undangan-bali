{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($paths as $path => $images)
    <url>
        <loc>{{ \App\Support\SiteLinks::canonical($path) }}</loc>
    @foreach ($images as $image)
        <image:image><image:loc>{{ \App\Support\SiteLinks::canonical($image) }}</image:loc></image:image>
    @endforeach
    </url>
@endforeach
</urlset>
