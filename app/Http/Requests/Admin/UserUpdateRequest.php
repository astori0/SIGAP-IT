<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool { return $this->user()?->role === 'admin'; }
    public function rules(): array {
        $id = $this->route('user')->id ?? null;
        return [
        'name' => 'required|string|max:120',
        'email' => ['required','email:rfc,dns', Rule::unique('users','email')->ignore($id)],
        'role' => 'required|in:pengadu,admin,kepala_dinas',
        'phone' => 'nullable|string|max:30',
        'password' => ['nullable','string','min:8'],
        'is_active' => 'nullable|boolean',
        ];
    }
}
