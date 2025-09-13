<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool { 
        return auth()->check() && auth()->user()->role==='pengadu'; 
    }
    
    public function rules(): array {
        return [
        'subject' => 'required|string|max:200',
        'description' => 'required|string|max:5000',
        'category_id' => 'nullable|exists:categories,id',
        //'priority' => 'required|in:low,medium,high',
        'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,xls|max:5120'
        ];
    }
}
