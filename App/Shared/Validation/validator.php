<?php

namespace App\Shared\Validation;

class Validator
{
    private array $errors = [];

    public function validate(
        array $data,
        array $rules
    ): bool {

        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {

            $value = trim((string)($data[$field] ?? ''));

            /**
             * REQUIRED
             */
            if (
                ($fieldRules['required'] ?? false)
                && $value === ''
            ) {

                $this->errors[$field][] =
                    ucfirst($field) . ' is required';

                continue;
            }

            /**
             * Skip other validations if empty
             */
            if ($value === '') {
                continue;
            }

            /**
             * MIN
             */
            if (
                isset($fieldRules['min']) &&
                strlen($value) < $fieldRules['min']
            ) {

                $this->errors[$field][] =
                    ucfirst($field)
                    . ' must be at least '
                    . $fieldRules['min']
                    . ' characters';
            }

            /**
             * MAX
             */
            if (
                isset($fieldRules['max']) &&
                strlen($value) > $fieldRules['max']
            ) {

                $this->errors[$field][] =
                    ucfirst($field)
                    . ' must not exceed '
                    . $fieldRules['max']
                    . ' characters';
            }

            /**
             * EMAIL
             */
            if (
                ($fieldRules['email'] ?? false)
                &&
                !filter_var(
                    $value,
                    FILTER_VALIDATE_EMAIL
                )
            ) {

                $this->errors[$field][] =
                    'Invalid email address';
            }

            /**
             * REGEX
             */
            if (
                isset($fieldRules['regex'])
                &&
                !preg_match(
                    $fieldRules['regex'],
                    $value
                )
            ) {

                $this->errors[$field][] =
                    ucfirst($field)
                    . ' format is invalid';
            }
        }

        return empty($this->errors);
    }

    /**
     * GET ERRORS
     */
    public function errors(): array
    {
        return $this->errors;
    }
}