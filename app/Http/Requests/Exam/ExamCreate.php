<?php

namespace App\Http\Requests\Exam;

use App\Helpers\Qs;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExamCreate extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        $year = Qs::getSetting('current_session');

        return [
            'name' => 'required|string',
            'term' => [
                'required',
                'numeric',
                Rule::unique('exams')->where(function ($query) use ($year) {
                    return $query->where('year', $year);
                }),
            ],
        ];
    }

    public function messages()
    {
        return [
            'term.unique' => 'An exam for this term already exists in the current session.',
        ];
    }

}
