<?php

namespace App\Modules\Auth\Presentation\Requests;

use App\Shared\Validation\Validator;

abstract class FormRequest
{
    protected Validator $validator;

    public function __construct()
    {
        $this->validator = new Validator();
    }

    abstract public function rules(): array;

    public function validate(
        array $data
    ): bool {

        return $this->validator
            ->validate(
                $data,
                $this->rules()
            );
    }

    public function errors(): array
    {
        return $this->validator
            ->errors();
    }
}