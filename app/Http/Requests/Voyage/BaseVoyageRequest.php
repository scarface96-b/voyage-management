<?php

namespace App\Http\Requests\Voyage;

use Illuminate\Foundation\Http\FormRequest;

class BaseVoyageRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only allow admin users to perform voyage requests
        return $this->user() && method_exists($this->user(), 'isAdmin') && $this->user()->isAdmin();
    }
}
