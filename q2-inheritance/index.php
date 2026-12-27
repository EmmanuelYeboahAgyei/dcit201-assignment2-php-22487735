<?php
declare(strict_types=1);

// Emmanuel Yeboah Agyei, 22487735, Question 2

class Product
{
    private string $sku;

    public function __construct(
        protected string $name,
        protected float $price,
        string $sku
    ) {
        $this->sku = $sku;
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
        return "{$this->name} ({$this->sku}) - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100.');
        }
        $this->price *= (1 - $percent / 100);
    }
}

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiryDate)) {
            throw new InvalidArgumentException('Expiry date must use Y-m-d format.');
        }
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expiry: ' . $this->expiryDate;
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
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2025-01-01');
$freshFood = new FoodItem('Milk', 25.0, 'FD-002', '2027-12-31');
$laptop = new ElectronicItem('Laptop', 3500.0, 'EL-001', 24);
$phone = new SmartPhone('SmartPhone X', 4200.0, 'PH-001', 12, 256);

foreach ([$expiredFood, $freshFood, $laptop, $phone] as $item) {
    echo $item->getSummary() . "\n";
}
echo 'Expired rice (2026-12-27): ' . ($expiredFood->isExpired('2026-12-27') ? 'yes' : 'no') . "\n";
echo 'Fresh milk (2026-12-27): ' . ($freshFood->isExpired('2026-12-27') ? 'yes' : 'no') . "\n";
$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . "\n";
echo 'SmartPhone instanceof SmartPhone: ' . ($phone instanceof SmartPhone ? 'yes' : 'no') . "\n";
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Grandparent of SmartPhone: ' . get_parent_class(get_parent_class($phone)) . "\n";
