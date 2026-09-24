{{--
    Een juridisch document. Bewust eenvoudige opmaak: een site die het anders
    wil, zet een eigen versie in resources/views/vendor/legal-pages.
--}}
@php
    use Filament\Forms\Components\RichEditor\RichContentRenderer;

    $updatedAt = filled($data['last_updated_at'] ?? null)
        ? \Illuminate\Support\Carbon::parse($data['last_updated_at'])->translatedFormat('j F Y')
        : null;
@endphp

<article class="mx-auto w-full max-w-3xl px-6 py-16">
    <h1 class="text-4xl font-bold">{{ $data['title'] ?? '' }}</h1>

    @if ($updatedAt)
        <p class="mt-3 text-sm opacity-70">Laatst bijgewerkt: {{ $updatedAt }}</p>
    @endif

    <div class="mt-10 space-y-4">
        {{ RichContentRenderer::make($data['body'] ?? '') }}
    </div>
</article>
