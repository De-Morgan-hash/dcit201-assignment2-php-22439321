# DCIT 201 - ASSIGNMENT 2

* **NAME: NAADAAR SAMUEL MAAMENIENO**
* **ID: 22439321**
* **[Public Github Repository](https://github.com/De-Morgan-hash/dcit201-assignment2-php-22439321.git)**

---

## QUESTION 1

### ENCAPSULATION

#### HOW TO RUN
```console
php index.php
```

#### OUTPUT
```console
--- 1. CREATING A VALID STUDENT RECORD ---
Student ID: 10987654
Student Name: Kwame Mensah

--- 2. ADDING VALID SCORES ---
bool(true)
bool(true)
bool(true)

--- 3. REJECTING INVALID SCORES ---
Score above 100: bool(false)
Duplicate course: bool(false)
Badly formatted course code: bool(false)

--- 4. AVERAGE AND GRADES ---
Course Count: 3
Average Score: 74.17
DCIT 201 Grade: A
DCIT 203 Grade: B+
MATH 223 Grade: C
Unregistered Course Grade: N/A

--- 5 TESTING EXCEPTIONS & ACCESS RESTRICTIONS ---
Empty name error: Name cannot be empty
Private property error: Cannot access private property StudentRecord::$scores
Readonly property error: Cannot modify readonly property StudentRecord::$studentId

```

#### ANSWER TO README-SPECIFIC QUESTION
* `private` controls who can access a property. Only code inside the class can read or change it.

* `readonly` controls if a property can change. Once it is set it cannot be changed.

* `$studentId` is `readonly` so that outside code can only read it without tampering its value

* `$score` is `private` so that there is controlled access to it whether to update or reassign it through the class.


## QUESTION 2

### INHERITANCE

#### HOW TO RUN
```console
php index.php
```

#### OUTPUT
```console
--- 1. CREATING PRODUCTS ---
--- 2. PRODUCT SUMMARIES ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Evaporated Milk (FD-002) - GHS 18.50 | Expires: 2026-01-10
Electrical Pressing Iron (EL-001) - GHS 350.00 | Warranty: 12 months
Samsung Galaxy A15 (EL-002) - GHS 2,500.00 | Warranty: 24 months | Storage: 128GB

--- 3. CHECKING FOOD EXPIRY DATES ---
Is FD-001 expired? No
Is FD-002 expired? Yes

--- 4. APPLYING 10% DISCOUNT TO SMARTPHONE ---
After discount: Samsung Galaxy A15 (EL-002) - GHS 2,250.00 | Warranty: 24 months | Storage: 128GB

--- 5. CHECKING INHERITANCE HIERARCHY ---
Is $phone an instance of SmartPhone? Yes
Is $phone an instance of ElectronicItem? Yes
Is $phone an instance of Product? Yes
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

#### ANSWER TO README-SPECIFIC QUESTION
* `$this->name` works in `SmartPhone` because it is `protected` in `Product`, so child classes can use it.

* `$this->sku` does not work because it is private in `Product`, so only `Product` itself can use it directly.

* Overriding `getSku()` in `FoodItem` gives this error: 

```console
PHP Fatal error:  Cannot override final method Product::getSku() in /root/dcit201-assignment2-php-22439321/q2-inheritance/FoodItem.php on line 24
```
* `getSku()` is declared `final` in `Product`, which locks it so no child class can change it. 


## QUESTION 3

### POLYMORPHISM

#### HOW TO RUN
```console
php index.php
```

#### OUTPUT
```console
--- 1. PROCESSING CHECKOUTS FOR GHS 200.00 ---
Method: MTN Mobile Money | Amount: GHS 200.00 | Fee: GHS  2.00 | Total: GHS 202.00
Method: Card (*0366) | Amount: GHS 200.00 | Fee: GHS  5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS  0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS  3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- 2. TESTING INVALID MOBILE MONEY NUMBER ---
Rejected invalid number: Phone number must be 10 digits starting with 0

```

#### ANSWER TO README-SPECIFIC QUESTION
* `checkout()` gives different results because PHP picks each object's own `getName()` and `getFee()` methods at runtime (polymorphism), even though `checkout()` itself stays the same.

* To add a gift voucher, add a `GiftVoucher` class that implements `PaymentMethod`, and include it in `index.php`.
 
* You do not need to change `PaymentMethod`, `checkout()`, `Network`, or any existing payment classes. 


## QUESTION 4

### ABSTRACTION

#### HOW TO RUN
```console
php index.php
```

#### OUTPUT
```console
--- 1. CSV EXPORT OUTPUT ---
Student ID,Name,Score,Grade
10987654,Kwame Mensah,84.5,A
10987655,Ama Serwaa,76,B+
10987656,Kofi Boateng,62,C
Total records: 3 | Generated on 2026-12-23

--- 2. MARKDOWN EXPORT OUTPUT ---
# DCIT 201 Lab Scores

| Student ID | Name | Score | Grade |
| --- | --- | --- | --- |
| 10987654 | Kwame Mensah | 84.5 | A |
| 10987655 | Ama Serwaa | 76 | B+ |
| 10987656 | Kofi Boateng | 62 | C |

*Total records: 3 | Generated on 2026-12-23*

--- 3. SAVING BOTH REPORTS ---
Saved CSV to: output/lab_scores.csv
Saved Markdown to: output/lab_scores.md

--- 4. TESTING ABSTRACT CLASS INSTANTIATION ---
Cannot instantiate abstract class: Cannot instantiate abstract class ReportExporter
```

#### ANSWER TO README-SPECIFIC QUESTION
* `export()` implements the Template Method pattern: it locks in the fixed sequence of checking for empty rows, extracting column keys, formatting the header, looping through each row, and appending the footer. Marking it final guarantees every report follows that exact pipeline so subclasses cannot skip validation or break output consistency

* `formatHeader()` and `formatRow()` are abstract because the surrounding workflow knows when those steps happen, not how each format renders them. Subclasses like `CsvExporter` and `MarkdownExporter` must supply their own syntax (comma-separated lines vs. Markdown headings and pipes), while `formatFooter()` stays concrete with a default timestamped summary that subclasses can still extend.

* `Exportable`: Defines the public contract (`export()` and `getFileExtension()`) that callers like `saveReport()` rely on. Any class can satisfy it regardless of inheritance hierarchy, enabling polymorphism across exporters. 
* `ReportExporter`: Supplies the shared state (`$title`, `$date`), the `final export()` orchestration, default `formatFooter()` behavior, and `abstract` methods for subclasses to implement. 

* `Timestampable`: Packages a reusable helper (`stamp()`) for code reuse without forcing unrelated classes into the same parent-child tree or consuming single inheritance.


**Note:** AI assistance was used to help troubleshoot syntax/logic errors, verify OOP concepts, and structure this `README.md`.
