<!-- 1 -->
<?php
class CalculatorException extends Exception {}

/** @throws CalculatorException */
function validate(string $operand_a, string $operand_b, string $operator): void
{
    $input_error = null;

    if (
        in_array(
            false,
            [
                filter_var($operand_a, FILTER_VALIDATE_FLOAT),
                filter_var($operand_b, FILTER_VALIDATE_FLOAT),
            ],
            true
        )
    ) {
        $input_error = 'Некорректный ввод. Пожалуйста, введите число.';
    }

    if (!in_array($operator, ['+', '-', '*', '/'], true)) {
        $input_error = 'Неверная операция.';
    }

    if ($operator === '/' && $operand_b === '0') {
        $input_error = 'Деление на ноль.';
    }

    if (!is_null($input_error)) {
        throw new CalculatorException("Ошибка: $input_error");
    }
}

function calculate(
    string $operand_a,
    string $operand_b,
    string $operator
): float {
    return eval("return $operand_a $operator $operand_b;");
}

try {
    $operand_a = readline();
    $operand_b = readline();
    $operator = readline();

    validate($operand_a, $operand_b, $operator);

    echo 'Результат: ', calculate($operand_a, $operand_b, $operator);
} catch (CalculatorException $exception) {
    echo $exception->getMessage();
}
?>

<!-- 2 -->
<?php
class ValidationException extends Exception {}

/** @var array{name: string, validator: callable, templator: callable}[] $fields */
$fields = [
    [
        'name' => 'client_name',
        'validator' => function (string $data): string {
            if (!preg_match('/^[А-ЯЁа-яё]+$/', $data)) {
                throw new ValidationException(
                    'Имя должно содержать только буквы'
                );
            }
            return $data;
        },
        'templator' => function (string $data): string {
            return "Имя: $data";
        },
    ],
    [
        'name' => 'client_age',
        'validator' => function (string $data): string {
            if (!ctype_digit($data)) {
                throw new ValidationException(
                    'Возраст должен быть положительным числом'
                );
            }
            return $data;
        },
        'templator' => function (string $data): string {
            return "Возраст: $data";
        },
    ],
    [
        'name' => 'client_email',
        'validator' => function (string $data): string {
            if (!filter_var($data, FILTER_VALIDATE_EMAIL)) {
                throw new ValidationException('Некорректный формат email');
            }
            return $data;
        },
        'templator' => function (string $data): string {
            return "Email: $data";
        },
    ],
];

$registr_fields = [];
$exceptions = [];

foreach ($fields as $field) {
    try {
        $registr_fields[] = $field['templator'](
            $field['validator'](readline())
        );
    } catch (Exception $exception) {
        if ($exception instanceof ValidationException) {
            $exceptions[] = $exception->getMessage();
            continue;
        }
        throw $exception;
    }
}

if (!empty($exceptions)) {
    foreach ($exceptions as $exception) {
        echo 'Ошибка: ', $exception, '.', PHP_EOL;
    }
    exit();
}

echo 'Регистрация успешна!', PHP_EOL;
foreach ($registr_fields as $registr_field) {
    echo $registr_field, PHP_EOL;
}
?>
