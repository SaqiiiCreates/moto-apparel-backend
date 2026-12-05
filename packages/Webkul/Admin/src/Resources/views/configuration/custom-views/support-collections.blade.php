@php
    $collections = \Webkul\Collection\Models\Collection::query()
        ->orderBy('name')
        ->get(['id', 'name']);

    $savedValue = old(
        $field->getNameKey(),
        system_config()->getConfigData(
            $field->getNameKey(),
            core()->getRequestedChannel()->code,
            core()->getRequestedLocale()->code
        )
    );

    $selectedCollections = json_decode($savedValue ?: '[]', true) ?: [];
@endphp

<input
    type="hidden"
    name="keys[]"
    value="{{ json_encode($child) }}"
/>

@error($field->getNameKey())
    <p class="mb-2 text-xs text-red-600">
        {{ $message }}
    </p>
@enderror

<v-support-collections
    name="{{ $field->getNameField() }}"
    :collections="{{ \Illuminate\Support\Js::from($collections) }}"
    :selected="{{ \Illuminate\Support\Js::from($selectedCollections) }}"
></v-support-collections>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-support-collections-template"
    >
        <div>
            <input
                type="hidden"
                :name="name"
                :value="JSON.stringify(selectedIds)"
            />

            <div v-show="displayMode === 'selected'" class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-600 dark:text-gray-300">
                    Select Collections
                </label>

                <div class="max-h-60 overflow-y-auto rounded-md border border-gray-200 p-3 dark:border-gray-800">

                    <div
                        v-if="collections.length === 0"
                        class="text-sm text-gray-500"
                    >
                        No collections found.
                    </div>

                    <label
                        v-for="collection in collections"
                        :key="collection.id"
                        class="flex cursor-pointer items-center gap-2 py-2"
                    >
                        <input
                            type="checkbox"
                            v-model="selectedIds"
                            :value="Number(collection.id)"
                            class="h-4 w-4 cursor-pointer accent-blue-600"
                        />

                        <span
                            class="text-sm text-gray-600 dark:text-gray-300"
                            v-text="collection.name"
                        ></span>
                    </label>
                </div>

                <p class="mt-2 text-xs text-gray-500">
                    The support section will only appear on the selected collection pages.
                </p>
            </div>
        </div>
    </script>

    <script type="module">
        app.component('v-support-collections', {
            template: '#v-support-collections-template',

            props: {
                name: String,
                collections: Array,
                selected: Array,
            },

            data() {
                return {
                    selectedIds: (this.selected || []).map(Number),
                    displayMode: 'all',
                    displayModeElement: null,
                };
            },

            mounted() {
                this.$nextTick(() => {
                    const fieldName = this.name.replace(
                        /\[collection_ids\]$/,
                        '[display_mode]'
                    );

                    this.displayModeElement =
                        document.getElementsByName(fieldName)[0];

                    if (this.displayModeElement) {
                        this.syncDisplayMode();

                        this.displayModeElement.addEventListener(
                            'change',
                            this.syncDisplayMode
                        );
                    }
                });
            },

            beforeUnmount() {
                this.displayModeElement?.removeEventListener(
                    'change',
                    this.syncDisplayMode
                );
            },

            methods: {
                syncDisplayMode() {
                    this.displayMode =
                        this.displayModeElement?.value || 'all';
                },
            },
        });
    </script>
@endPushOnce