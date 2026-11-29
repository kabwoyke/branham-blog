<x-layouts.app title="About" :description="$tagline">
    <x-page-header :eyebrow="$tagline" title="About" />

    <section class="mx-auto grid max-w-6xl gap-12 px-4 pt-12 sm:px-6 lg:grid-cols-[20rem_1fr] lg:gap-16">
        <div class="relative mx-auto w-full max-w-sm self-start pb-20 lg:max-w-none">
            <img
                src="{{ asset('images/branham/branham-speaking-600.webp') }}"
                srcset="{{ asset('images/branham/branham-speaking-600.webp') }} 600w, {{ asset('images/branham/branham-speaking-1200.webp') }} 1200w"
                sizes="(min-width: 1024px) 17rem, 85vw"
                width="600"
                height="800"
                alt="Branham Samwel standing at a table on stage in front of a presentation screen"
                class="aspect-[3/4] w-[85%] rounded-2xl object-cover shadow-lg shadow-ink/10"
            >
            <img
                src="{{ asset('images/branham/branham-casual-600.webp') }}"
                srcset="{{ asset('images/branham/branham-casual-600.webp') }} 600w, {{ asset('images/branham/branham-casual-1200.webp') }} 1200w"
                sizes="(min-width: 1024px) 10rem, 50vw"
                width="600"
                height="800"
                alt="Branham Samwel smiling and giving a thumbs up on a staircase"
                loading="lazy"
                class="absolute bottom-0 right-0 aspect-[3/4] w-1/2 rounded-2xl object-cover shadow-xl shadow-ink/20 ring-4 ring-paper"
            >
        </div>

        <div class="max-w-3xl">
            <div class="prose-article">
                {!! $content !!}
            </div>

            @if ($storyUrl || $narrisUrl)
                <div class="mt-10 flex flex-wrap gap-3">
                    @if ($storyUrl)
                        <a href="{{ $storyUrl }}" class="btn btn-primary">Read my story</a>
                    @endif
                    @if ($narrisUrl)
                        <a href="{{ $narrisUrl }}" rel="noopener" target="_blank" class="btn btn-outline">Explore Narris International</a>
                    @endif
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
