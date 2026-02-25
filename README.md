# SQL Injection Demonstration Lab (PHP + MySQL)

## Project Overview

In this project, I built a deliberately vulnerable PHP web application to understand how SQL Injection works in real-world scenarios.

The application includes a basic login page and a product search feature connected to a MySQL database. Both features use unsafe SQL queries so I could study and demonstrate different types of SQL Injection attacks.

---

## Application Features

- Login system (users table)
- Product search functionality (products table)

These features were intentionally coded without input sanitization to demonstrate how attackers can manipulate SQL queries.

---

## SQL Injection Techniques Demonstrated

### 1. Authentication Bypass

Payload:
admin' OR 1=1 #

This payload bypasses the login authentication by forcing the SQL condition to always return TRUE.

---

### 2. Boolean-Based SQL Injection

Payload:
' OR 1=1 --

This modifies the search query logic and returns all product records.

---

### 3. Error-Based SQL Injection

Payload:
Laptop'

This causes a database error, confirming the presence of an injection vulnerability.

---

### 4. UNION-Based SQL Injection

Payload:
Laptop' UNION SELECT 1,'Injected Product',999 #

This injects custom data into the query results using the UNION operator.

---

## Key Learnings

- How insecure SQL queries create vulnerabilities  
- How authentication bypass works  
- How attackers manipulate SQL conditions  
- How column count discovery works using ORDER BY  
- How UNION-based injection can extract data  

---

## Disclaimer

This project was built and tested in a local lab environment for educational purposes only.
