<?php

namespace App\Shared\Contracts;

interface BaseRepositoryInterface
{
    /**
     * CREATE RECORD
     */
    public function create(
        object $model
    ): bool;

    /**
     * GET RECORD BY ID
     */
    public function getById(
        int $id
    ): ?array;

    /**
     * DELETE RECORD
     */
    public function delete(
        int $id
    ): bool;
}