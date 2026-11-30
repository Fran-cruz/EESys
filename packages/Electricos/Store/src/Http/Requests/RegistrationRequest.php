<?php

namespace Electricos\Store\Http\Requests;

use Webkul\Shop\Http\Requests\Customer\RegistrationRequest as BagistoRegistrationRequest;

class RegistrationRequest extends BagistoRegistrationRequest
{
    public function rules()
    {
        return array_merge(parent::rules(), [
            'phone' => ['required', 'regex:/^(?:\+504)?[0-9]{8}$/'],
        ]);
    }

    public function only($keys = null)
    {
        $data = parent::only($keys);

        if ($this->filled('phone')) {
            $data['phone'] = $this->input('phone');
        }

        return $data;
    }
}
