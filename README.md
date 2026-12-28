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