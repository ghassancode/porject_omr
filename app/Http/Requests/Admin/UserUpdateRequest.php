<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->isAdmin() || $this->user()->isEditor();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name' => 'required|string|max:255',
            'mobile' => [
                'required',
                'string',
                Rule::unique('users')->ignore($userId),
                'regex:/^09[0-9]{8}$/'
            ],
            'address' => 'required|string|max:500',
            'name_market' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($userId)
            ],
            'role' => ['required', Rule::in(['admin', 'editor', 'user'])],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'mobile.regex' => 'رقم الجوال يجب أن يبدأ بـ 09 ويتكون من 10 أرقام',
            'role.in' => 'الدور المحدد غير صحيح',
        ];
    }
}