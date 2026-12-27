# dcit201-assignment2-php-22487735

**Full name:** Emmanuel Yeboah Agyei  
**Student ID:** 22487735  
**Public repository:** https://github.com/EmmanuelYeboahAgyei/dcit201-assignment2-php-22487735.git

## Run instructions

From the repository root, run:

```text
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1 output

```text
Student: Ama Mensah (22487735)
DCIT 201 added: yes
DCIT 202 added: yes
Score above 100 rejected: yes
Duplicate course rejected: yes
Bad course format rejected: yes
Average: 78.00
DCIT 201 grade: A
DCIT 202 grade: B
Empty name rejected: Name cannot be empty.
Private scores access rejected: Cannot access private property StudentRecord::$scores
Readonly studentId change rejected: Cannot modify readonly property StudentRecord::$studentId
```

## Question 1: private versus readonly

`private` controls visibility: only the declaring class can access the property. A private property may still change if the class provides a method that changes it. `readonly` controls reassignment: once initialized, its value cannot be changed (with PHP restrictions about initialization), although it can have a specified visibility. `$studentId` is public and readonly because callers need to read the identifier and it must remain fixed after construction. `$scores` is private because the score collection must be modified only through `addScore()` and read only through the supplied methods, so external code cannot bypass validation or corrupt the record.

## Question 2 output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2025-01-01
Milk (FD-002) - GHS 25.00 | Expiry: 2027-12-31
Laptop (EL-001) - GHS 3,500.00 | Warranty: 24 months
SmartPhone X (PH-001) - GHS 4,200.00 | Warranty: 12 months | Storage: 256GB
Expired rice (2026-12-27): yes
Fresh milk (2026-12-27): no
Phone after 10% discount: SmartPhone X (PH-001) - GHS 3,780.00 | Warranty: 12 months | Storage: 256GB
SmartPhone instanceof SmartPhone: yes
SmartPhone instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Grandparent of SmartPhone: Product
```

## Question 2: inheritance and visibility

`SmartPhone` can use `$this->name` because `name` is `protected` in `Product`, which permits access in the class and its descendants. It cannot use `$this->sku` because `sku` is `private` in `Product` and is therefore accessible only inside `Product`; descendants must use `getSku()`.

Attempting to override `getSku()` in `FoodItem`:

```php
class FoodItem extends Product
{
    public function getSku(): string
    {
        return 'override';
    }
}
```

Observed error:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

The method is final, so descendants cannot replace or change its behavior.

## Question 3 output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB) | Fee: GHS 3.50 | Total: GHS 203.50
Total of fees: GHS 10.50
Invalid mobile money number rejected: Mobile money phone must be 10 digits starting with 0.
```

## Question 3: polymorphism

`checkout()` is typed only to `PaymentMethod`. Each object supplied to it implements `getName()` and `getFee()`, and PHP dispatches those calls to the implementation belonging to the actual object. Thus the same checkout code produces a mobile-money, card, cash or bank-transfer result without class checks. To support a gift voucher, add a `GiftVoucher` class implementing `PaymentMethod` (and its constructor/state and fee/name behavior). `checkout()` does not need to change, and the caller may add a `GiftVoucher` object to the existing array or pass it directly.

## Question 4 output

```text
CSV:
Student ID,Name,Score
"22487735","Ama Mensah","82"
"22487736","Kojo Asare","74"
"22487737","Maya Ofori","91"
3 record(s) | Generated on 2026-12-27

Markdown:
# Lab Scores
| Student ID | Name | Score |
| --- | --- | --- |
| 22487735 | Ama Mensah | 82 |
| 22487736 | Kojo Asare | 74 |
| 22487737 | Maya Ofori | 91 |
3 record(s) | Generated on 2026-12-27
Saved CSV: C:\Users\emman\Desktop\php\q4-abstraction\output\lab-scores.csv
Saved Markdown: C:\Users\emman\Desktop\php\q4-abstraction\output\lab-scores.md
ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter
```

## Question 4: interface, abstract class and trait

`export()` is final so every exporter follows the same invariant sequence: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because those exact representations differ for CSV and Markdown, while the shared algorithm and footer remain in `ReportExporter`.

The `Exportable` interface defines the public exporter contract (`export()` and `getFileExtension()`). `ReportExporter` implements that contract and owns the shared export workflow and shared state/title/date behavior. `Timestampable` is reusable stamp functionality provided as a trait; trait methods are inserted into a class rather than forming an independent inheritance hierarchy.

## AI tool statement

AI tools were used to help implement, organize and verify this assignment. The user is responsible for reviewing all code, understanding every line, and confirming identity and repository details before submission.
