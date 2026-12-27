<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-portfolio');
    }

    public function rules(): array
    {
        return [
            'title' => ['required','string','max:120'],
            'category' => ['required','string','max:100'],
            'description' => ['required','string','max:2000'],
            'project_url' => ['nullable','url:http,https','max:2048'],
            'cover' => ['sometimes','in:BG.png,BG-2.png,BG-3.png'],
        ];
    }
}
