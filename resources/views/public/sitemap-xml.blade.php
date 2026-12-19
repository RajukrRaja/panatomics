{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($links as $link)
<url><loc>{{ $link['url'] }}</loc>@if(!empty($link['updated']))<lastmod>{{ $link['updated'] }}</lastmod>@endif</url>
@endforeach
</urlset>
