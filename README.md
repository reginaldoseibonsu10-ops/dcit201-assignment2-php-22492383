# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Reginald Fiifi Osei-Bonsu
 **Student ID:** 22492383
  **Repository:** https://github.com/reginaldoseibonsu10-ops/dcit201-assignment2-php-22492383

Requires PHP 8.1 or higher.

## Question 1: Encapsulation

Run:

```bash
cd q1-encapsulation
php index.php
```

Output:

```text
Record: 12345678, Ama Mensah
Average with no scores: 0

DCIT 201, 85: added
MATH 223, 72.5: added
DCIT 203, 64: added
DCIT 207, 120: rejected
DCIT 201 again: rejected
dcit211: rejected

Score for DCIT 201: 85
Courses: 3
Average: 73.83
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for DCIT 203: C
Grade for CBAS 210: N/A

Empty name: Name cannot be empty.
Bad ID: Student ID must be exactly 8 digits.
Private access: Cannot access private property StudentRecord::$scores
Readonly change: Cannot modify readonly property StudentRecord::$studentId
```

private and readonly do different jobs. private decides who can touch a property: only the class itself. readonly means that once a value is set, it can't be changed.

$studentId is public so we can see it, but readonly so nobody can change it. $scores is private because new scores still get added, and they must go through addScore() so each one is checked first.

## Question 2: Inheritance

Run:

```bash
cd q2-inheritance
php index.php
```

Output:

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2026-01-15
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2,000.00 | Warranty: 24 months | Storage: 128GB
Rice expired? No
Milk expired? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1,800.00 | Warranty: 24 months | Storage: 128GB
New phone price: 1,800.00
Phone SKU: PH-001
SmartPhone instanceof Product? Yes
Parent of SmartPhone is ElectronicItem
Parent of ElectronicItem is Product
```

SmartPhone can use $this->name because name is protected, which means child classes can use it too. It can't use $this->sku because sku is private, so only Product can use it directly.

Overriding `getSku()` in `FoodItem` gives:

 php index.php
PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\Captain\dcit201-assignment2-php-22492383\q2-inheritance\FoodItem.php on line 24
Stack trace:
#0 C:\Users\Captain\dcit201-assignment2-php-22492383\q2-inheritance\index.php(6): require_once()
#1 {main}

Fatal error: Cannot override final method Product::getSku() in C:\Users\Captain\dcit201-assignment2-php-22492383\q2-inheritance\FoodItem.php on line 24
Stack trace:
#0 C:\Users\Captain\dcit201-assignment2-php-22492383\q2-inheritance\index.php(6): require_once()
#1 {main}

I got this error because getSku() is marked final in Product. That means child classes can use it but can't write their own version.

## Question 3: Polymorphism

Run:

```bash
cd q3-polymorphism
php index.php
```

Output:

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```

checkout() doesn't need to know which payment type it has. It just asks for the name and the fee, and each object answers in its own way. That's why the results differ although the function stays the same.

To add a gift voucher, I'd make a new GiftVoucher class that implements PaymentMethod. I wouldn't need to change checkout() or the other payment classes.

## Question 4: Abstraction

Run:

```bash
cd q4-abstraction
php index.php
```

Output:

```text
Student ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Owusu,64
Records: 3. Generated on 2026-12-28

Saved to: output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Owusu | 64 |

Records: 3. Generated on 2026-12-28

Saved to: output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

export() is final so every report is built in the same order: header, rows, then footer. formatHeader() and formatRow() are abstract because CSV and Markdown each write them differently.

The interface is like a promise of what every exporter can do. The abstract class holds the code the exporters share. The trait is a small reusable piece that adds the date stamp.

## Use of AI

I used an AI tool (Claude) to help correct me with little mistakes i made in my code. 