<!-- 1 -->
<?php
$fields = [
    [
        'name' => 'client_name',
        'validator' => function (string $data): string {
            return $data;
        },
        'templator' => function (string $data): string {
            return "Имя: $data";
        },
    ],
    [
        'name' => 'electronic_mail',
        'validator' => function (string $data): string {
            if (filter_var($data, FILTER_VALIDATE_EMAIL) === false) {
                throw new Exception('Некорректный формат email');
            }
            return $data;
        },
        'templator' => function (string $data): string {
            return "Email: $data";
        },
    ],
    [
        'name' => 'booking_date_time',
        'validator' => function (string $data): string {
            return $data;
        },
        'templator' => function (string $data): string {
            return "Дата и время: $data";
        },
    ],
    [
        'name' => 'number_of_guests',
        'validator' => function (string $data): string {
            if (filter_var($data, FILTER_VALIDATE_INT) === false) {
                throw new Exception('Введите корректное количество гостей');
            }
            if ((int) $data < 0) {
                throw new Exception('Введите корректное количество гостей');
            }
            if ((int) $data === 0) {
                throw new Exception('Количество гостей обязательно');
            }
            return $data;
        },
        'templator' => function (string $data): string {
            return "Количество гостей: $data";
        },
    ],
    [
        'name' => 'special_requests',
        'validator' => function (string $data): string {
            return $data;
        },
        'templator' => function (string $data): string {
            return "Специальные пожелания: $data";
        },
    ],
];

while (true) {
    $reservation = [];
    $error_messages = [];

    foreach ($fields as $field) {
        try {
            $reservation[] = $field['templator'](
                $field['validator'](readline())
            );
        } catch (Exception $exception) {
            $error_messages[] = $exception->getMessage();
        }
    }

    if (empty($error_messages)) {
        echo 'Ваше бронирование успешно создано!', PHP_EOL;
        echo join(PHP_EOL, $reservation), PHP_EOL;
    } else {
        echo join(PHP_EOL, $error_messages), PHP_EOL;
        echo 'Пожалуйста, исправьте ошибки и попробуйте снова.', PHP_EOL;
    }

    if (mb_strtolower(readline()) !== 'да') {
        break;
    }
}
?>
