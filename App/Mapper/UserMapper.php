<?php

namespace App\Mapper;

use App\Model\User;

use App\DTO\Request\RegisterDTO;

use App\DTO\Response\UserDTO;

class UserMapper
{
    /**
     * REGISTER DTO → MODEL
     */
    public static function registerDTOToModel(
        RegisterDTO $dto
    ): User {

        $user = new User();

        $user->setUsername(
            $dto->username
        );

        $user->setEmail(
            $dto->email
        );

        $user->setPassword(
            $dto->password
        );

        return $user;
    }

    /**
     * MODEL → RESPONSE DTO
     */
    public static function modelToDTO(
        User $user
    ): UserDTO {

        return new UserDTO(

            id: $user->getId(),

            username: $user->getUsername(),

            email: $user->getEmail()

        );
    }

    /**
     * DATABASE ARRAY → MODEL
     */
    public static function fromArray(
        array $data
    ): User {

        return User::fromArray($data);
    }

    /**
     * MODEL → DATABASE ARRAY
     */
    public static function toDatabaseArray(
        User $user
    ): array {

        return $user->toArray();
    }
}