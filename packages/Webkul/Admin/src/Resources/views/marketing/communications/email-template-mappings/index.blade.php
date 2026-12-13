<x-admin::layouts>
    <x-slot:title>
        Transactional Email Templates
    </x-slot>

    <div class="flex justify-between gap-4 max-sm:flex-wrap">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            Transactional Email Templates
        </p>

        <div class="flex items-center gap-x-2.5">
            <button type="submit" form="email-template-mappings-form" class="primary-button">
                Save
            </button>
        </div>
    </div>

    <form id="email-template-mappings-form" method="POST" action="{{ route('admin.marketing.communications.email_template_mappings.update') }}">
        @csrf

        <div class="mt-4 grid gap-4">
            @foreach ($types as $type => $meta)
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-800 dark:text-white">
                        {{ $meta['label'] }}
                    </label>
                    <select name="mappings[{{ $type }}]" class="w-full border border-gray-300 rounded px-3 py-2 dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                        <option value="">Use Default Template</option>
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}"
                                {{ ($mappings[$type] ?? null) == $template->id ? 'selected' : '' }}>
                                {{ $template->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endforeach
        </div>
    </form>
</x-admin::layouts>