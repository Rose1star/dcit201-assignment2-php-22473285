# dcit201-assignment2-php-22473285
## Adzika Rose Afi - 22473285
link to repository: https://github.com/Rose1star/dcit201-assignment2-php-22473285

## ENCAPSULATION   -   Student Academic Record
## How to Run
1. Created StudentRecord with a public readonly student ID and a private name, using constructor property promotion.
2. Made the constructor reject an ID that isn't exactly 8 digits.
3. Stored the scores in a private array, with the course code as the key.
4. Wrote setName() to trim the name and reject an empty one, and getName() to read it.
5. Wrote addScore() to reject a score outside 0 to 100, a duplicate course or a wrongly formatted code, and otherwise save the score.
6. Added getScore(), getCourseCount() and getAverage(), which rounds to 2 decimal places and returns 0 when there are no scores.
7. Wrote getGrade() using match, returning N/A for a course that hasn't been added.


## OUTPUT
PS C:\dcit201-assignment2-php-22473285\q1-encapsulation> php index.php
Student ID: 22473285
Student Name: Adzika Rose Afi
bool(true)
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Average: 80.25 DCIT 201: A
Average: 80.25 DCIT 203: A
Average: 80.25 STAT 221: B+
Average: 80.25 MATH 223: B+
Error: Name is empty.


## Answers to the "In your README" part.
"private" private limits who can access a property (only the class).
"readonly" limits changing it (it's set once).

$studentId is public readonly so anyone can read it but nobody can change it. $scores is private because it must change, but only through addScore(), which validates each entry.



## Q2. INHERITANCE   -   CAMPUS SHOP PRODUCTS
## How to Run
1. Created Product class with protected properties and a private property. A final functions with their return type. Added a void function.

2. Created a FoodItem that inherits Product and adds expiry date, and returns a boolean for isExpired.

3. Created an ElectronicItem class that inherits Product and adds a protected property: warrantyMonths.

4. Created a SmartPhone class that inherits Product and adds storage size.


## OUTPUT
PS C:\dcit201-assignment2-php-22473285\q2-inheritance> php index.php
Royal Aroma 25kg (EW-224) - GHS 230.00
After Discount: Royal Aroma 25kg (EW-224) - GHS 207.00
Chicken Brooth (FD-050) - GHS 25.00 | Expiry Date: 2030-12-28
bool(false)
Tomato Sauce (TS-007) - GHS 245.00 | Expiry Date: 2025-12-05
bool(true)
Tecno Carmon 15 (Spark 10) - GHS 23,000.00 | Warranty: 12 months | Storage: 85GB
Fujitsu LifeBook (EI-005) - GHS 35,000.00 | Warranty: 8 months
SmartPhone is an instance of Product
What is the direct parent of Smartphone?  ANS: ElectronicItem


## Answers to the "In your README" part.
1. $this->sku can not be used by SmartPhone class because, it has been declared final but $this.name can because it is public and this; can be overridden.

2. ### ERROR
PHP Fatal error:  Cannot override final method Product::getSku() in C:\dcit201-assignment2-php-22473285\q2-inheritance\FoodItem.php on line 23
Stack trace:
#0 {main}
getSku() is a  method with the final keyword, which means child classes(FoodItem) aren't allowed to redefine it.





## POLYMORPHISM   -   CHECKOUT PAYMENT METHODS
## How to Run
1. Created a backed enum Network with MTN, Telecel and AirtelTigo.

2. Created a PaymentMethod interface with getName() and getFee() methods.

3. Created a MobileMoney class that implements the interface, validates phone numbers and applies a 1% fee.

4. Created a CardPayment class that implements the interface and applies a 2.5% fee while displaying only the last four card digits.

5. Created a CashPayment class that implements the interface with no transaction fee.

6. Created a BankTransfer class that implements the interface with a fixed GHS 3.50 fee.

7. Created a checkout() function that calculates and returns the payment amount, method, fee and total using polymorphism.


## OUTPUT
PS C:\dcit201-assignment2-php-22473285\q3-polymorphism> php index.php
Method: Network(MTN) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Name ***3856 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method:  Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (absa Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total Fees GHS 10.50

Caught expected error: Phone number must be 10 digits.

## Answers to the "In your README" part.
1. This is because checkout() accepts any object that implements the PaymentMethod interface.

2. 
a. To support a gift voucher, I would create a GiftVoucher class that implements PaymentMethod 
b. write its getName() and getFee() methods, include its file
c. create a GiftVoucher object where payments are set up, such as in the array in index.php. 
d. I would not need to change checkout(), the interface or the other payment classes.





## ABSTRACTION   -   REPORT EXPORTERS
## How to Run

## OUTPUT
PS C:\dcit201-assignment2-php-22473285\q4-abstraction> php index.php
MARKDOWN EXPORT
# LAB SCORES

| Name | Lab1 | Lab2 | Lab3 |
| ---| ---| ---| --- |
| Kugbeadzor Richard |87 |78 |90 |
| Tey Princess |88 |90 |89 |
| Yoboh Danquah |89 |70 |87 |
| Joe Kelvins |90 |93 |95 |

4 records.
Generated on 2026-12-27
CSV EXPORT
Name,Lab1,Lab2,Lab3
Kugbeadzor Richard,87,78,90
Tey Princess,88,90,89
Yoboh Danquah,89,70,87
Joe Kelvins,90,93,95

4 records.
Generated on 2026-12-27
Saved: C:\dcit201-assignment2-php-22473285\q4-abstraction/output/lab_scores.csv
Saved: C:\dcit201-assignment2-php-22473285\q4-abstraction/output/lab_scores.md
Caught expected error: Cannot instantiate abstract class ReportExporter


## Answers to the "In your README" part.
1. export() is final because, it has the same order throughout; thus, it must not be overridden by any subclass since the format remains unchanged.

2. formatHeader() and formatRow() are abstract because they have different formats and since no common format can be written for both, they are abstract and export() calls them.

3. Interface(Exportable): Defines what every report exporter must provide.
   Abstract(ReportExporter): Provides the shared report-exporting process while leaving the formatting details to subclasses.
   Trait(Timestampable): Provides reusable timestamp functionality without requiring another inheritance relationship.

## How I Used AI.
To get understanding to difficult concepts and patterns using examples.
