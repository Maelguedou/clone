<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMealRequest extends FormRequest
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
            'menu_id'=>'required|int',
            'name'=>'required|string',
            'price'=>'required|int',
            'ingredients'=>'required|array|min:1',
            'ingredients.*'=>'integer|exists:ingredients,id'
        ];
    }
}
