<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssistantMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'message' => [
                'required',
                'string',
                'max:'.(int) config('assistant.limits.max_input_chars'),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'message.required' => 'Tulis pertanyaanmu terlebih dahulu.',
            'message.max' => 'Pertanyaan terlalu panjang. Maksimal :max karakter.',
        ];
    }
}
