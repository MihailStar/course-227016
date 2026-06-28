<!-- 1 -->
<?php
abstract class Animal
{
    /** @var string */
    protected $name;
    /** @var int */
    protected $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function __toString(): string
    {
        return "Имя: {$this->name}" . PHP_EOL . "Возраст: {$this->age}";
    }

    public function say(): string
    {
        return "{$this->name} говорит: {$this->getVoice()}!";
    }

    abstract public function getVoice(): string;
}

class Dog extends Animal
{
    public function getVoice(): string
    {
        return 'Гав-гав';
    }
}

class Cat extends Animal
{
    public function getVoice(): string
    {
        return 'Мяу-мяу';
    }
}

$pet_name = readline();
$pet_age = (int) readline();
$pet_type = readline();

/** @var Dog|Cat */
$animal = new $pet_type($pet_name, $pet_age);

echo $animal, PHP_EOL, $animal->say();
?>

<!-- 2 -->
<?php
abstract class Athlete
{
    /** @var string */
    protected $name;
    /** @var int */
    protected $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function __toString(): string
    {
        return "Имя: {$this->name}" .
            PHP_EOL .
            "Возраст: {$this->age}" .
            PHP_EOL .
            "{$this->name} {$this->getAction()}";
    }

    abstract protected function getAction(): string;
}

class Runner extends Athlete
{
    protected function getAction(): string
    {
        return 'бежит';
    }
}

class Swimmer extends Athlete
{
    protected function getAction(): string
    {
        return 'плавает';
    }
}

class Cyclist extends Athlete
{
    protected function getAction(): string
    {
        return 'едет на велосипеде';
    }
}

[$name, $age, $type] = [readline(), (int) readline(), readline()];

echo new $type($name, $age);
?>

<!-- 3 -->
<?php
trait Tune
{
    /** @var bool */
    public $is_tuned = false;
}

abstract class Instrument
{
    use Tune;

    public function __toString(): string
    {
        $name = get_class($this);
        $state = $this->is_tuned ? 'настроен' : 'не настроен';

        return "Инструмент: $name" . PHP_EOL . "$name $state";
    }
}

class Guitar extends Instrument {}

class Drum extends Instrument {}

class Violin extends Instrument {}

interface Playable
{
    public function playInstrument(): string;
}

abstract class Musician implements Playable
{
    /** @var string */
    protected $name;
    /** @var int */
    protected $age;
    /** @var Instrument|null */
    public $instrument;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
        $this->instrument = null;
    }

    public function __toString(): string
    {
        return "Имя: {$this->name}" . PHP_EOL . "Возраст: {$this->age}";
    }

    public function playInstrument(): string
    {
        return "{$this->name} играет на инструменте!";
    }
}

class Guitarist extends Musician
{
    public function playInstrument(): string
    {
        return "{$this->name} играет на гитаре!";
    }
}

class Drummer extends Musician
{
    public function playInstrument(): string
    {
        return "{$this->name} играет на барабанах!";
    }
}

class Violinist extends Musician {}

$musician_name = readline();
$musician_age = (int) readline();
$type_of_musician = readline();
$type_of_instrument = readline();

/** @var Instrument */
$instrument = new $type_of_instrument();
$instrument->is_tuned = true;
/** @var Musician */
$musician = new $type_of_musician($musician_name, $musician_age);
$musician->instrument = $instrument;

echo $musician,
    PHP_EOL,
    $musician->instrument,
    '.',
    PHP_EOL,
    $musician->instrument->is_tuned
        ? 'Инструмент настроен'
        : 'Инструмент не настроен',
    PHP_EOL,
    $musician->playInstrument();
?>

<!-- 4 -->
<?php
class Character {}
class Warrior extends Character {}
class Mage extends Character {}

class Weapon {}
class Sword extends Weapon {}
class Staff extends Weapon {}

class Environment {}
class Chest extends Environment {}
class Door extends Environment {}

class Inventory {}

class Battle {}

class Quest {}

$character_name = readline('Имя персонажа');
$character_type = readline('Тип персонажа');
$weapon_name = readline('Имя оружия');
$weapon_type = readline('Тип оружия');
$environment_name = readline('Имя объекта окружения');
$environment_type = readline('Тип объекта окружения');
$quest_name = readline('Название квеста');
$quest_stages = readline('Описание этапов квеста');

if (
    in_array(
        false,
        [
            $character_name,
            $character_type,
            $weapon_name,
            $weapon_type,
            $environment_name,
            $environment_type,
            $quest_name,
            $quest_stages,
        ],
        true
    )
) {
    throw new Exception();
}

$isWarrior = $character_type === 'Warrior';

echo "Персонаж: $character_name ($character_type)", PHP_EOL;
echo 'Атрибуты: ',
    'Сила - ', $isWarrior ? 10 : 3, ', ',
    'Ловкость - ', 5, ', ',
    'Интеллект - ', $isWarrior ? 3 : 10,
    PHP_EOL;
echo "Оружие: $weapon_name ($weapon_type)", PHP_EOL;
echo "Инвентарь: $weapon_name ($weapon_type)", PHP_EOL;
echo "$environment_name ($environment_type) - Состояние: Закрыт", PHP_EOL;
echo "Квест: $quest_name", PHP_EOL;
echo 'Этапы квеста:', PHP_EOL;
foreach (explode(', ', $quest_stages) as $index => $stage) {
    echo $index + 1, '. ', $stage, PHP_EOL;
}
echo "$character_name атакует с $weapon_name ",
    $isWarrior ? 'как воин!' : 'используя магию!';
?>
