# Alenkosa

> Tech Development & Intelligence Company

Alenkosa is an IT consultancy in Indonesia. It helps companies and public institutions understand their problems, gaps, and needs, then designs and builds enterprise software (CRM, ERP, geospatial), IoT systems, AI/ML products, and digital media strategy.

## Company
- [About]({{ $baseUrl }}/en#about): How Alenkosa diagnoses problems and builds the systems that answer them.
- [Services]({{ $baseUrl }}/en#services): IT consulting, enterprise software, IoT, data visualization, and social media management.
- [Contact]({{ $baseUrl }}/en#contact): WhatsApp and contact form.

## Indonesian
- [Beranda]({{ $baseUrl }}/): Profil perusahaan.
- [Portofolio]({{ $baseUrl }}/portofolio): Studi kasus.
- [Artikel]({{ $baseUrl }}/artikel): Catatan tentang software, data, dan IoT.
- [Klien]({{ $baseUrl }}/klien): Logo dan nama klien.

## English
- [Home]({{ $baseUrl }}/en): Company profile.
- [Work]({{ $baseUrl }}/en/work): Case studies.
- [Insights]({{ $baseUrl }}/en/articles): Notes on software, data, and IoT.
- [Clients]({{ $baseUrl }}/en/clients): Client logos and names.

## Work
@if ($projects->isEmpty())
No published case studies yet.
@else
@foreach ($projects as $project)
- [{{ $project->t('title', 'id') }}]({{ route('work.show', $project->slug ?: $project->slug_en) }}): {{ $project->t('summary', 'id') }}
- [{{ $project->t('title', 'en') }}]({{ route('en.work.show', $project->slug_en ?: $project->slug) }}): {{ $project->t('summary', 'en') }}
@endforeach
@endif

## Insights
@if ($articles->isEmpty())
No published articles yet.
@else
@foreach ($articles as $article)
- [{{ $article->t('title', 'id') }}]({{ route('insights.show', $article->slug ?: $article->slug_en) }}): {{ $article->t('excerpt', 'id') }}
- [{{ $article->t('title', 'en') }}]({{ route('en.insights.show', $article->slug_en ?: $article->slug) }}): {{ $article->t('excerpt', 'en') }}
@endforeach
@endif
