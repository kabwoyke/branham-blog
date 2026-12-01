@props(['name'])

<div
    {{ $attributes }}
    x-data="{
        state: 'empty',
        get url() { return ($wire.{{ $name }} || '').trim() },
        get isWebAddress() { return /^https?:\/\/[^\s]+$/i.test(this.url) },
        refresh() { this.state = this.url === '' ? 'empty' : (this.isWebAddress ? 'loading' : 'invalid') },
    }"
    x-init="refresh(); $watch('url', () => refresh())"
>
    <x-admin.input label="Image address" :name="$name" type="url" wire:model="{{ $name }}" placeholder="https://example.com/photo.jpg" hint="Right-click an image online and choose “Copy image address”. Only link to images you have permission to use." />

    <div x-cloak x-show="state !== 'empty'" class="mt-3" aria-live="polite">
        <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-muted">Preview</p>
        <div class="flex min-h-24 items-center justify-center overflow-hidden rounded-lg border border-dashed border-muted/40 bg-paper p-2">
            <template x-if="isWebAddress">
                <img
                    x-bind:src="url"
                    x-show="state === 'loaded'"
                    x-on:load="state = 'loaded'"
                    x-on:error="state = 'failed'"
                    alt="Preview of the linked image"
                    class="max-h-56 rounded"
                    referrerpolicy="no-referrer"
                >
            </template>
            <p x-show="state === 'loading'" class="text-sm text-muted">Loading preview…</p>
            <p x-show="state === 'invalid'" class="text-sm text-red-700">Enter a full address starting with https://</p>
            <p x-show="state === 'failed'" class="text-sm text-red-700">This address did not load as an image. Check that it points to the image itself (often ending in .jpg, .png or .webp), not to a web page.</p>
        </div>
    </div>
</div>
