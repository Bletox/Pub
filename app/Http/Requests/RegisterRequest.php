<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => [ "required", "alpha_num", "max:10", "min:3", "unique:users" ],
            "email" => [ "required", "email", "unique:users" ],
            "password" => [ "required", "confirmed",
                        Password::min( 4 )
                                ->mixedCase()
                                ->numbers()
                                ->symbols()
                                //->uncompomised()
                        ],
            "full_name" => [ "required", "string", "max:50" ],
            "phone_number" => [ "required", "string", "max:15" ],
            "address" => [ "required", "string", "max:100" ],
            "city" => [ "required", "string", "min:3", "max:20" ],
        ];
    }
}
