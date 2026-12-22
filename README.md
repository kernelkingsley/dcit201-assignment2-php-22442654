# DCIT 201 Assignment 2: OOP Principles in PHP

Name: Kingsley Mawuli Torkuebu
Student ID: 22442654
Repository: https://github.com/kernelkingsley/dcit201-assignment2-php-22442654

Every question lives in its own folder and runs from inside that folder with `php index.php`. The programs were written for PHP 8.3 and need at least 8.1, because they use readonly properties and enums.

## Question 1: Encapsulation (Student Academic Record)

How to run:

```
cd q1-encapsulation
php index.php
```

Output:

```
DCIT 201, 85: added
DCIT 203, 72.5: added
MATH 223, 64: added
UGRC 210, 120: rejected
DCIT 201 again: rejected
dcit201, 50: rejected
Courses: 3
Average: 73.83
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: C
STAT 111 grade: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

Answer: `private` and `readonly` guard against different things. `private` decides who may touch a property, which here means only code written inside StudentRecord. `readonly` decides when it may change: the property takes one value while the object is being built, and every later write throws an Error, even a write from inside the class.

`$studentId` is public because there is nothing to protect once it cannot change. Anyone can read it, no getter needed, and the last test shows that writing to it fails. `$scores` has to grow as courses are added, so it cannot be readonly. Leaving it public would let any code drop in a score of 400 or overwrite a course, so it stays private and the only way in is `addScore()`, which checks the course code, the range and duplicates first.

## Question 2: Inheritance (Campus Shop Products)

How to run:

```
cd q2-inheritance
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-15
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2026-12-01
USB-C Charger (EL-010) - GHS 85.00 | Warranty: 12 months
Tecno Spark 20 (EL-101) - GHS 3500.00 | Warranty: 24 months | Storage: 128GB

Rice expired on 2026-12-22? no
Milk expired on 2026-12-22? yes

Applying a 10% discount to the phone
Tecno Spark 20 (EL-101) - GHS 3150.00 | Warranty: 24 months | Storage: 128GB

Phone is a Product? yes
Phone is an ElectronicItem? yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Caught: Discount must be between 0 and 100
```

Answer: SmartPhone reaches Product through ElectronicItem, so it inherits everything that is `protected` or `public`. `$name` is protected, which means child classes can use it, and `$this->name` works. `$sku` is private to Product, so the property is invisible from SmartPhone. Writing `$this->sku` there would not read the real value. PHP would treat it as a brand new, empty property on the child object. The only proper route is the public `getSku()`.

Then I added a second `getSku()` to FoodItem and ran the script again. PHP stopped with this:

```
PHP Fatal error:  Cannot override final method Product::getSku() in q2-inheritance/FoodItem.php on line 36
```

`getSku()` is marked `final` in Product, and `final` means no subclass may replace the method. PHP refuses at load time, before any line of index.php runs. The reason for it here is that a SKU is how the shop tracks stock, so every product type should report it the same way.

Note: `getSummary()` is the one method of the three that is not final, because FoodItem, ElectronicItem and SmartPhone each need to extend it. `applyDiscount()` is written only in Product. The subclasses never mention it, and the phone still gets its 10% off.

## Question 3: Polymorphism (Checkout Payment Methods)

How to run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 6467 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

Answer: `checkout()` only knows that it was handed something that implements PaymentMethod. When it calls `$method->getFee($amount)`, PHP looks at the actual object in hand and runs that class's own version of the method. So a MobileMoney object gives 1%, a CardPayment gives 2.5%, CashPayment gives zero and BankTransfer gives the flat 3.50. The function body stays the same for all four. It has no `if`, `switch` or `instanceof` in it.

For a gift voucher I would write one new class, GiftVoucher, that implements PaymentMethod with its own `getName()` and `getFee()`. Then I would add one GiftVoucher object to the array in index.php. I would not touch `checkout()`, the interface, or any of the four existing classes, since the type hint already accepts anything that follows the interface.

## Question 4: Abstraction (Report Exporters)

How to run:

```
cd q4-abstraction
php index.php
```

Output:

```
--- CSV ---
id,name,lab1,lab2
22442654,Kingsley Torkuebu,85,78
22441100,Ama Mensah,72,90
22449876,"Boateng, Kofi",64,58
Records: 3 | Generated on 2026-12-22

--- Markdown ---
# DCIT 201 Lab Scores

| id | name | lab1 | lab2 |
| --- | --- | --- | --- |
| 22442654 | Kingsley Torkuebu | 85 | 78 |
| 22441100 | Ama Mensah | 72 | 90 |
| 22449876 | Boateng, Kofi | 64 | 58 |

Records: 3 | Generated on 2026-12-22

Saved: output/lab-scores.csv
Saved: output/lab-scores.md
Caught: Cannot instantiate abstract class ReportExporter
```

The two saved files are in `q4-abstraction/output/` (`lab-scores.csv` and `lab-scores.md`).

Answer: `export()` is final because the order of the job (header, then rows, then footer) is the one thing that has to be identical for every exporter. If a subclass could override it, someone could skip the footer or print rows before the header, and the reports would stop matching each other. `formatHeader()` and `formatRow()` are abstract for the opposite reason. Only the subclass knows what a header or a row looks like in its format, and ReportExporter has no sensible default, so PHP makes every subclass write them.

The three tools do different jobs here. The interface, Exportable, is the promise that `saveReport()` relies on. It accepts any Exportable and does not care how the text is produced. The abstract class, ReportExporter, holds the shared skeleton and leaves gaps for the subclasses to fill, and it cannot be created on its own (the last test shows the error). The trait, Timestampable, is a small block of ready-made code, `stamp()`, that gets copied into the class that uses it. It sits outside the inheritance line, and a class can use several traits while it can extend only one parent.

## AI use

Yes, I used an AI tool. Claude wrote the PHP classes, the index.php test scripts and the first draft of this README, and I used it to explain how the code works. I ran each question myself, read through the code and kept the output pasted above.
