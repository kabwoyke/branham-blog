@props(['name', 'label', 'value', 'linkLabel' => 'Link to an online image'])

<div role="radiogroup" aria-label="{{ $label }}" class="inline-flex rounded-lg border border-muted/30 bg-white p-0.5 text-xs font-semibold">
    @foreach (['upload' => 'Upload a file', 'link' => $linkLabel] as $sourceValue => $sourceLabel)
        <label @class(['cursor-pointer rounded-md px-3 py-1.5 transition-colors has-focus-visible:outline-2 has-focus-visible:outline-brand', 'bg-brand text-white' => $value === $sourceValue, 'text-muted hover:text-brand' => $value !== $sourceValue])>
            <input type="radio" name="{{ $name }}" wire:model.live="{{ $name }}" value="{{ $sourceValue }}" class="sr-only">
            {{ $sourceLabel }}
        </label>
    @endforeach
</div>
