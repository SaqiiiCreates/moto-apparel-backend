@php
    $savedValue = old(
        $field->getNameKey(),
        system_config()->getConfigData(
            $field->getNameKey(),
            core()->getRequestedChannel()->code,
            core()->getRequestedLocale()->code
        )
    );

    $links = json_decode($savedValue ?: '[]', true) ?: [];
@endphp

<input
    type="hidden"
    name="keys[]"
    value="{{ json_encode($child) }}"
/>

<v-collection-support-links
    name="{{ $field->getNameField() }}"
    :saved-links="{{ \Illuminate\Support\Js::from($links) }}"
></v-collection-support-links>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-collection-support-links-template"
    >
        <div class="mt-4">
            <input
                type="hidden"
                :name="name"
                :value="JSON.stringify(links)"
            />

            <div class="mb-3 flex items-center justify-between">
                <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                    Support Links
                </label>

                <button
                    type="button"
                    class="secondary-button"
                    @click="addLink"
                >
                    + Add Link
                </button>
            </div>

            <div
                v-if="links.length === 0"
                class="rounded-md border border-dashed border-gray-300 p-4 text-center text-sm text-gray-500 dark:border-gray-700"
            >
                No support links added yet.
            </div>

            <div
                v-for="(link, index) in links"
                :key="index"
                class="mb-3 rounded-md border border-gray-200 p-4 dark:border-gray-800"
            >
                <div class="mb-3 flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                        Link @{{ index + 1 }}
                    </p>

                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            title="Move up"
                            :disabled="index === 0"
                            class="text-gray-500 disabled:opacity-30"
                            @click="moveLink(index, -1)"
                        >
                            ↑
                        </button>

                        <button
                            type="button"
                            title="Move down"
                            :disabled="index === links.length - 1"
                            class="text-gray-500 disabled:opacity-30"
                            @click="moveLink(index, 1)"
                        >
                            ↓
                        </button>

                        <button
                            type="button"
                            class="text-sm text-red-600"
                            @click="removeLink(index)"
                        >
                            Remove
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="mb-1 block text-sm text-gray-600 dark:text-gray-300">
                        Link Label
                    </label>

                    <input
                        type="text"
                        v-model="link.label"
                        placeholder="Enter link label"
                        maxlength="255"
                        class="w-full rounded-md border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                    />
                </div>

                <div>
                    <label class="mb-1 block text-sm text-gray-600 dark:text-gray-300">
                        Link URL
                    </label>

                    <input
                        type="text"
                        v-model="link.url"
                        placeholder="/pages/example"
                        maxlength="2048"
                        class="w-full rounded-md border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                    />
                </div>
            </div>

            <p class="mt-2 text-xs text-gray-500">
                Links will appear on the storefront in the order shown above.
            </p>

            @error($field->getNameKey())
                <p class="mt-2 text-xs text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>
    </script>

    <script type="module">
        app.component('v-collection-support-links', {
            template: '#v-collection-support-links-template',

            props: {
                name: String,
                savedLinks: Array,
            },

            data() {
                return {
                    links: (this.savedLinks || []).map(link => ({
                        label: link.label || '',
                        url: link.url || '',
                    })),
                };
            },

            methods: {
                addLink() {
                    this.links.push({
                        label: '',
                        url: '',
                    });
                },

                removeLink(index) {
                    this.links.splice(index, 1);
                },

                moveLink(index, direction) {
                    const targetIndex = index + direction;

                    if (
                        targetIndex < 0 ||
                        targetIndex >= this.links.length
                    ) {
                        return;
                    }

                    const [link] = this.links.splice(index, 1);

                    this.links.splice(targetIndex, 0, link);
                },
            },
        });
    </script>
@endPushOnce