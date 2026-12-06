<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InventoryAuditRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('book_qr_value'))) {
            $this->merge(['book_qr_value' => strtoupper(trim($this->input('book_qr_value')))]);
        }
    }

    public function messages(): array
    {
        return ['book_qr_value.regex' => 'Enter a book QR code in the format BK-XXXX-XX or an existing UUID book QR code.'];
    }

    public function rules(): array
    {
        return [
            'book_qr_value' => ['required', 'string', 'regex:/\A(?:BK-[A-Z0-9]{4}-[A-Z0-9]{2}|[A-F0-9]{8}-(?:[A-F0-9]{4}-){3}[A-F0-9]{12})\z/'],
            'condition' => ['required', Rule::in(Book::AUDIT_CONDITIONS)],
        ];
    }
}
