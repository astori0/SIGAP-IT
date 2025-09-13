<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;


class UserStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool { return $this->user()?->role === 'admin'; }
    public function rules(): array {
        return [
        'name' => 'required|string|max:120',
        'email' => 'required|email:rfc,dns|unique:users,email',
        'role' => 'required|in:pengadu,admin,kepala_dinas',
        'phone' => 'nullable|string|max:30',
        'password' => ['required','string','min:8'], // boleh kamu tambah rules kuat
        'is_active' => 'nullable|boolean',
        ];
    }
}
