@php
    $savedValue = old(
        $field->getNameKey(),
        system_config()->getConfigData(
            $field->getNameKey(),
            core()->getRequestedChannel()->code,
            core()->getRequestedLocale()->code
        )
    );

    $cards = json_decode($savedValue ?: '[]', true) ?: [];
@endphp

<input
    type="hidden"
    name="keys[]"
    value="{{ json_encode($child) }}"
/>

<v-customer-support-cards
    name="{{ $field->getNameField() }}"
    :saved-cards="{{ \Illuminate\Support\Js::from($cards) }}"
></v-customer-support-cards>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-customer-support-cards-template"
    >
        <div class="mt-4">
            <input
                type="hidden"
                :name="name"
                :value="serializedCards"
            />

            <div class="mb-3 flex items-center justify-between">
                <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                    Support Cards
                </label>

                <button
                    type="button"
                    class="secondary-button"
                    @click="addCard"
                >
                    + Add Card
                </button>
            </div>

            <div
                v-if="cards.length === 0"
                class="rounded-md border border-dashed border-gray-300 p-4 text-center text-sm text-gray-500 dark:border-gray-700"
            >
                No support cards added yet.
            </div>

            <div
                v-for="(card, index) in cards"
                :key="card.uid"
                class="mb-3 rounded-md border border-gray-200 dark:border-gray-800"
            >
                <!-- Card Header -->
                <div class="flex flex-wrap items-center justify-between gap-3 p-4">
                    <button
                        type="button"
                        class="flex items-center gap-2 text-left"
                        @click="card.expanded = !card.expanded"
                    >
                        <span
                            v-text="card.expanded ? '▾' : '▸'"
                        ></span>

                        <span
                            class="text-sm font-semibold text-gray-600 dark:text-gray-300"
                            v-text="card.heading || `Card ${index + 1}`"
                        ></span>
                    </button>

                    <div class="flex items-center gap-3">
                        <span
                            class="text-xs"
                            :class="card.enabled ? 'text-green-600' : 'text-gray-500'"
                            v-text="card.enabled ? 'Enabled' : 'Disabled'"
                        ></span>

                        <button
                            type="button"
                            title="Move up"
                            :disabled="index === 0"
                            class="text-gray-500 disabled:opacity-30"
                            @click="moveCard(index, -1)"
                        >
                            ↑
                        </button>

                        <button
                            type="button"
                            title="Move down"
                            :disabled="index === cards.length - 1"
                            class="text-gray-500 disabled:opacity-30"
                            @click="moveCard(index, 1)"
                        >
                            ↓
                        </button>

                        <button
                            type="button"
                            class="text-sm text-red-600"
                            @click="removeCard(index)"
                        >
                            Remove
                        </button>
                    </div>
                </div>

                <!-- Card Fields -->
                <div
                    v-show="card.expanded"
                    class="border-t border-gray-200 p-4 dark:border-gray-800"
                >
                    <!-- Enabled -->
                    <div class="mb-4">
                        <label class="mb-2 block text-sm text-gray-600 dark:text-gray-300">
                            Enable Card
                        </label>

                        <label class="relative inline-flex cursor-pointer items-center">
                            <input
                                type="checkbox"
                                v-model="card.enabled"
                                class="peer sr-only"
                            />

                            <div class="peer h-5 w-9 rounded-full bg-gray-200 after:absolute after:left-0.5 after:top-0.5 after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-blue-600 peer-checked:after:translate-x-full dark:bg-gray-800"></div>
                        </label>
                    </div>

                    <!-- Eyebrow -->
                    <div class="mb-3">
                        <label class="mb-1 block text-sm text-gray-600 dark:text-gray-300">
                            Eyebrow
                        </label>

                        <input
                            type="text"
                            v-model="card.eyebrow"
                            placeholder="Enter eyebrow"
                            maxlength="255"
                            class="w-full rounded-md border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                        />
                    </div>

                    <!-- Heading -->
                    <div class="mb-3">
                        <label class="mb-1 block text-sm text-gray-600 dark:text-gray-300">
                            Heading
                        </label>

                        <input
                            type="text"
                            v-model="card.heading"
                            placeholder="Enter heading"
                            maxlength="255"
                            class="w-full rounded-md border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                        />
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="mb-1 block text-sm text-gray-600 dark:text-gray-300">
                            Description
                        </label>

                        <textarea
                            v-model="card.description"
                            placeholder="Enter description"
                            maxlength="2000"
                            rows="3"
                            class="w-full rounded-md border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                        ></textarea>
                    </div>

                    <!-- Button Text -->
                    <div class="mb-3">
                        <label class="mb-1 block text-sm text-gray-600 dark:text-gray-300">
                            Button Text
                        </label>

                        <input
                            type="text"
                            v-model="card.button_text"
                            placeholder="Enter button text"
                            maxlength="255"
                            class="w-full rounded-md border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                        />
                    </div>

                    <!-- Button URL -->
                    <div>
                        <label class="mb-1 block text-sm text-gray-600 dark:text-gray-300">
                            Button URL
                        </label>

                        <input
                            type="text"
                            v-model="card.button_url"
                            placeholder="/pages/example"
                            maxlength="2048"
                            class="w-full rounded-md border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                        />
                    </div>
                </div>
            </div>

            <p class="mt-2 text-xs text-gray-500">
                Only enabled cards will appear on the storefront,
                in the order shown above.
            </p>

            @error($field->getNameKey())
                <p class="mt-2 text-xs text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>
    </script>

    <script type="module">
        app.component('v-customer-support-cards', {
            template: '#v-customer-support-cards-template',

            props: {
                name: String,
                savedCards: Array,
            },

            data() {
                const cards = (this.savedCards || []).map((card, index) => ({
                    uid: index + 1,
                    expanded: false,
                    enabled: [true, 1, '1'].includes(card.enabled),
                    eyebrow: card.eyebrow || '',
                    heading: card.heading || '',
                    description: card.description || '',
                    button_text: card.button_text || '',
                    button_url: card.button_url || '',
                }));

                return {
                    cards,
                    nextUid: cards.length + 1,
                };
            },

            computed: {
                serializedCards() {
                    return JSON.stringify(
                        this.cards.map(({ uid, expanded, ...card }) => card)
                    );
                },
            },

            methods: {
                addCard() {
                    this.cards.push({
                        uid: this.nextUid++,
                        expanded: true,
                        enabled: true,
                        eyebrow: '',
                        heading: '',
                        description: '',
                        button_text: '',
                        button_url: '',
                    });
                },

                removeCard(index) {
                    this.cards.splice(index, 1);
                },

                moveCard(index, direction) {
                    const targetIndex = index + direction;

                    if (
                        targetIndex < 0 ||
                        targetIndex >= this.cards.length
                    ) {
                        return;
                    }

                    const [card] = this.cards.splice(index, 1);

                    this.cards.splice(targetIndex, 0, card);
                },
            },
        });
    </script>
@endPushOnce