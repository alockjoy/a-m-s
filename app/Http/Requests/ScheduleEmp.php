<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleEmp extends FormRequest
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

            // Schedule Name
            'slug' => 'required|string|min:3|max:32|alpha_dash',


            // Time In
            'time_in' => 'required',


            // Time Out
            // Removed after:time_in for Night Shift Support
            'time_out' => 'required',


            // Lunch Break
            'lunch_break' => 'required|numeric'

        ];
    }


    /**
     * Custom Error Messages
     *
     * @return array
     */

    public function messages()
    {
        return [

            'slug.required' => 'Schedule name is required',

            'slug.alpha_dash' => 'Only letters, numbers, dashes and underscores are allowed',

            'time_in.required' => 'Time In is required',

            'time_out.required' => 'Time Out is required',

            'lunch_break.required' => 'Lunch Break is required',

            'lunch_break.numeric' => 'Lunch Break must be numeric'

        ];
    }
}