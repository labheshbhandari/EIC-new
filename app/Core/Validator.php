<?php

namespace App\Core;

class Validator
{
    private array $data;
    private array $rules;
    private array $errors = [];
    private array $messages;

    private const DEFAULT_MESSAGES = [
        'required' => 'The :field field is required.',
        'email'    => 'The :field must be a valid email address.',
        'min'      => 'The :field must be at least :param characters.',
        'max'      => 'The :field may not be greater than :param characters.',
        'numeric'  => 'The :field must be a number.',
        'integer'  => 'The :field must be an integer.',
        'mobile'   => 'The :field must be a valid mobile number.',
        'matches'  => 'The :field does not match :param.',
        'unique'   => 'The :field has already been taken.',
        'in'       => 'The :field must be one of: :param.',
        'url'      => 'The :field must be a valid URL.',
        'date'     => 'The :field must be a valid date.',
        'regex'    => 'The :field format is invalid.',
        'confirmed'=> 'The :field confirmation does not match.',
        'accepted' => 'The :field must be accepted.',
    ];

    public function __construct(array $data, array $rules, array $messages = [])
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->messages = array_merge(self::DEFAULT_MESSAGES, $messages);
    }

    public static function make(array $data, array $rules, array $messages = []): self
    {
        return new self($data, $rules, $messages);
    }

    public function passes(): bool
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = is_array($ruleString) ? $ruleString : explode('|', $ruleString);
            foreach ($rules as $rule) {
                $param = null;
                if (str_contains($rule, ':')) {
                    [$rule, $param] = explode(':', $rule, 2);
                }
                $value = $this->data[$field] ?? null;
                $method = 'validate' . ucfirst($rule);
                if (method_exists($this, $method) && !$this->$method($field, $value, $param)) {
                    $this->addError($field, $rule, $param);
                }
            }
        }
        return empty($this->errors);
    }

    public function fails(): bool
    {
        return !$this->passes();
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        foreach ($this->errors as $messages) {
            return $messages[0] ?? null;
        }
        return null;
    }

    private function addError(string $field, string $rule, ?string $param): void
    {
        $template = $this->messages["{$field}.{$rule}"] ?? $this->messages[$rule] ?? "Invalid :field.";
        $message = str_replace([':field', ':param'], [ucfirst(str_replace('_', ' ', $field)), $param ?? ''], $template);
        $this->errors[$field][] = $message;
    }

    private function validateRequired(string $field, mixed $value, ?string $param): bool
    {
        return !($value === null || $value === '' || (is_array($value) && empty($value)));
    }

    private function validateEmail(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    private function validateMin(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        return mb_strlen((string) $value) >= (int) $param;
    }

    private function validateMax(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        return mb_strlen((string) $value) <= (int) $param;
    }

    private function validateNumeric(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        return is_numeric($value);
    }

    private function validateInteger(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    private function validateMobile(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        $clean = preg_replace('/[\s\-\+\(\)]/', '', (string) $value);
        return preg_match('/^\d{10,15}$/', $clean) === 1;
    }

    private function validateUrl(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    private function validateConfirmed(string $field, mixed $value, ?string $param): bool
    {
        $confirmField = $field . '_confirmation';
        return ($this->data[$confirmField] ?? null) === $value;
    }

    private function validateAccepted(string $field, mixed $value, ?string $param): bool
    {
        return in_array($value, ['1', 1, true, 'on', 'yes', 'true'], true);
    }

    private function validateIn(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        $allowed = explode(',', $param ?? '');
        return in_array((string) $value, $allowed, true);
    }

    private function validateRegex(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        return preg_match($param, (string) $value) === 1;
    }

    private function validateUnique(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        // param: table,column[,exceptId,exceptColumn]
        $parts = explode(',', $param);
        $table = $parts[0];
        $column = $parts[1] ?? $field;
        $exceptId = $parts[2] ?? null;
        $exceptColumn = $parts[3] ?? 'id';

        $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = :v";
        $params = ['v' => $value];
        if ($exceptId !== null) {
            $sql .= " AND `{$exceptColumn}` != :ex";
            $params['ex'] = $exceptId;
        }
        return (int) Database::fetchColumn($sql, $params) === 0;
    }

    private function validateDate(string $field, mixed $value, ?string $param): bool
    {
        if ($value === null || $value === '') return true;
        return strtotime((string) $value) !== false;
    }
}
