<?php

namespace App\Http\Requests;

use App\Enums\CommentStatuEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:50',
            'email' => ['required', 'string', 'email', 'max:100'],
            'comment' => ['required', 'string', 'min:5', 'max:10000'],
            'status' => ['required', Rule::enum(CommentStatuEnum::class)]
        ];
    }
}
