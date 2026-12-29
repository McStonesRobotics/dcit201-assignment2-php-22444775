## DCIT 201 Assignment 2: Object-Oriented Programming in php
** Name: Noble Ekpe Thompson
** Student ID: 22444775
** GitHub Repository Link: https://github.com/McStonesRobotics/dcit201-assignment2-php-22444775

## QUESTION 1: ENCAPSULATION
HOW TO RUN:
1. Open the VS Code terminal and navigate to the question 1 folder: cd q1-encapsulation.
2. Compile the php files
3. Run the test program: php index.php

PROGRAM OUTPUT:
===== STUDENT ACADEMIC RECORD =====

Student ID: 22455689
Student Name: Tom McDonald

Adding valid scores:
bool(true)
bool(true)
bool(true)

Testing score above 100:
bool(false)

Testing duplicate course:
bool(false)

Testing invalid course code:
bool(false)

Course Count: 3
Average Score: 76.33

Student Grades:
DCIT 201: A
MATH 220: B+
DCIT 203: C+
MATH 223: N/A

Testing empty name:
Rejected: Student name cannot be empty.

Testing private scores:
Access denied: Cannot access private property StudentRecord::$scores

Testing readonly student ID:
Change rejected: Cannot modify readonly property StudentRecord::$studentId

Testing getScore():
DCIT 201 Score: 85

Testing name trimming:
Updated Name: Mabel Carpenter

Testing invalid student ID:
Rejected: Student ID must be exactly 8 digits.

Testing average with no scores:
Average: 0

===== END OF TEST =====

EXPLANATION
The private access modifier restricts access to a property or method within the class where it is declared. For example, $scores is private so that external code cannot directly access or modify a student's scores. Scores can only be added through the addScore() method, which validates the course code and score.

The readonly modifier allows a property to be read but prevents it from being reassigned after initialization. In this assignment, $studentId is public and readonly because the student ID should be visible but must not change after the student record is created.

The $scores property is private because scores must be protected from unauthorized modification. This demonstrates encapsulation by keeping data safe and controlling access through methods.


## QUESTION 2: INHERITANCE
HOW TO RUN:
1. Open the VS Code terminal and navigate to the question 2 folder: cd q2-inheritance.
2. Compile the php files
3. Run the test program: php index.php

PROGRAM OUTPUT
===== CAMPUS SHOP PRODUCTS =====

PRODUCT SUMMARIES:
Jasmine Rice 5kg (FD001) - GHS 120.00 | Expiry Date: 2026-12-20
Milo 500g (FD002) - GHS 65.00 | Expiry Date: 2027-06-15
HP Laptop (EL001) - GHS 4,500.00 | Warranty: 12 months
Samsung Galaxy (SP001) - GHS 3,000.00 | Warranty: 24 months | Storage: 256GB

EXPIRY CHECK:
Jasmine Rice expired: bool(true)
Milo expired: bool(false)

SMARTPHONE DISCOUNT:
Original price: GHS 3,000.00
Price after 10% discount: GHS 2,700.00
Updated summary:
Samsung Galaxy (SP001) - GHS 2,700.00 | Warranty: 24 months | Storage: 256GB

INHERITANCE CHECK:
Is SmartPhone a Product? bool(true)
Is SmartPhone an ElectronicItem? bool(true)
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

===== END OF TEST =====

EXPLANATION
Why SmartPhone can access $this->name but not $this->sku

The $name property is protected in the Product class. Protected properties can be accessed within the class and its child classes. Since SmartPhone inherits from ElectronicItem, which inherits from Product, it can access $this->name.

However, $sku is private in Product. Private properties can only be accessed directly inside the class where they are declared. Therefore, SmartPhone cannot directly access $this->sku. It must use the public getSku() method to retrieve the SKU.

Why getSku() cannot be overridden

The getSku() method in Product is declared as final. The final keyword prevents child classes from overriding the method.

When I attempted to override it in FoodItem, PHP produced an error similar to:
Fatal error: Cannot override final method Product::getSku() in C:\Users\McStone 002\Desktop\dcit201-assignment2-php-22444775\q2-inheritance\FoodItem.php on line 41
Stack trace:
#0 {main}

## QUESTION 3: POLYMORPHISM
HOW TO RUN:
1. Open the VS Code terminal and navigate to the question 3 folder: cd q3-polymorphism.
2. Compile the php files
3. Run the test program: php index.php

PROGRAM OUTPUT
===== ONLINE CHECKOUT SYSTEM =====

Payment Method: MTN Mobile Money (0244434567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
-----------------------------
Payment Method: Card Payment (**** 3456)
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
-----------------------------
Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
-----------------------------
Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
-----------------------------

Total Fees Collected: GHS 10.50

===== INVALID PHONE NUMBER TEST =====
Error caught: Phone number must be 10 digits and start with 0.

===== END OF TEST =====

EXPLANATION
This question demonstrates polymorphism using a PaymentMethod interface.

The interface defines two methods: getName() and getFee(). The four classes (MobileMoney, CardPayment, CashPayment, and BankTransfer) implement this interface.

The checkout() function accepts any object that implements PaymentMethod. It calls the object's getName() and getFee() methods to calculate and display the payment details.

Although the checkout() function remains the same, it produces different results because each payment object implements its own methods differently.

Adding a New Payment Method

To support a new payment type, such as a Gift Voucher, I would need to:

Create a new GiftVoucher class.

Make it implement the PaymentMethod interface.

Implement its own getName() and getFee() methods.

Add a Gift Voucher object to the payments array.

I would not need to change the existing checkout() function or modify the existing payment classes.

This demonstrates polymorphism because different objects can be processed through the same interface without changing the function.

Testing

The program was tested using GHS 200.00 for each payment method.

Mobile Money fee: GHS 2.00

Card Payment fee: GHS 5.00

Cash Payment fee: GHS 0.00

Bank Transfer fee: GHS 3.50

Total fees collected: GHS 10.50

An invalid mobile money number was also tested using try/catch, and the program successfully caught the InvalidArgumentException.

## QUESTION 4: ABSTRACTION
HOW TO RUN:
1. Open the VS Code terminal and navigate to the question 4 folder: cd q4-abstraction.
2. Compile the php files
3. Run the test program: php index.php

PROGRAM OUTPUT
===== CSV REPORT =====

Student,Student ID,PHP,Database
"Noble","22444775","85","90"
"Mac","22569633","78","82"
"Mawuli","22555691","92","88"

Total records: 3
Generated on 2026-12-28

===== MARKDOWN REPORT =====

#DCIT 201 Lab Scores

| Student | Student ID | PHP | Database |
| --- | --- | --- | --- |
| Noble | 22444775 | 85 | 90 |
| Mac | 22569633 | 78 | 82 |
| Mawuli | 22555691 | 92 | 88 |

Total records: 3
Generated on 2026-12-28

===== SAVING REPORTS =====
CSV saved to: output/student_report.csv
Markdown saved to: output/student_report.md

===== ABSTRACT CLASS TEST =====
Error caught: Cannot instantiate abstract class ReportExporter

===== END OF TEST =====

EXPLANATION
This question demonstrates abstraction using an interface, an abstract class and a trait.

1. Interface – Exportable

The Exportable interface defines two methods: export() and getFileExtension(). Any class implementing this interface must provide these methods.

2. Abstract Class – ReportExporter

The ReportExporter abstract class implements the Exportable interface and uses the Timestampable trait.

It contains the shared properties $title and $date, as well as the common export process.

The export() method is final because the steps involved in exporting a report should remain the same for every exporter. It builds the header, processes each row and adds the footer.

The methods formatHeader() and formatRow() are abstract because different exporters need different formatting. CSV uses comma-separated values, while Markdown uses headings and tables.

3. Trait – Timestampable

The Timestampable trait provides the reusable stamp() method. It returns the report generation date in the required format.

CSV and Markdown Exporters

The CsvExporter class formats reports using commas and has the .csv extension.

The MarkdownExporter class formats reports as Markdown headings and tables and has the .md extension.

Saving Reports

The saveReport() function accepts any object implementing Exportable. It creates the output folder if necessary, exports the report and saves it using the correct file extension.

Testing

The program was tested using three student records.

Both CSV and Markdown reports were generated and saved successfully in the output folder.

The program also uses try/catch to demonstrate that ReportExporter cannot be instantiated because it is an abstract class.