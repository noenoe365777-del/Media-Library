<?php

namespace App\Modules\Auth\Presentation\Requests;
use App\Modules\Auth\Application\DTO\RegisterDTO;
class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [

            'username' => [
                'required' => true,
                'min' => 3,
                'max' => 100
            ],

            'email' => [
                'required' => true,
                'email' => true,
                'max' => 150
            ],

            'password' => [
                'required' => true,
                'min' => 8,
                'max' => 255,
                'regex' =>
                    '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/'
            ]

        ];
    }
     public function toDTO(
        array $data
    ): RegisterDTO {

        return new RegisterDTO(

            username:
                trim($data['username']),

            email:
                trim($data['email']),

            password:
                $data['password']

        );
    }
}