<?php

namespace Webkul\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Webkul\Core\Rules\Decimal;
use Webkul\Core\Rules\PhoneNumber;
use Webkul\Core\Rules\PostCode;

class ConfigurationForm extends FormRequest
{
    /**
     * Determine if the Configuration is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return collect(request()->input('keys', []))->mapWithKeys(function ($item) {
            $data = json_decode($item, true);

            return collect($data['fields'])->mapWithKeys(function ($field) use ($data) {
                $key = "{$data['key']}.{$field['name']}";

                // Check delete key exist in the request
                if (! $this->has("{$key}.delete")) {
                    return [$key => $this->getValidationRules($field['validation'] ?? 'nullable')];
                }

                return [];
            })->toArray();
        })->toArray();
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $collectionPrefix = 'general.content.collection_support';
            $cardsPrefix = 'general.content.customer_support_cards';

            if (
                $this->has("{$collectionPrefix}.display_mode")
                && ! in_array(
                    $this->input("{$collectionPrefix}.display_mode"),
                    ['all', 'selected'],
                    true
                )
            ) {
                $validator->errors()->add(
                    "{$collectionPrefix}.display_mode",
                    'Please select a valid display mode.'
                );
            }
            
            $urlRule = function ($attribute, $value, $fail) {
                if (
                    ! is_string($value)
                    || ! preg_match('~\A(?:/(?![/\\\\])|#)[^\s\\\\]*\z~', $value)
                ) {
                    $fail('Please enter a valid internal URL or anchor.');
                }
            };

            $fields = [
                "{$collectionPrefix}.collection_ids" => [
                    'items'   => 'present|array|list',
                    'items.*' => 'required|integer|distinct|exists:collections,id',
                ],

                "{$collectionPrefix}.links" => [
                    'items'         => 'present|array|list|max:10',
                    'items.*'       => 'required|array:label,url',
                    'items.*.label' => 'required|string|max:255',
                    'items.*.url'   => [
                        'required',
                        'string',
                        'max:2048',
                        $urlRule,
                    ],
                ],

                "{$cardsPrefix}.cards" => [
                    'items'                => 'present|array|list|max:12',
                    'items.*'              => 'required|array:enabled,eyebrow,heading,description,button_text,button_url',
                    'items.*.enabled'      => 'required|boolean',
                    'items.*.eyebrow'      => 'nullable|string|max:255',
                    'items.*.heading'      => 'required|string|max:255',
                    'items.*.description'  => 'nullable|string|max:2000',
                    'items.*.button_text'  => 'required|string|max:255',
                    'items.*.button_url'   => [
                        'required',
                        'string',
                        'max:2048',
                        $urlRule,
                    ],
                ],
            ];

            foreach ($fields as $key => $rules) {
                if (! $this->has($key)) {
                    continue;
                }

                $rawValue = $this->input($key);

                if (
                    ! is_string($rawValue)
                    || strlen($rawValue) > 60000
                ) {
                    $validator->errors()->add(
                        $key,
                        'Invalid configuration data or storage limit exceeded.'
                    );

                    continue;
                }

                $decoded = json_decode($rawValue, true);

                if (
                    json_last_error() !== JSON_ERROR_NONE
                    || ! is_array($decoded)
                    || ! str_starts_with(ltrim($rawValue), '[')
                ) {
                    $validator->errors()->add(
                        $key,
                        'The configuration must contain a valid JSON array.'
                    );

                    continue;
                }

                $nestedValidator = Validator::make(
                    ['items' => $decoded],
                    $rules
                );

                if ($nestedValidator->fails()) {
                    $validator->errors()->add(
                        $key,
                        $nestedValidator->errors()->first()
                    );
                }
            }

            if (
                $this->boolean("{$collectionPrefix}.enabled")
                && $this->input("{$collectionPrefix}.display_mode") === 'selected'
            ) {
                $rawIds = $this->input(
                    "{$collectionPrefix}.collection_ids"
                );

                $selectedIds = is_string($rawIds)
                    ? json_decode($rawIds, true)
                    : null;

                if (empty($selectedIds)) {
                    $validator->errors()->add(
                        "{$collectionPrefix}.collection_ids",
                        'Please select at least one collection.'
                    );
                }
            }
        });
    }

    /**
     * Transform validation rules into an array and map custom validation rules
     *
     * @param  string|array  $validation
     * @return array
     */
    protected function getValidationRules($validation)
    {
        $validations = is_array($validation) ? $validation : explode('|', $validation);

        return array_map(function ($rule) {
            return match ($rule) {
                'phone'    => new PhoneNumber,
                'postcode' => new PostCode,
                'decimal'  => new Decimal,
                default    => $rule,
            };
        }, $validations);
    }
}
