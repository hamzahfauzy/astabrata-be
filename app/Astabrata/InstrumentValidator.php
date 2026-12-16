<?php

namespace App\Astabrata;

use InvalidArgumentException;

final class InstrumentValidator
{
    public function validate(array $config, array $input): array
    {
        $errors = [];

        $this->validateFields($config, $input, $errors);

        if ($errors !== []) {
            return [
                'valid' => false,
                'errors' => $errors,
                'data' => null,
                'rules' => [],
            ];
        }

        $ruleResults = $this->evaluateGroups(
            $config['rules'] ?? [],
            $input
        );

        $computed = $this->evaluateComputed(
            $config['rules']['computed'] ?? [],
            $input,
            $ruleResults
        );

        // Gabungkan input dengan hasil computed.
        $data = array_merge($input, $computed);

        // Evaluasi properti hasil.
        $results = $this->evaluateResults(
            $config['rules']['results'] ?? [],
            $data
        );

        // Gabungkan hasil akhir.
        $data = array_merge($data, $results);

        return [
            'valid' => true,
            'errors' => [],
            'data' => $data,
            'rules' => $ruleResults,
            'computed' => $computed,
            'results' => $results,
        ];
    }

    /**
     * Validasi seluruh field dari form sections.
     */
    private function validateFields(
        array $config,
        array $input,
        array &$errors
    ): void {
        foreach ($config['form']['sections'] ?? [] as $section) {
            foreach ($section['fields'] ?? [] as $field) {
                $name = $field['name'] ?? null;

                if (!$name) {
                    continue;
                }

                // Field computed tidak boleh berasal dari frontend.
                if (!empty($field['computed'])) {
                    continue;
                }

                // Field readonly dari sumber backend.
                if (!empty($field['source'])) {
                    continue;
                }

                $value = $input[$name] ?? null;

                // Required.
                if (!empty($field['required']) && $this->isEmpty($value)) {
                    $errors[$name] = 'Field wajib diisi.';
                    continue;
                }

                if ($this->isEmpty($value)) {
                    continue;
                }

                // Type.
                $type = $field['type'] ?? 'text';

                if (!$this->validateType($type, $value)) {
                    $errors[$name] = 'Format data tidak valid.';
                    continue;
                }

                // Options.
                if (in_array($type, ['select', 'radio'], true)) {
                    $options = array_column(
                        $field['options'] ?? [],
                        'id'
                    );

                    if (!in_array($value, $options, true)) {
                        $errors[$name] = 'Pilihan tidak valid.';
                        continue;
                    }
                }

                // Maximum length.
                if (
                    isset($field['maxLength'])
                    && is_string($value)
                    && mb_strlen($value) > $field['maxLength']
                ) {
                    $errors[$name] = 'Melebihi batas panjang karakter.';
                }
            }
        }
    }

    /**
     * Evaluasi named rule groups.
     *
     * Contoh:
     * basic_requirements => all
     * productive_potential => any
     */
    private function evaluateGroups(
        array $rules,
        array $data
    ): array {
        $results = [];

        foreach ($rules as $name => $rule) {
            if (in_array($name, ['computed', 'results'], true)) {
                continue;
            }

            if (isset($rule['all'])) {
                $results[$name] = $this->matchConditions(
                    $rule['all'],
                    $data,
                    'all'
                );

                continue;
            }

            if (isset($rule['any'])) {
                $results[$name] = $this->matchConditions(
                    $rule['any'],
                    $data,
                    'any'
                );

                continue;
            }

            throw new InvalidArgumentException(
                "Rule group tidak didukung: {$name}"
            );
        }

        return $results;
    }

    /**
     * Evaluasi computed fields.
     */
    private function evaluateComputed(
        array $rules,
        array $data,
        array $ruleResults
    ): array {
        $computed = [];

        foreach ($rules as $field => $rule) {
            $context = array_merge($data, $computed);

            $computed[$field] = $this->evaluateRule(
                $rule,
                $context,
                $ruleResults
            );
        }

        return $computed;
    }

    /**
     * Rule evaluator.
     */
    private function evaluateRule(
        array $rule,
        array $data,
        array $ruleResults
    ): mixed {
        $type = $rule['type'] ?? null;

        switch ($type) {

            /*
             * Minimal satu field memiliki nilai tertentu.
             */
            case 'any_match':

                $matched = false;
                $expected = $rule['value'] ?? null;

                foreach ($rule['fields'] ?? [] as $field) {
                    if (($data[$field] ?? null) === $expected) {
                        $matched = true;
                        break;
                    }
                }

                return $matched
                    ? ($rule['true'] ?? true)
                    : ($rule['false'] ?? false);

            /*
             * Seluruh kondisi all harus cocok,
             * dan minimal satu kondisi any harus cocok.
             */
            case 'all_and_any':

                $allMatched = $this->matchConditions(
                    $rule['all'] ?? [],
                    $data,
                    'all'
                );

                $anyMatched = $this->matchConditions(
                    $rule['any'] ?? [],
                    $data,
                    'any'
                );

                $matched = $allMatched && $anyMatched;

                return $matched
                    ? ($rule['true'] ?? true)
                    : ($rule['false'] ?? false);

            default:
                throw new InvalidArgumentException(
                    "Computed rule tidak didukung: {$type}"
                );
        }
    }

    /**
     * Memeriksa kondisi field => expected value.
     */
    private function matchConditions(
        array $conditions,
        array $data,
        string $mode
    ): bool {
        if ($conditions === []) {
            return false;
        }

        $results = [];

        foreach ($conditions as $field => $expected) {
            $results[] = (
                ($data[$field] ?? null) === $expected
            );
        }

        if ($mode === 'all') {
            return !in_array(false, $results, true);
        }

        if ($mode === 'any') {
            return in_array(true, $results, true);
        }

        throw new InvalidArgumentException(
            "Operator rule tidak dikenal: {$mode}"
        );
    }

    /**
     * Validasi tipe field.
     */
    private function validateType(
        string $type,
        mixed $value
    ): bool {
        return match ($type) {
            'text', 'textarea' => is_string($value),

            'number' => is_numeric($value),

            'date' => $this->isValidDate($value),

            'select', 'radio' => is_string($value),

            'checkbox' => is_bool($value)
                || in_array($value, [0, 1, '0', '1'], true),

            default => true,
        };
    }

    private function isValidDate(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $date = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value
        );

        return $date !== false
            && $date->format('Y-m-d') === $value;
    }

    private function isEmpty(mixed $value): bool
    {
        return $value === null
            || (is_string($value) && trim($value) === '');
    }

    private function evaluateResults(
        array $definitions,
        array $data
    ): array {
        $results = [];

        foreach ($definitions as $name => $definition) {
            $property = $definition['property'] ?? null;
            $operator = $definition['operator'] ?? 'equals';
            $expected = $definition['value'] ?? null;

            if (!$property) {
                throw new InvalidArgumentException(
                    "Property tidak ditemukan pada result: {$name}"
                );
            }

            if (!array_key_exists($property, $data)) {
                throw new InvalidArgumentException(
                    "Property {$property} tidak tersedia untuk result {$name}"
                );
            }

            $actual = $data[$property];

            $matched = match ($operator) {
                'equals' => $actual === $expected,

                'not_equals' => $actual !== $expected,

                'in' => in_array(
                    $actual,
                    $definition['values'] ?? [],
                    true
                ),

                'not_in' => !in_array(
                    $actual,
                    $definition['values'] ?? [],
                    true
                ),

                'greater_than' => is_numeric($actual)
                    && is_numeric($expected)
                    && $actual > $expected,

                'greater_than_or_equal' => is_numeric($actual)
                    && is_numeric($expected)
                    && $actual >= $expected,

                'less_than' => is_numeric($actual)
                    && is_numeric($expected)
                    && $actual < $expected,

                'less_than_or_equal' => is_numeric($actual)
                    && is_numeric($expected)
                    && $actual <= $expected,

                'is_empty' => $this->isEmpty($actual),

                'is_not_empty' => !$this->isEmpty($actual),

                default => throw new InvalidArgumentException(
                    "Operator result tidak didukung: {$operator}"
                ),
            };

            $results[$name] = $matched
                ? ($definition['true'] ?? true)
                : ($definition['false'] ?? false);
        }

        return $results;
    }
}