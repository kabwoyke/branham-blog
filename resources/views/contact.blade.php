<x-layouts.app title="Contact" description="Get in touch with Branham Samwel.">
    <header class="border-b border-muted/15 bg-gradient-to-b from-brand/[0.07] to-transparent">
        <div class="mx-auto max-w-6xl animate-fade-up px-4 pb-10 pt-14 sm:px-6 sm:pb-12 sm:pt-16">
            <blockquote class="max-w-3xl text-2xl font-semibold leading-snug text-ink sm:text-3xl">
                <p>&ldquo;Sometimes it&rsquo;s the very people who no one imagines anything of, who do the things that no one can imagine.&rdquo;</p>
            </blockquote>
            <h1 class="eyebrow mt-6">Get in touch</h1>
        </div>
    </header>

    <section class="mx-auto grid max-w-6xl gap-12 px-4 pt-12 sm:px-6 lg:grid-cols-[1fr_20rem]">
        <div>
            <div class="max-w-2xl">
                <livewire:contact.form />
            </div>
        </div>

        <aside aria-label="Other ways to reach Branham">
            <ul class="space-y-5 card p-6 text-sm">
                @if ($email)
                    <li><span class="block font-semibold">Email</span><a href="mailto:{{ $email }}" class="text-brand hover:underline">{{ $email }}</a></li>
                @endif
                @if ($phone)
                    <li>
                        <span class="block font-semibold">Phone / WhatsApp</span>
                        @if ($whatsappUrl)
                            <a href="{{ $whatsappUrl }}" rel="noopener" target="_blank" class="text-brand hover:underline">{{ $phone }} (WhatsApp)</a>
                        @else
                            <span>{{ $phone }}</span>
                        @endif
                    </li>
                @endif
                @if ($socialLinks)
                    <li>
                        <span class="block font-semibold">Social media</span>
                        <ul class="mt-1 space-y-1">
                            @foreach ($socialLinks as $social)
                                <li><a href="{{ $social['url'] }}" rel="noopener me" target="_blank" class="text-brand hover:underline">{{ $social['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @endif
            </ul>
        </aside>
    </section>
</x-layouts.app>
