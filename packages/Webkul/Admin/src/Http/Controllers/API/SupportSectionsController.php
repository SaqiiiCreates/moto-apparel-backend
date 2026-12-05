<?php

namespace Webkul\Admin\Http\Controllers\API;

use App\Http\Controllers\Controller;

class SupportSectionsController extends Controller
{
    public function index()
    {
        $collectionPrefix = 'general.content.collection_support';
        $cardsPrefix = 'general.content.customer_support_cards';

        return response()->json([
            'collection_support' => [
                'enabled' => $this->getBoolean("{$collectionPrefix}.enabled"),

                'eyebrow' => core()->getConfigData("{$collectionPrefix}.eyebrow"),

                'heading' => core()->getConfigData("{$collectionPrefix}.heading"),

                'description' => core()->getConfigData("{$collectionPrefix}.description"),

                'display_mode' => core()->getConfigData("{$collectionPrefix}.display_mode"),

                'collection_ids' => array_map(
                    'intval',
                    $this->getJsonArray("{$collectionPrefix}.collection_ids")
                ),

                'links' => $this->getJsonArray("{$collectionPrefix}.links"),
            ],

            'customer_support_cards' => [
                'enabled' => $this->getBoolean("{$cardsPrefix}.enabled"),

                'cards' => $this->getJsonArray("{$cardsPrefix}.cards"),
            ],
        ]);
    }

    private function getBoolean(string $key): bool
    {
        return filter_var(
            core()->getConfigData($key),
            FILTER_VALIDATE_BOOLEAN
        );
    }

    private function getJsonArray(string $key): array
    {
        $value = core()->getConfigData($key);

        if (! is_string($value)) {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) && array_is_list($decoded)
            ? $decoded
            : [];
    }
}