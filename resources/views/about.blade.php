<x-layouts.app title="About" :description="$tagline">
    <x-page-header :eyebrow="$tagline" title="About" />

    <section class="mx-auto grid max-w-6xl gap-12 px-4 pt-12 sm:px-6 lg:grid-cols-[20rem_1fr] lg:gap-16">
        <div class="mx-auto w-full max-w-sm self-start lg:max-w-none">
            <img
                src="{{ asset('images/branham/branham-cropped-600.webp') }}"
                srcset="{{ asset('images/branham/branham-cropped-600.webp') }} 600w, {{ asset('images/branham/branham-cropped-1200.webp') }} 1200w"
                sizes="(min-width: 1024px) 20rem, (min-width: 640px) 24rem, 100vw"
                width="600"
                height="1300"
                alt="Branham Samwel smiling and giving a thumbs up, wearing a beige puffer jacket and holding a notebook"
                class="aspect-[3/4] w-full rounded-2xl object-cover object-top shadow-lg shadow-ink/10 lg:aspect-auto lg:h-auto"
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
