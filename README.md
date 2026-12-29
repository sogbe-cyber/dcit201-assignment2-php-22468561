# DCIT 201 - Assignment 2

Name: Sogbe Christopher
Student ID: 22468561
Repository: https://github.com/sogbe-cyber/dcit201-assignment2-php-22468561

## How to run
Open a terminal in the project folder.

- Question 1: `php q1-encapsulation/index.php`
- Question 2: `php q2-inheritance/index.php`
- Question 3: `php q3-polymorphism/index.php`
- Question 4: `cd q4-abstraction` then `php index.php`

## Question 1
Output:

```
Student: Sogbe Christopher (22468561)
Average with no scores: 0
bool(true)
bool(true)
bool(true)
Score above 100: bool(false)
Duplicate course: bool(false)
Bad course code: bool(false)
Score for DCIT 201: 85
Courses: 3
Average: 73.83
DCIT 201 grade: A
MATH 121 grade: B
STAT 111 grade: N/A
Error: Name cannot be empty
Error: Student ID must be exactly 8 digits
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
```

Answer:

private means only code inside the class can use the property. readonly means it can be set once and then never changed. $studentId is public readonly so anyone can read it but nobody can change it. $scores is private so scores can only be added through addScore(), which checks them first.
## Question 2
Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50 - Expires: 2026-11-15
LED Television (EL-001) - GHS 3,200.00 - Warranty: 24 months
Galaxy Phone (SP-001) - GHS 2,500.00 - Warranty: 12 months - Storage: 128GB
Rice expired: bool(false)
Milk expired: bool(true)
After 10% discount: Galaxy Phone (SP-001) - GHS 2,250.00 - Warranty: 12 months - Storage: 128GB
Phone is a Product: bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

Answer:

SmartPhone can use $this->name because name is protected, so child classes can use it. It cannot use $this->sku because sku is private to Product. I got the error because getSku() is final, so FoodItem is not allowed to override it.

getSku() error:

```
Fatal error: Cannot override final method Product::getSku() in C:\Users\ELITEBOOK\dcit201-assignment2-php-22468561\q2-inheritance\FoodItem.php on line 31
```

## Question 3
Output:

```
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
Error: Phone number must be 10 digits starting with 0
```

Answer:

checkout() only calls getName() and getFee(). Each payment class has its own version of these, so the result depends on the object passed in. To add a gift voucher, I would create a GiftVoucher class that implements PaymentMethod. I would not change checkout() or the other classes.

## Question 4
Output:

```
student_id,name,score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,64

Records: 3 - Generated on 2026-12-28

# Lab Scores

| student_id | name | score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

Records: 3 - Generated on 2026-12-28

Saved: output/lab-scores.csv
Saved: output/lab-scores.md
Error: Cannot instantiate abstract class ReportExporter
```

Answer:

export() is final so every report follows the same steps: header, rows, footer. formatHeader() and formatRow() are abstract because CSV and Markdown format them differently. The interface says what an exporter must do, the abstract class holds the shared steps, and the trait provides reusable code for the date stamp.

## AI use
I made claud assisted me, an AI tool, and guided me step by step to set up, run and upload it. I wrote the code into VS Code and ran it myself.