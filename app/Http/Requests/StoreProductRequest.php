<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ['catalogue_id'=>['required','integer','exists:catalogues,id'],'category_id'=>['nullable','integer','exists:categories,id'],'name'=>['required','string','max:160'],'short_description'=>['nullable','string','max:500'],'description'=>['nullable','string','max:5000'],'price'=>['required','numeric','min:0'],'currency'=>['required','string','size:3'],'availability_status'=>['required','in:available,unavailable'],'visibility_status'=>['required','in:visible,hidden'],'images'=>['nullable','array','max:6'],'images.*'=>['file','image','mimes:jpeg,jpg,png,webp','max:5120']];
    }
}
