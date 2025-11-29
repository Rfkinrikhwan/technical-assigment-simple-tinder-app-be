<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DislikePersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'liker_id' => 'required|integer|exists:people,id',
            'disliked_id' => 'required|integer|exists:people,id|different:liker_id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'liker_id.required' => 'Liker ID is required',
            'liker_id.exists' => 'Liker not found',
            'disliked_id.required' => 'Disliked ID is required',
            'disliked_id.exists' => 'Person to dislike not found',
            'disliked_id.different' => 'You cannot dislike yourself',
        ];
    }
}
