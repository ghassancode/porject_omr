<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // يسمح فقط للمسؤولين والمحررين بتغيير كلمات المرور
        // المسؤول يمكنه تغيير أي كلمة مرور، المحرر يمكنه تغيير كلمات المرور العادية فقط
        $userToChange = $this->route('user');
        
        if ($this->user()->isAdmin()) {
            return true;
        }
        
        if ($this->user()->isEditor()) {
            // المحرر لا يمكنه تغيير كلمة مرور مسؤول آخر
            return $userToChange->role !== 'admin';
        }
        
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'password' => 'required|string|min:8|confirmed',
            'current_password' => $this->user()->id === $this->route('user')->id 
                ? 'required|string|current_password' 
                : 'nullable',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 8 أحرف',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة',
        ];
    }
}