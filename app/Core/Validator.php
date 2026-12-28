<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Rule-string validator: 'required|email|max:120'.
 */
final class Validator
{
    private array $errors = [];
    private array $clean  = [];

    public function __construct(
        private array $data,
        private array $rules,
        private array $labels = []
    ) {
        $this->run();
    }

    public static function make(array $data, array $rules, array $labels = []): self
    {
        return new self($data, $rules, $labels);
    }

    public function passes(): bool  { return $this->errors === []; }
    public function fails(): bool   { return $this->errors !== []; }
    public function errors(): array { return $this->errors; }
    public function valid(): array  { return $this->clean; }

    public function firstError(): string
    {
        return (string) (reset($this->errors) ?: '');
    }

    /** Keep input + errors for one request so the form can be re-rendered. */
    public function flash(): void
    {
        $_SESSION['_errors'] = $this->errors;
        $_SESSION['_old']    = array_map(
            static fn ($v) => is_scalar($v) ? (string) $v : '',
            $this->data
        );
    }

    public static function clearFlash(): void
    {
        unset($_SESSION['_errors'], $_SESSION['_old']);
    }

    private function label(string $field): string
    {
        return $this->labels[$field] ?? ucfirst(str_replace(['_', '-'], ' ', $field));
    }

    private function run(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $value = $this->data[$field] ?? null;
            $value = is_string($value) ? trim($value) : $value;
            $rules = is_array($ruleString) ? $ruleString : explode('|', (string) $ruleString);
            $label = $this->label($field);
            $isRequired = in_array('required', $rules, true);

            if (!$isRequired && ($value === null || $value === '' || $value === [])) {
                $this->clean[$field] = $value;
                continue;
            }

            foreach ($rules as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

                $failed = match ($name) {
                    'required' => $value === null || $value === '' || $value === [],
                    'email'    => !filter_var((string) $value, FILTER_VALIDATE_EMAIL),
                    'url'      => !filter_var((string) $value, FILTER_VALIDATE_URL),
                    'numeric'  => !is_numeric($value),
                    'integer'  => filter_var($value, FILTER_VALIDATE_INT) === false,
                    'min'      => is_numeric($value)
                        ? (float) $value < (float) $param
                        : mb_strlen((string) $value) < (int) $param,
                    'max'      => is_numeric($value) && !is_string($value)
                        ? (float) $value > (float) $param
                        : mb_strlen((string) $value) > (int) $param,
                    'phone'    => !preg_match('/^[0-9+\-\s().]{6,24}$/', (string) $value),
                    'date'     => strtotime((string) $value) === false,
                    'in'       => !in_array((string) $value, explode(',', (string) $param), true),
                    'slug'     => !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) $value),
                    'boolean'  => !in_array((string) $value, ['0', '1', 'true', 'false', 'on', 'off', ''], true),
                    'accepted' => !in_array((string) $value, ['1', 'on', 'true', 'yes'], true),
                    'matches'  => (string) $value !== (string) ($this->data[$param] ?? null),
                    'no_links' => (bool) preg_match('#https?://|www\.#i', (string) $value),
                    default    => false,
                };

                if ($failed) {
                    $this->errors[$field] = $this->message($name, $label, $param);
                    continue 2;
                }
            }

            $this->clean[$field] = $value;
        }
    }

    private function message(string $rule, string $label, ?string $param): string
    {
        return match ($rule) {
            'required' => "{$label} is required.",
            'email'    => "Enter a valid email address.",
            'url'      => "Enter a valid URL.",
            'numeric', 'integer' => "{$label} must be a number.",
            'min'      => "{$label} must be at least {$param}.",
            'max'      => "{$label} must not exceed {$param}.",
            'phone'    => "Enter a valid phone number.",
            'date'     => "Enter a valid date.",
            'in'       => "Choose a valid {$label}.",
            'slug'     => "{$label} may use lowercase letters, numbers and hyphens only.",
            'accepted' => "Please confirm {$label}.",
            'matches'  => "{$label} does not match.",
            'no_links' => "{$label} may not contain links.",
            default    => "{$label} is invalid.",
        };
    }
}
