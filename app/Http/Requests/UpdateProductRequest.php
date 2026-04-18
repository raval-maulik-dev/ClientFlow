<?php

namespace App\Http\Requests;

use App\Enums\ProductStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $tenantId = auth()->user()->tenant_id;
        $productId = $this->route('product')->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products')->where('tenant_id', $tenantId)->ignore($productId)],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products')->where('tenant_id', $tenantId)->whereNotNull('sku')->ignore($productId)],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', File::image()->max(2 * 1024)],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'status' => ['required', Rule::enum(ProductStatus::class)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
