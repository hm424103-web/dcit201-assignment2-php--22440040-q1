STUDENT NAME : HARUNA MOHAMMED
STUDENT ID  : 22440040
REPSITORY LINK : https://github.com/hm424103-web/dcit201-assignment2-php--22440040-q1
<?php
/*
STUDENT NAME : HARUNA MOHAMMED
STUDENT ID : 22440040
Q1 ENCAPSULATION


*/ 
declare(strict_types=1);

class StudentRecord
{
	/** @var array<string, float> */
	private array $scores = [];

	public function __construct(
		public readonly string $studentId,
		private string $name
	) {
		if (preg_match('/^\d{8}$/', $studentId) !== 1) {
			throw new InvalidArgumentException('Student ID must contain exactly 8 digits.');
		}

		$this->setName($name);
	}

	public function setName(string $name): void
	{
		$name = trim($name);

		if ($name === '') {
			throw new InvalidArgumentException('Student name cannot be empty.');
		}

		$this->name = $name;
	}

	public function getName(): string
	{
		return $this->name;
	}

	public function addScore(string $courseCode, float $score): bool
	{
		if (preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1
			|| $score < 0
			|| $score > 100
			|| array_key_exists($courseCode, $this->scores)
		) {
			return false;
		}

		$this->scores[$courseCode] = $score;

		return true;
	}

	public function getScore(string $courseCode): ?float
	{
		return $this->scores[$courseCode] ?? null;
	}

	public function getCourseCount(): int
	{
		return count($this->scores);
	}

	public function getAverage(): float
	{
		if ($this->scores === []) {
			return 0.0;
		}

		return round(array_sum($this->scores) / count($this->scores), 2);
	}

	public function getGrade(string $courseCode): string
	{
		$score = $this->getScore($courseCode);

		if ($score === null) {
			return 'N/A';
		}

		return match (true) {
			$score >= 80 => 'A',
			$score >= 75 => 'B+',
			$score >= 70 => 'B',
			$score >= 65 => 'C+',
			$score >= 60 => 'C',
			$score >= 55 => 'D+',
			$score >= 50 => 'D',
			$score >= 45 => 'E',
			default => 'F',
		};
	}
}
Q2 INHERITANCE

  <?php
/*
SITUDENT NAME : HARUNA MOHAMMED
STUDENT ID : 22440040
Q2 INHERITANCE




*/ 
declare(strict_types=1);

class Product
{
	public function __construct(
		protected string $name,
		protected float $price,
		private string $sku
	) {
	}

	final public function getSku(): string
	{
		return $this->sku;
	}

	final public function getPrice(): float
	{
		return $this->price;
	}

	public function getSummary(): string
	{
		return sprintf('%s (%s) - GHS %s', $this->name, $this->sku, number_format($this->price, 2, '.', ','));
	}

	public function applyDiscount(float $percent): void
	{
		if ($percent < 0 || $percent > 100) {
			throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
		}

		$this->price *= 1 - ($percent / 100);
	}
}

class FoodItem extends Product
{
	public function __construct(
		string $name,
		float $price,
		string $sku,
		protected string $expiryDate
	) {
		self::assertDate($expiryDate);
		parent::__construct($name, $price, $sku);
	}

	public function isExpired(string $today): bool
	{
		self::assertDate($today);
		return $this->expiryDate < $today;
	}

	public function getSummary(): string
	{
		return parent::getSummary() . ' - Expires: ' . $this->expiryDate;
	}

	private static function assertDate(string $date): void
	{
		$parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
		$errors = DateTimeImmutable::getLastErrors();

		if ($parsed === false
			|| $parsed->format('Y-m-d') !== $date
			|| ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
			throw new InvalidArgumentException('Date must be a valid date in Y-m-d format.');
		}
	}
}

class ElectronicItem extends Product
{
	public function __construct(
		string $name,
		float $price,
		string $sku,
		protected int $warrantyMonths
	) {
		if ($warrantyMonths < 0) {
			throw new InvalidArgumentException('Warranty months cannot be negative.');
		}

		parent::__construct($name, $price, $sku);
	}

	public function getSummary(): string
	{
		$unit = $this->warrantyMonths === 1 ? 'month' : 'months';
		return parent::getSummary() . sprintf(' - Warranty: %d %s', $this->warrantyMonths, $unit);
	}
}

class SmartPhone extends ElectronicItem
{
	public function __construct(
		string $name,
		float $price,
		string $sku,
		int $warrantyMonths,
		protected int $storageGb
	) {
		if ($storageGb <= 0) {
			throw new InvalidArgumentException('Storage size must be greater than zero.');
		}

		parent::__construct($name, $price, $sku, $warrantyMonths);
	}

	public function getSummary(): string
	{
		return parent::getSummary() . sprintf(' - Storage: %d GB', $this->storageGb);
	}
}
Q3 POLYMORPHISM

  <?php
/*
STUDENT NAME : HARUNA MOHAMMED      
SUDENT ID : 22440040
Q3 POLYMORPHISM


*/ 
declare(strict_types=1);

enum Network: string
{
	case MTN = 'MTN';
	case Telecel = 'Telecel';
	case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
	public function getName(): string;

	public function getFee(float $amount): float;
}

final class MobileMoney implements PaymentMethod
{
	public function __construct(
		private readonly Network $network,
		private readonly string $phone
	) {
		if (preg_match('/^0[0-9]{9}$/', $phone) !== 1) {
			throw new InvalidArgumentException('Phone number must be 10 digits and start with 0.');
		}
	}

	public function getName(): string
	{
		return sprintf('Mobile Money (%s, ****%s)', $this->network->value, substr($this->phone, -4));
	}

	public function getFee(float $amount): float
	{
		return $amount * 0.01;
	}
}

final class CardPayment implements PaymentMethod
{
	public function __construct(private readonly string $cardNumber)
	{
	}

	public function getName(): string
	{
		return sprintf('Card (ending %s)', substr($this->cardNumber, -4));
	}

	public function getFee(float $amount): float
	{
		return $amount * 0.025;
	}
}

final class CashPayment implements PaymentMethod
{
	public function getName(): string
	{
		return 'Cash';
	}

	public function getFee(float $amount): float
	{
		return 0.0;
	}
}

final class BankTransfer implements PaymentMethod
{
	public function __construct(private readonly string $bankName)
	{
	}

	public function getName(): string
	{
		return sprintf('Bank Transfer (%s)', $this->bankName);
	}

	public function getFee(float $amount): float
	{
		return 3.50;
	}
}

function checkout(PaymentMethod $method, float $amount): string
{
	$fee = $method->getFee($amount);
	$total = $amount + $fee;

	return sprintf(
		'Amount: GHS %s | Method: %s | Fee: GHS %s | Total: GHS %s',
		number_format($amount, 2, '.', ','),
		$method->getName(),
		number_format($fee, 2, '.', ','),
		number_format($total, 2, '.', ',')
	);
}


Q4 ABSTRACTION

  <?php
/*

STUDENT NAME : HARUNA MOHAMMED  
STUDENT ID : 22440040   
Q4 ABSTRACTION

*/ 
declare(strict_types=1);

interface Exportable
{
	public function export(array $rows): string;

	public function getFileExtension(): string;
}

trait Timestampable
{
	public function stamp(string $date): string
	{
		return 'Generated on ' . $date;
	}
}

abstract class ReportExporter implements Exportable
{
	use Timestampable;

	public function __construct(
		protected readonly string $title,
		protected readonly string $date
	) {
	}

	abstract protected function formatHeader(array $columns): string;

	abstract protected function formatRow(array $row): string;

	protected function formatFooter(int $count): string
	{
		return sprintf('Records: %d | %s', $count, $this->stamp($this->date));
	}

	final public function export(array $rows): string
	{
		$columns = $rows === [] ? [] : array_keys($rows[0]);
		$lines = [$this->formatHeader($columns)];

		foreach ($rows as $row) {
			$values = array_map(
				static fn (string|int $column): mixed => $row[$column] ?? '',
				$columns
			);
			$lines[] = $this->formatRow($values);
		}

		$lines[] = $this->formatFooter(count($rows));

		return implode("\n", $lines);
	}
}

final class CsvExporter extends ReportExporter
{
	protected function formatHeader(array $columns): string
	{
		return $this->formatCsvLine($columns);
	}

	protected function formatRow(array $row): string
	{
		return $this->formatCsvLine($row);
	}

	protected function formatFooter(int $count): string
	{
		return $this->formatCsvLine([
			'Records: ' . $count,
			$this->stamp($this->date),
		]);
	}

	public function getFileExtension(): string
	{
		return 'csv';
	}

	/** @param array<int, mixed> $values */
	private function formatCsvLine(array $values): string
	{
		$escapedValues = array_map(static function (mixed $value): string {
			$text = (string) $value;

			if (strpbrk($text, ",\"\r\n") !== false) {
				$text = '"' . str_replace('"', '""', $text) . '"';
			}

			return $text;
		}, $values);

		return implode(',', $escapedValues);
	}
}

final class MarkdownExporter extends ReportExporter
{
	protected function formatHeader(array $columns): string
	{
		$header = '| ' . implode(' | ', array_map($this->escapeCell(...), $columns)) . ' |';
		$separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

		return '# ' . $this->title . "\n\n" . $header . "\n" . $separator;
	}

	protected function formatRow(array $row): string
	{
		$cells = array_map($this->escapeCell(...), $row);

		return '| ' . implode(' | ', $cells) . ' |';
	}

	protected function formatFooter(int $count): string
	{
		return '*Records: ' . $count . ' — ' . $this->stamp($this->date) . '*';
	}

	public function getFileExtension(): string
	{
		return 'md';
	}

	private function escapeCell(mixed $value): string
	{
		return str_replace(["\r\n", "\r", "\n", '|'], [' ', ' ', ' ', '\\|'], (string) $value);
	}
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
	$basename = basename(trim($basename));
	if ($basename === '' || $basename === '.' || $basename === '..') {
		throw new InvalidArgumentException('Report basename must not be empty.');
	}

	$extension = $e->getFileExtension();
	if (preg_match('/^[a-zA-Z0-9]+$/', $extension) !== 1) {
		throw new InvalidArgumentException('File extension must contain only letters and numbers.');
	}

	$outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';
	if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
		throw new RuntimeException('Unable to create the output directory.');
	}

	$relativePath = 'output/' . $basename . '.' . $extension;
	$absolutePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
	if (file_put_contents($absolutePath, $e->export($rows)) === false) {
		throw new RuntimeException('Unable to save the exported report.');
	}

	return $relativePath;
}

