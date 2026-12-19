{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ $title }}</title>
        <link>{{ $home }}</link>
        <description>{{ $description }}</description>
        <language>{{ $language }}</language>
        <atom:link href="{{ $feed }}" rel="self" type="application/rss+xml" />
        @foreach ($items as $item)
            <item>
                <title>{{ $item['title'] }}</title>
                <link>{{ $item['link'] }}</link>
                <guid isPermaLink="true">{{ $item['guid'] }}</guid>
                <description>{{ $item['description'] }}</description>
                @if ($item['pubDate'])
                    <pubDate>{{ $item['pubDate'] }}</pubDate>
                @endif
            </item>
        @endforeach
    </channel>
</rss>
