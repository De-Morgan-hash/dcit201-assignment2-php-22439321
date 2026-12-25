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
ERROR!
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

* `private` controls who can access a property. Only code inside the class can read or change it.

* `readonly` controls if a property can change. Once it is set it cannot be changed.

* `$studentIFd` is `readonly` so that outside code can only read it without tampering its value

* `$score` is `private` so that there is controlled access to it whether to update or reassign it through the class.


