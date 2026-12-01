{{-- Opens shortly after arrival, then at most once every two hours per browser, and never again after signing up. --}}
<dialog
    id="newsletter-modal"
    aria-labelledby="newsletter-modal-heading"
    aria-describedby="newsletter-modal-description"
    class="m-0 h-dvh max-h-none w-full max-w-none overscroll-contain bg-paper/80 p-0 text-ink backdrop-blur-sm backdrop:bg-transparent open:animate-fade-in"
    x-data="{
        interval: 2 * 60 * 60 * 1000,
        arrivalDelay: 3000,
        timer: null,
        init() {
            this.schedule(this.arrivalDelay);
        },
        destroy() {
            clearTimeout(this.timer);
        },
        read(key) {
            return localStorage.getItem(key);
        },
        schedule(minimumDelay) {
            clearTimeout(this.timer);

            try {
                if (this.read('newsletter-subscribed')) {
                    return;
                }

                const shownAt = Number(this.read('newsletter-modal-shown-at')) || 0;
                const remaining = shownAt + this.interval - Date.now();

                this.timer = setTimeout(() => this.show(), Math.max(minimumDelay, remaining));
            } catch {
                {{-- Without storage the two hour limit cannot be honoured, so the modal stays closed. --}}
            }
        },
        show() {
            const shownAt = Number(this.read('newsletter-modal-shown-at')) || 0;

            if (this.read('newsletter-subscribed') || Date.now() - shownAt < this.interval) {
                return this.schedule(this.arrivalDelay);
            }

            if (this.$root.open || document.activeElement?.matches('input, textarea, select')) {
                return this.schedule(30000);
            }

            try {
                localStorage.setItem('newsletter-modal-shown-at', Date.now());
            } catch {
                return;
            }

            this.$root.showModal();
            this.schedule(this.arrivalDelay);
        },
        markSubscribed() {
            clearTimeout(this.timer);

            try {
                localStorage.setItem('newsletter-subscribed', '1');
            } catch {}
        },
    }"
    x-on:newsletter-subscribed.window="markSubscribed()"
>
    <div class="sticky top-0 z-10 flex h-0 justify-end">
        <button type="button" class="mr-[max(0.75rem,env(safe-area-inset-right))] mt-[max(0.75rem,env(safe-area-inset-top))] flex size-12 shrink-0 items-center justify-center rounded-full bg-paper/80 text-ink hover:bg-brand/10 sm:mr-6 sm:mt-6" x-on:click="$root.close()" aria-label="Close">
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
        </button>
    </div>

    <div class="flex min-h-full flex-col items-center justify-center px-5 py-16 text-center sm:px-8 [@media(max-height:30rem)]:py-6">
        <p class="text-base font-extrabold tracking-tight sm:text-lg">{{ config('app.name') }}</p>
        <h2 id="newsletter-modal-heading" class="mt-6 max-w-3xl text-balance text-3xl font-extrabold leading-tight min-[400px]:text-4xl sm:mt-8 sm:text-5xl lg:text-6xl [@media(max-height:30rem)]:mt-2 [@media(max-height:30rem)]:text-3xl">Get the Latest Articles</h2>
        <p id="newsletter-modal-description" class="mt-4 max-w-xl text-pretty text-base font-medium text-ink sm:mt-5 sm:text-lg [@media(max-height:30rem)]:mt-2 [@media(max-height:30rem)]:text-base">Thoughtful questions, unusual connections and independent perspectives, sent to your inbox.</p>
        <div class="mt-8 w-full max-w-lg text-left sm:mt-10 [@media(max-height:30rem)]:mt-4">
            <livewire:newsletter.signup location="modal" />
        </div>
        <button type="button" class="mt-6 min-h-11 rounded-lg px-4 py-2 text-sm font-semibold text-ink underline-offset-4 hover:underline sm:mt-8 [@media(max-height:30rem)]:mt-2" x-on:click="$root.close()">Continue reading</button>
    </div>
</dialog>
