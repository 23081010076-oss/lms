<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'payment_type' => 'required|string|in:stripe,paypal',
            'total_price' => 'required|numeric|min:0',
            
            // Optional fields for course data (will be populated from cart)
            'course_id' => 'nullable|array',
            'instructor_id' => 'nullable|array',
            'course_name' => 'nullable|array',
            'course_image' => 'nullable|array',
            'course_price' => 'nullable|array',

        ];
    }
}
