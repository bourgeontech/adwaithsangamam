<?php

namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
  
     public function rules()
     {
         return [
             'name' => ['required','max:255'],
             'mobile' => ['required','numeric','digits:10'],
             'email' => ['required','email'],
         ];
     }
 
     public function messages()
     {
         return [
             'name.required' => 'The name field is required.',
             'name.max' => 'The name field cannot exceed 255 characters.',
             'mobile.required' => 'Mobile number cannot be blank.',
             'mobile.digits' => 'Mobile number must be 10 digits.',
             'mobile.numeric' => 'Mobile number must be numeric.',
             'email.required' => 'Email cannot be blank.',
         ];
     }
    
    
}
