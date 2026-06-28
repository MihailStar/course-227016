<!-- 1 -->
<?php
$counter = ['$even' => 0, '$odd' => 0, '$total' => 0];

foreach (explode(' ', readline()) as $digit) {
    $number_of_exercise = (int) $digit;
    $counter[$number_of_exercise % 2 ? '$odd' : '$even'] += 1;
    $counter['$total'] += $number_of_exercise;
}

echo 'Количество четных чисел: ', $counter['$even'], PHP_EOL;
echo 'Количество нечетных чисел: ', $counter['$odd'], PHP_EOL;
echo 'Среднее значение: ',
    $counter['$total'] / ($counter['$even'] + $counter['$odd']);
?>

<!-- 2 -->
<?php
$index = 0;

while (true) {
    $inputed = readline();
    if ($inputed === false) {
        break;
    }

    [$number_of, $total] = explode(' ', $inputed);
    $index += 1;

    echo "Заказ $index: ",
        $number_of % 2 || $total < 1000 ? 'без скидки' : 'скидка',
        PHP_EOL;
}
?>

<!-- 3 -->
<?php
$index = 0;

while (true) {
    $inputed = readline();
    if ($inputed === false) {
        break;
    }

    [$delay, $price] = explode(' ', $inputed);
    $index += 1;

    echo "Возврат $index: штраф ",
        $price * $delay * 0.05 +
            ($delay > 7 ? $price * ($delay - 7) * 0.05 : 0),
        PHP_EOL;
}
?>

<!-- 4 -->
<?php
$counter = ['вылетел' => 0, 'задержан' => 0, 'отменен' => 0];

echo 'Задержанные и отмененные рейсы:', PHP_EOL;

while (true) {
    $inputed = readline();
    if ($inputed === false) {
        break;
    }

    [$number, $time, $status] = explode(' ', $inputed);
    $counter[$status] += 1;

    if ($status !== 'вылетел') {
        echo "Рейс $number, время вылета: $time" . PHP_EOL;
    }
}

echo PHP_EOL;
echo 'Количество рейсов в каждом состоянии:', PHP_EOL;
echo 'Вылетел: ', $counter['вылетел'], PHP_EOL;
echo 'Задержан: ', $counter['задержан'], PHP_EOL;
echo 'Отменен: ', $counter['отменен'];
?>

<!-- 5 -->
<?php
$counter = [];

while (true) {
    $inputed = readline();
    if ($inputed === false) {
        break;
    }

    [$number_of, $title] = explode(' ', $inputed);

    if (!isset($counter[$title])) {
        $counter[$title] = 0;
    }

    $counter[$title] += $number_of;
}

$max_number_of_and_title = [0, ''];

foreach ($counter as $title => $number_of) {
    echo "$title: $number_of", PHP_EOL;

    if ($max_number_of_and_title[0] < $number_of) {
        $max_number_of_and_title = [$number_of, $title];
    }
}

echo 'Тип пингвина с наибольшей популяцией: ', $max_number_of_and_title[1];
?>

<!-- 6 -->
<?php
$planets = [];

$total_distance_and_counter = [0, 0];

while (true) {
    $inputed = readline();
    if ($inputed === false) {
        break;
    }

    [$title, $number_of_satellites, $distance] = explode(' ', $inputed);

    if (!isset($planets[$title])) {
        $planets[$title] = [0, (int) $distance];
    }

    $planets[$title][0] += (int) $number_of_satellites;

    $total_distance_and_counter[0] += $distance;
    $total_distance_and_counter[1] += 1;
}

$max_number_of_satellites_and_title = [0, ''];

foreach ($planets as $title => $descr) {
    [$number_of_satellites, $distance] = $descr;

    echo "$title: $number_of_satellites спутников", PHP_EOL;

    if ($max_number_of_satellites_and_title[0] < $number_of_satellites) {
        $max_number_of_satellites_and_title = [$number_of_satellites, $title];
    }
}

[, $planet_with_max_satellites] = $max_number_of_satellites_and_title;
echo "Планета с максимальным количеством спутников: $planet_with_max_satellites",
    PHP_EOL;

$average_distance = round(
    $total_distance_and_counter[0] / $total_distance_and_counter[1]
);
echo "Среднее расстояние до планет: $average_distance км";
?>

<!-- 7 -->
<?php
$brands = [];

while (true) {
    $inputed = readline();
    if ($inputed === false) {
        break;
    }

    [$_date, $brand, $_model, $number_of, $revenue] = explode(', ', $inputed);

    if (!isset($brands[$brand])) {
        $brands[$brand] = ['number_of' => 0, 'revenue' => 0];
    }

    $brands[$brand]['number_of'] += $number_of;
    $brands[$brand]['revenue'] += $revenue;
}

$max_revenue_and_brand = [0, ''];

foreach ($brands as $brand => $descr) {
    $total_revenue = $descr['revenue'];
    $average_revenue_per_unit = round($descr['revenue'] / $descr['number_of']);

    echo "$brand: общая выручка $total_revenue, средняя выручка на единицу $average_revenue_per_unit",
        PHP_EOL;

    if ($max_revenue_and_brand[0] < $total_revenue) {
        $max_revenue_and_brand = [$total_revenue, $brand];
    }
}

[, $max_revenue_brand] = $max_revenue_and_brand;
echo "Марка с наибольшей выручкой: $max_revenue_brand";
?>
