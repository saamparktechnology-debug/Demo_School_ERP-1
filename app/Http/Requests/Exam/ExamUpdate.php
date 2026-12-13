<?php

namespace App\Http\Requests\Exam;

use App\Models\Exam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExamUpdate extends FormRequest
{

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
        $examId = $this->route('exam');
        $exam = Exam::find($examId);
        $year = $exam ? $exam->year : null;

        return [
            'name' => 'required|string',
            'term' => [
                'required',
                'numeric',
                Rule::unique('exams')->ignore($examId)->where(function ($query) use ($year) {
                    return $year ? $query->where('year', $year) : $query;
                }),
            ],
        ];
    }

    public function messages()
    {
        return [
            'term.unique' => 'An exam for this term already exists in this session.',
        ];
    }

}
