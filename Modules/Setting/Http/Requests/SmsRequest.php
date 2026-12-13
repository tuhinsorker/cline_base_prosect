<?php

namespace Modules\Setting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SmsRequest extends FormRequest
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
            'api_key' => 'required',
            'sender_id' => 'nullable|string',
            'type' => 'required|in:text,unicode',
            'label' => 'required|in:transactional,promotional',
            'is_active' => 'nullable|boolean',
        ];
    }
}
