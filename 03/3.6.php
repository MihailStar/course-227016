<!-- 1 -->
<?php
declare(strict_types=1);

/**
 * @template D Dto
 * @template E Entity
 */
interface RepositoryInterface
{
    /**
     * @param D $dto
     * @return E
     */
    public function create(/* object */ $dto);

    /**
     * @return E
     * @throws InvalidArgumentException
     */
    public function read(int $id);

    /**
     * @return array<int, E>
     */
    public function readAll(): array;

    /**
     * @param D $dto
     * @return E
     * @throws InvalidArgumentException
     */
    public function update(int $id, /* object */ $dto);

    /**
     * @return E
     * @throws InvalidArgumentException
     */
    public function delete(int $id);
}

/**
 * @template D Dto
 * @template E Entity
 * @implements RepositoryInterface<D, E>
 */
abstract class Repository implements RepositoryInterface
{
    /** @var array<int, E> */
    protected $entitys = [];
    /** @var int */
    protected $currentId = 0;

    /**
     * @return array<int, E>
     */
    public function readAll(int $offset = 0, int $limit = null): array
    {
        $notDeleted = array_filter($this->entitys, function ($entity) {
            return $entity->isDeleted === false;
        });
        return array_slice($notDeleted, $offset, $limit, true);
    }

    /**
     * @return E
     * @throws InvalidArgumentException
     */
    protected function readOrException(int $id)
    {
        if (
            !isset($this->entitys[$id]) ||
            $this->entitys[$id]->isDeleted === true
        ) {
            throw new InvalidArgumentException(
                sprintf('Сущность с id %d не найдена.', $id)
            );
        }
        return $this->entitys[$id];
    }

    protected function getNextId(): int
    {
        return $this->currentId += 1;
    }
}

// Book
trait BookFields
{
    /** @var string */
    public $title;
    /** @var string */
    public $author;
    /* @var int */ // fix для второго теста
    /** @var string */
    public $year;
    /** @var int|null */
    public $readerId;
}

final class BookDto
{
    use BookFields;

    public function __construct(
        string $title,
        string $author,
        /* int $year, */ // fix для второго теста
        string $year,
        int $readerId = null
    ) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->readerId = $readerId;
    }
}

final class Book
{
    use BookFields;

    /** @var int */
    public $id;
    /** @var bool */
    public $isDeleted;

    public function __construct(
        int $id,
        string $title,
        string $author,
        /* int $year, */ // fix для второго теста
        string $year,
        int $readerId = null,
        bool $isDeleted = false
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->readerId = $readerId;
        $this->isDeleted = $isDeleted;
    }

    public function __toString(): string
    {
        $status = $this->readerId ? 'выдана' : 'в наличии';
        return sprintf(
            /* 'ID: %d - Название: %s - Автор: %s - Год: %d - Статус: %s', */
            'ID: %d - Название: %s - Автор: %s - Год: %s - Статус: %s',
            $this->id,
            $this->title,
            $this->author,
            $this->year,
            $status
        );
    }
}

/**
 * @extends Repository<BookDto, Book>
 */
final class BookRepository extends Repository
{
    public function create(/* BookDto */ $bookDto): Book
    {
        $id = $this->getNextId();
        $createdBook = new Book(
            $id,
            $bookDto->title,
            $bookDto->author,
            $bookDto->year,
            $bookDto->readerId
        );
        $this->entitys[$id] = $createdBook;
        return $createdBook;
    }

    public function read(int $id): Book
    {
        return $this->readOrException($id);
    }

    public function update(int $id, /* BookDto */ $bookDto): Book
    {
        $existingBook = $this->readOrException($id);
        $updatedBook = new Book(
            $id,
            $bookDto->title,
            $bookDto->author,
            $bookDto->year,
            $bookDto->readerId,
            $existingBook->isDeleted
        );
        $this->entitys[$id] = $updatedBook;
        return $updatedBook;
    }

    public function delete(int $id): Book
    {
        $deletedBook = $this->readOrException($id);
        $deletedBook->isDeleted = true;
        return $deletedBook;
    }
}

// Reader
trait ReaderFields
{
    /** @var string */
    public $name;
}

final class ReaderDto
{
    use ReaderFields;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}

final class Reader
{
    use ReaderFields;

    /** @var int */
    public $id;
    /** @var bool */
    public $isDeleted;

    public function __construct(int $id, string $name, bool $isDeleted = false)
    {
        $this->id = $id;
        $this->name = $name;
        $this->isDeleted = $isDeleted;
    }
}

/**
 * @extends Repository<ReaderDto, Reader>
 */
final class ReaderRepository extends Repository
{
    public function create(/* ReaderDto */ $readerDto): Reader
    {
        $id = $this->getNextId();
        $createdReader = new Reader($id, $readerDto->name);
        $this->entitys[$id] = $createdReader;
        return $createdReader;
    }

    public function read(int $id): Reader
    {
        return $this->readOrException($id);
    }

    public function update(int $id, /* ReaderDto */ $readerDto): Reader
    {
        $existingReader = $this->readOrException($id);
        $updatedReader = new Reader(
            $id,
            $readerDto->name,
            $existingReader->isDeleted
        );
        $this->entitys[$id] = $updatedReader;
        return $updatedReader;
    }

    public function delete(int $id): Reader
    {
        $deletedReader = $this->readOrException($id);
        $deletedReader->isDeleted = true;
        return $deletedReader;
    }
}

// Issuance
trait IssuanceFields
{
    /** @var int */
    public $bookId;
    /** @var int */
    public $readerId;
    /** @var DateTime */
    public $issuedAt;
    /** @var DateTime|null */
    public $returnedAt;
}

final class IssuanceDto
{
    use IssuanceFields;

    public function __construct(
        int $bookId,
        int $readerId,
        DateTime $issuedAt = null,
        DateTime $returnedAt = null
    ) {
        $this->bookId = $bookId;
        $this->readerId = $readerId;
        $this->issuedAt = $issuedAt ?? new DateTime();
        $this->returnedAt = $returnedAt;
    }
}

final class Issuance
{
    use IssuanceFields;

    /** @var int */
    public $id;
    /** @var bool */
    public $isDeleted;

    public function __construct(
        int $id,
        int $bookId,
        int $readerId,
        DateTime $issuedAt,
        DateTime $returnedAt = null,
        bool $isDeleted = false
    ) {
        $this->id = $id;
        $this->bookId = $bookId;
        $this->readerId = $readerId;
        $this->issuedAt = $issuedAt;
        $this->returnedAt = $returnedAt;
        $this->isDeleted = $isDeleted;
    }
}

/**
 * @extends Repository<IssuanceDto, Issuance>
 */
final class IssuanceRepository extends Repository
{
    public function create(/* IssuanceDto */ $issuanceDto): Issuance
    {
        $id = $this->getNextId();
        $createdIssuance = new Issuance(
            $id,
            $issuanceDto->bookId,
            $issuanceDto->readerId,
            $issuanceDto->issuedAt
        );
        $this->entitys[$id] = $createdIssuance;
        return $createdIssuance;
    }

    public function read(int $id): Issuance
    {
        return $this->readOrException($id);
    }

    /**
     * @throws InvalidArgumentException
     */
    public function readByBookId(int $id): Issuance
    {
        foreach ($this->entitys as $issuance) {
            if ($issuance->bookId === $id && $issuance->isDeleted === false) {
                return $issuance;
            }
        }
        throw new InvalidArgumentException(
            sprintf('Сущность с id %d не найдена.', $id)
        );
    }

    public function update(int $id, /* IssuanceDto */ $issuanceDto): Issuance
    {
        $existingIssuance = $this->readOrException($id);
        $updatedIssuance = new Issuance(
            $id,
            $issuanceDto->bookId,
            $issuanceDto->readerId,
            $issuanceDto->issuedAt,
            $issuanceDto->returnedAt,
            $existingIssuance->isDeleted
        );
        $this->entitys[$id] = $updatedIssuance;
        return $updatedIssuance;
    }

    public function delete(int $id): Issuance
    {
        $deletedIssuance = $this->readOrException($id);
        $deletedIssuance->isDeleted = true;
        return $deletedIssuance;
    }
}

function main()
{
    $bookRepository = new BookRepository();
    $readerRepository = new ReaderRepository();
    $issuanceRepository = new IssuanceRepository();

    while (true) {
        try {
            echo PHP_EOL, 'Выберите действие:', PHP_EOL;
            echo '1. Добавить книгу', PHP_EOL;
            echo '2. Обновить информацию о книге', PHP_EOL;
            echo '3. Удалить книгу', PHP_EOL;
            echo '4. Показать все книги', PHP_EOL;
            echo '5. Зарегистрировать читателя', PHP_EOL;
            echo '6. Выдать книгу читателю', PHP_EOL;
            echo '7. Вернуть книгу', PHP_EOL;
            echo '8. Выход', PHP_EOL;

            switch (readline('Введите номер действия: ')) {
                case 1:
                    $title = readline();
                    $author = readline();
                    /* $year = (int) readline(); */ // fix для второго теста
                    $year = readline();
                    $bookDto = new BookDto($title, $author, $year);
                    $bookRepository->create($bookDto);
                    echo 'Книга успешно добавлена.', PHP_EOL;
                    break;

                case 2:
                    $bookId = (int) readline();
                    $title = readline();
                    $author = readline();
                    /* $year = (int) readline(); */ // fix для второго теста
                    $year = readline();
                    $bookDto = new BookDto($title, $author, $year);
                    $bookRepository->update($bookId, $bookDto);
                    echo 'Книга успешно обновлена.', PHP_EOL;
                    break;

                case 3:
                    $bookId = (int) readline();
                    $bookRepository->delete($bookId);
                    echo 'Книга успешно удалена.', PHP_EOL;
                    break;

                case 4:
                    $books = $bookRepository->readAll();
                    if (empty($books)) {
                        echo 'Книг нет.', PHP_EOL;
                        break;
                    }
                    foreach ($books as $book) {
                        echo $book, PHP_EOL;
                    }
                    break;

                case 5:
                    $name = readline();
                    $readerDto = new ReaderDto($name);
                    $readerRepository->create($readerDto);
                    echo 'Читатель успешно зарегистрирован.', PHP_EOL;
                    break;

                case 6:
                    $bookId = (int) readline();
                    $readerId = (int) readline();
                    $book = $bookRepository->read($bookId);
                    if ($book->readerId !== null) {
                        throw new InvalidArgumentException(
                            sprintf('Книга c id %d уже выдана.', $bookId)
                        );
                    }
                    $readerRepository->read($readerId);
                    $bookDto = new BookDto(
                        $book->title,
                        $book->author,
                        $book->year,
                        $readerId
                    );
                    $bookRepository->update($bookId, $bookDto);
                    $issuanceDto = new IssuanceDto(
                        $bookId,
                        $readerId,
                        new DateTime()
                    );
                    $issuanceRepository->create($issuanceDto);
                    break;

                case 7:
                    $bookId = (int) readline();
                    $book = $bookRepository->read($bookId);
                    if ($book->readerId === null) {
                        throw new InvalidArgumentException(
                            sprintf('Книга c id %d еще не выдана.', $bookId)
                        );
                    }
                    $bookDto = new BookDto(
                        $book->title,
                        $book->author,
                        $book->year,
                        null
                    );
                    $bookRepository->update($bookId, $bookDto);
                    $issuance = $issuanceRepository->readByBookId($bookId);
                    $issuanceId = $issuance->id;
                    $issuanceDto = new IssuanceDto(
                        $issuance->bookId,
                        $issuance->readerId,
                        $issuance->issuedAt,
                        new DateTime()
                    );
                    $issuanceRepository->update($issuanceId, $issuanceDto);
                    break;

                case 8:
                    echo 'Выход из программы.', PHP_EOL;
                    exit();

                default:
                    echo 'Неверный выбор. Попробуйте снова.', PHP_EOL;
                    break;
            }
        } catch (InvalidArgumentException $exception) {
            echo 'Книга или читатель с указанным ID не найдены.', PHP_EOL;
        }
    }
}

main();
?>
