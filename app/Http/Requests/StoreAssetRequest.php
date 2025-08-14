<?php

namespace App\Http\Requests;

use App\Enums\AssetStatusEnum;
use App\Enums\AssetTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

class StoreAssetRequest extends FormRequest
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
            'asset_number' => 'required|unique:assets',
            'type' => 'required|in:' . implode(',', AssetTypeEnum::all()),
            'purchased_date' => 'required|date',
            'last_returned_date'=>'nullable|date',
        ];
    }
}
