<?php

namespace App\Shared\Core;

abstract class BaseController
{
    protected function redirect(string $url): never
    {
        header("Location: {$url}");
        exit;
    }

    protected function validate($request, array $data): array
    {
        if (!$request->validate($data)) {
            return $request->errors();
        }

        return [];
    }

    protected function handleServiceResult(
        array $result,
        string $successRedirect,
        array &$errors
    ): void {

        if ($result['success']) {
            $this->redirect($successRedirect);
        }

        $errors = $result['errors']
            ?? ['general' => [$result['message'] ?? 'Something went wrong']];
    }

    protected function view(string $path, array $data = []): void
    {
        extract($data);

        require BASE_PATH . "/view/{$path}.php";
    }
}