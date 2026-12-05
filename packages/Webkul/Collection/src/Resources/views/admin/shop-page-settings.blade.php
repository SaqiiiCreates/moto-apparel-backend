@php
    $settings = isset($collection)
        ? ($collection->shop_page_settings ?? [])
        : [];

    $heroFields = [
        'breadcrumb_label' => [
            'label' => 'Breadcrumb Label',
            'placeholder' => 'Enter breadcrumb label',
        ],
        'eyebrow' => [
            'label' => 'Eyebrow Text',
            'placeholder' => 'Enter text above the heading',
        ],
        'heading' => [
            'label' => 'Main Heading',
            'placeholder' => 'Enter main heading',
            'rows' => 3,
        ],
        'highlighted_heading' => [
            'label' => 'Highlighted Heading',
            'placeholder' => 'Enter highlighted heading',
        ],
        'description' => [
            'label' => 'Hero Description',
            'placeholder' => 'Enter hero section description',
            'rows' => 4,
        ],
        'image_alt' => [
            'label' => 'Image Alt Text',
            'placeholder' => 'Enter image alternative text',
        ],
        'button_text' => [
            'label' => 'Button Text',
            'placeholder' => 'Enter button text',
        ],
        'button_url' => [
            'label' => 'Button URL',
            'placeholder' => 'Enter page path or section anchor',
        ],
    ];

    $catalogueFields = [
        'eyebrow' => [
            'label' => 'Eyebrow Text',
            'placeholder' => 'Enter text above the heading',
        ],
        'heading' => [
            'label' => 'Section Heading',
            'placeholder' => 'Enter catalogue heading',
        ],
        'all_label' => [
            'label' => 'All Categories Label',
            'placeholder' => 'Enter label for all categories',
        ],
        'product_cta' => [
            'label' => 'Product Button Text',
            'placeholder' => 'Enter product button text',
        ],
        'empty_message' => [
            'label' => 'Empty Catalogue Message',
            'placeholder' => 'Enter message when no products are available',
            'rows' => 3,
        ],
        'unavailable_price_message' => [
            'label' => 'Unavailable Price Message',
            'placeholder' => 'Enter message when price is unavailable',
        ],
    ];

    $sections = [
        'hero' => [
            'title' => 'Hero Section',
            'fields' => $heroFields,
        ],
        'catalogue' => [
            'title' => 'Catalogue Section',
            'fields' => $catalogueFields,
        ],
    ];
@endphp

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mt-6">

    <div class="mb-5">
        <h2 class="text-lg font-semibold text-gray-800">
            Shop Page Settings
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Manage the content displayed on the dedicated shop page.
            All fields are optional.
        </p>
    </div>

    @foreach ($sections as $sectionKey => $section)

        <div class="border-t border-gray-200 pt-5 mb-6">

            <h3 class="text-base font-semibold text-gray-800 mb-4">
                {{ $section['title'] }}
            </h3>

            @if ($sectionKey === 'hero')
                <p class="text-sm text-gray-500 mb-4">
                    The hero image uses the existing Banner Image
                    uploaded in the collection information above.
                </p>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                @foreach ($section['fields'] as $key => $field)

                    @php
                        $inputName = "shop_page_settings[{$sectionKey}][{$key}]";

                        $errorKey = "shop_page_settings.{$sectionKey}.{$key}";

                        $inputId = "shop_{$sectionKey}_{$key}";

                        $value = old(
                            $errorKey,
                            data_get($settings, "{$sectionKey}.{$key}")
                        );
                    @endphp

                    <div class="{{ isset($field['rows']) ? 'md:col-span-2' : '' }}">

                        <label
                            for="{{ $inputId }}"
                            class="block text-sm font-medium text-gray-700 mb-1"
                        >
                            {{ $field['label'] }}
                        </label>

                        @if (isset($field['rows']))

                            <textarea
                                id="{{ $inputId }}"
                                name="{{ $inputName }}"
                                rows="{{ $field['rows'] }}"
                                placeholder="{{ $field['placeholder'] }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            >{{ $value }}</textarea>

                        @else

                            <input
                                id="{{ $inputId }}"
                                type="text"
                                name="{{ $inputName }}"
                                value="{{ $value }}"
                                placeholder="{{ $field['placeholder'] }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            >

                        @endif

                        @error($errorKey)
                            <p class="text-sm text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                @endforeach

            </div>

        </div>

    @endforeach

</div>