<?php

namespace App\Http\Requests;

use App\Support\Locale;
use App\Support\OrderFormToken;
use App\Support\PhoneNumber;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
{
    private const TEXT_FIELDS = [
        'name', 'phone', 'whatsapp', 'email', 'city', 'city_other', 'area', 'address', 'landmark', 'quantity', 'notes',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Anything that is not plain text (name[]=x) cannot come from our form, and
        // could not be shown in it again either.
        foreach (self::TEXT_FIELDS as $field) {
            if (! is_scalar($this->input($field))) {
                $this->merge([$field => null]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', $this->pakistaniMobile('phone_format')],
            'whatsapp' => [Rule::excludeIf($this->filled('whatsapp_same')), 'nullable', $this->pakistaniMobile('whatsapp')],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'city' => ['required', Rule::in([...array_keys(self::cities()), 'other'])],
            'city_other' => ['exclude_unless:city,other', 'required', 'string', 'max:80'],
            'area' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
            'landmark' => ['nullable', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'between:1,'.config('site.order.max_quantity')],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        $errors = __('order.errors');

        return [
            'name.required' => $errors['name'],
            'phone.required' => $errors['phone'],
            'email.email' => $errors['email'],
            'city.required' => $errors['city'],
            'city.in' => $errors['city'],
            'city_other.required' => $errors['city_other'],
            'area.required' => $errors['area'],
            'address.required' => $errors['address'],
            'quantity.required' => $errors['quantity'],
            'quantity.integer' => $errors['quantity'],
            'quantity.between' => $errors['quantity'],
            'max' => $errors['too_long'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $token = $this->formToken();

                if ($this->filled('website')) {
                    // The hidden field: people never see it, robots fill it in.
                    $validator->errors()->add('form', __('order.errors.rejected'));
                } elseif (! $token) {
                    $validator->errors()->add('form', __('common.page_expired'));
                } elseif ($token->secondsOpen() < config('site.order.min_seconds')) {
                    $validator->errors()->add('form', __('order.errors.too_fast'));
                }
            },
        ];
    }

    public function formToken(): ?OrderFormToken
    {
        return OrderFormToken::read($this->input('form_token'));
    }

    /**
     * The fields as they are stored on the order.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        $data = $this->validated();
        $phone = PhoneNumber::normalize($data['phone']);

        return [
            'name' => $data['name'],
            'phone' => $phone,
            'whatsapp' => $this->filled('whatsapp_same') ? $phone : PhoneNumber::normalize($data['whatsapp'] ?? null),
            'email' => $data['email'] ?? null,
            'city' => $data['city_other'] ?? self::cities()[$data['city']],
            'area' => $data['area'],
            'address' => $data['address'],
            'landmark' => $data['landmark'] ?? null,
            'quantity' => (int) $data['quantity'],
            'notes' => $data['notes'] ?? null,
        ];
    }

    protected function getRedirectUrl(): string
    {
        return Locale::home().'#order';
    }

    /**
     * Orders always store the English city name, whichever language the buyer used.
     *
     * @return array<string, string>
     */
    private static function cities(): array
    {
        return trans('cities', [], 'en');
    }

    private function pakistaniMobile(string $message): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($message) {
            if (PhoneNumber::normalize((string) $value) === null) {
                $fail(__("order.errors.{$message}"));
            }
        };
    }
}
