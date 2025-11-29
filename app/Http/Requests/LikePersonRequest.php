<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LikePersonRequest extends FormRequest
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
            'liked_id' => 'required|integer|exists:people,id|different:liker_id',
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
            'liked_id.required' => 'Liked ID is required',
            'liked_id.exists' => 'Person to like not found',
            'liked_id.different' => 'You cannot like yourself',
        ];
    }
}
