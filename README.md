# DCIT 201 Assignment 2 — PHP OOP
**Name:** Priscilla Owusuwaa Nsiah  
**Student ID:** 22450985  
**Repository:** https://github.com/owusuwaap70-afk/dcit201-assignment2-php-22450985

## Question 1 — Encapsulation

**How to run:**
```bash
php q1-encapsulation/index.php
```

The `StudentRecord` class keeps `$scores` private so outside code cannot change course marks directly. `addScore()` checks the course code, the score range and duplicates before storing a mark. `$name` is private and changed through `setName()`, which trims and validates it.

**Private vs readonly:** `private` controls visibility, so code outside the class cannot access the property. `readonly` controls reassignment, so the property cannot be changed after it is set. `$studentId` is public readonly because it can safely be read but must stay fixed. `$scores` is private because every new score must pass validation.

**Output:**
```text
QUESTION 1: ENCAPSULATION
Student: Ama Mensah (12345678)
Add DCIT 201: Accepted
Add MATH 122: Accepted
Score above 100: Rejected
Duplicate course: Rejected
Bad course code: Rejected
Course count: 2
Average: 81.50
DCIT 201 grade: A
MATH 122 grade: B+
Missing course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores protected: Cannot access private property StudentRecord::$scores
Readonly student ID protected: Cannot modify readonly property StudentRecord::$studentId
```

## AI statement
I used Claude to guide me through setup and Git, explain the assignment, give examples, check my work, split my Question 1 code into two files and tidy this README.

## Question 2 — Inheritance

**How to run:**
```bash
php q2-inheritance/index.php
```

`Product` contains the common name, price and SKU. `FoodItem` and `ElectronicItem` extend it and add their own details. `SmartPhone` extends `ElectronicItem`, so it also inherits from `Product`.

**Why can `SmartPhone` use `$this->name` but not `$this->sku`?** `name` is protected, so it is accessible inside `Product` and its child classes. `sku` is private, so only code inside `Product` can access it. Child classes can still call the public `getSku()` method.

**Why can't `FoodItem` override `getSku()`?** `getSku()` is declared `final` in `Product`, and PHP prevents a child class from overriding a final method.

**Error when overriding it:**
```text
Fatal error: Cannot override final method Product::getSku() in C:\Users\hp\Documents\dcit201-assignment2-php-22450985\q2-inheritance\Product.php on line 45
```

**Output:**
```text
QUESTION 2: INHERITANCE
Yoghurt (FD-101) - GHS 18.50 | Expires: 2026-12-20
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Wireless Headphones (EL-201) - GHS 250.00 | Warranty: 12 months
Android Smartphone (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 256 GB
Yoghurt expired? Yes
Rice expired? No
Phone after 10% discount: Android Smartphone (PH-001) - GHS 1620.00 | Warranty: 24 months | Storage: 256 GB
SmartPhone is a Product? Yes
SmartPhone parent class: ElectronicItem
```

## Question 3 — Polymorphism

**How to run:**
```bash
php q3-polymorphism/index.php
```

The `PaymentMethod` interface requires every payment class to provide `getName()` and `getFee()`. `MobileMoney`, `CardPayment`, `CashPayment` and `BankTransfer` each implement those methods according to their own fee rules.

**How does `checkout()` give different results?** `checkout()` accepts the interface type, not a specific payment class. It asks the supplied object for its name and fee, and PHP runs the version belonging to that object. This is polymorphism: one function works with different object types through a shared interface.

**Adding a gift voucher:** create a `GiftVoucher` class that implements `PaymentMethod`, then add a `GiftVoucher` object to the payments array. `checkout()` does not need to change because it already works with any `PaymentMethod`.

**Output:**
```text
QUESTION 3: POLYMORPHISM
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits and start with 0.
```

# QUESTION 4: ABSTRACTION – REPORT EXPORTERS

## 1. Introduction

This project demonstrates the concept of Abstraction in Object-Oriented Programming using PHP.

The program allows lecturers to export students' laboratory scores into two different formats:
- CSV format for spreadsheets.
- Markdown format for GitHub.

The program uses an interface, a trait, an abstract class and two concrete exporter classes.

## 2. How to Run the Program

1. Open the `q4-abstraction` folder in VS Code.
2. Open the terminal.
3. Run the following command:

```bash
php index.php
```

The program will display the CSV and Markdown reports and save both files inside the `output` folder.

## 3. Classes and Components Used

**1. Exportable Interface**

The interface defines two methods:
- `export(array $rows): string`
- `getFileExtension(): string`

It ensures that every exporter provides these methods.

**2. Timestampable Trait**

The trait contains the `stamp()` method, which returns the date and time information in the format:

`Generated on 2026-12-27`

**3. ReportExporter Abstract Class**

This class implements the Exportable interface and uses the Timestampable trait.

It contains:
- The report title and date.
- The abstract methods `formatHeader()` and `formatRow()`.
- The `formatFooter()` method.
- The final `export()` method.

**4. CsvExporter Class**

This class extends ReportExporter and formats the report using commas. Its file extension is `.csv`.

**5. MarkdownExporter Class**

This class extends ReportExporter and formats the report as a Markdown table. Its file extension is `.md`.

**6. saveReport() Function**

This function creates the output folder if it does not exist, saves the generated report and returns the file path.

## 4. Program Output

When the program is executed, the following output is displayed:

```text
QUESTION 4: ABSTRACTION

CSV EXPORT:
Student,Course,Score
"Ama Mensah","DCIT 201","85"
"Kojo Asare","MATH 122","78"
"Abena Owusu","STAT 112","92"
3 records
Generated on 2026-12-27

MARKDOWN EXPORT:
# Lab Scores Report

| Student | Course | Score |
| --- | --- | --- |
| Ama Mensah | DCIT 201 | 85 |
| Kojo Asare | MATH 122 | 78 |
| Abena Owusu | STAT 112 | 92 |
3 records
Generated on 2026-12-27

Saved CSV: [path to output/lab-scores.csv]
Saved Markdown: [path to output/lab-scores.md]

Abstract class cannot be instantiated:
Cannot instantiate abstract class ReportExporter
```

*Note: The saved file paths depend on where the project is located on your computer.*

## 5. Generated Files

The program generates two files inside the output folder:

- `lab-scores.csv`
- `lab-scores.md`

These files contain the students' names, course codes and laboratory scores in their respective formats.

## 6. Answers to the README Questions

### Question 1: Why is export() final while formatHeader() and formatRow() are abstract?

The `export()` method is declared final to prevent subclasses from changing the main export process.

It ensures that every exporter follows the same steps:
1. Build the header.
2. Process each row.
3. Generate the footer.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting methods.

For example, CsvExporter uses commas to separate values, while MarkdownExporter uses a Markdown table format.

### Question 2: Compare the roles of the interface, abstract class and trait in your solution.

**Interface:**

The interface defines the methods that a class must implement. In this program, Exportable ensures that every exporter has an export() method and a getFileExtension() method.

**Abstract Class:**

The abstract class provides common properties and methods that can be shared by its subclasses. ReportExporter provides the general export process while allowing subclasses to define their own formatting.

**Trait:**

A trait allows code to be reused in different classes without inheritance. Timestampable provides the stamp() method for generating the report date.

## 7. Conclusion

This assignment demonstrates how abstraction can be implemented in PHP using interfaces, abstract classes and traits.

The program successfully exports laboratory scores into CSV and Markdown formats, saves both files and demonstrates code reusability and abstraction in Object-Oriented Programming.
