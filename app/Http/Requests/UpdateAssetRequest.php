<?php

namespace App\Http\Requests;

use App\Enums\AssetStatusEnum;
use App\Enums\AssetTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAssetRequest extends FormRequest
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
            'type' => 'required|in:' . implode(',', AssetTypeEnum::all()),
            'status' => 'required|in:' . implode(',', AssetStatusEnum::all()),
            'staff_id' => 'nullable|exists:staff,id',
            'purchased_date' => 'required|date',
            'discarded_date' => 'nullable|date',
        ];
    }
}
