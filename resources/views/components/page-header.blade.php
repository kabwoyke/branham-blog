@props(['eyebrow' => null, 'title', 'intro' => null, 'emphasiseIntro' => false])

<header class="border-b border-muted/15 bg-gradient-to-b from-brand/[0.07] to-transparent">
    <div class="mx-auto max-w-6xl animate-fade-up px-4 pb-10 pt-14 sm:px-6 sm:pb-12 sm:pt-16">
        @if ($eyebrow)
            <p class="eyebrow">{{ $eyebrow }}</p>
        @endif
        <h1 @class(['mt-3 text-3xl leading-tight min-[400px]:text-4xl sm:text-5xl', 'font-medium' => $emphasiseIntro, 'font-extrabold' => ! $emphasiseIntro])>{{ $title }}</h1>
        @if ($intro)
            <p @class(['mt-4 max-w-2xl text-lg', 'font-bold text-ink' => $emphasiseIntro, 'text-muted' => ! $emphasiseIntro])>{{ $intro }}</p>
        @endif
        {{ $slot }}
    </div>
</header>
