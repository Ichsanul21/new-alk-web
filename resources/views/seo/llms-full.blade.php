# Alenkosa Full Content

> Tech Development & Intelligence Company

Full text of published case studies and articles. Sample records are excluded. Use the canonical URLs below.

## Company
- [About]({{ $baseUrl }}/en#about)
- [Services]({{ $baseUrl }}/en#services)
- [Contact]({{ $baseUrl }}/en#contact)

## Work
@if ($projects->isEmpty())
No published case studies yet.
@else
@foreach ($projects as $project)
### {{ $project->t('title', 'id') }}
URL: {{ route('work.show', $project->slug ?: $project->slug_en) }}
Published: {{ $project->published_at?->toDateString() }}

{{ $project->t('summary', 'id') }}

{{ $project->t('body', 'id') }}

### {{ $project->t('title', 'en') }}
URL: {{ route('en.work.show', $project->slug_en ?: $project->slug) }}
Published: {{ $project->published_at?->toDateString() }}

{{ $project->t('summary', 'en') }}

{{ $project->t('body', 'en') }}

@endforeach
@endif

## Insights
@if ($articles->isEmpty())
No published articles yet.
@else
@foreach ($articles as $article)
### {{ $article->t('title', 'id') }}
URL: {{ route('insights.show', $article->slug ?: $article->slug_en) }}
Published: {{ $article->published_at?->toDateString() }}

{{ $article->t('excerpt', 'id') }}

{{ $article->t('body', 'id') }}

### {{ $article->t('title', 'en') }}
URL: {{ route('en.insights.show', $article->slug_en ?: $article->slug) }}
Published: {{ $article->published_at?->toDateString() }}

{{ $article->t('excerpt', 'en') }}

{{ $article->t('body', 'en') }}

@endforeach
@endif
