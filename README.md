# Laravel 12 — Conditional Validation (required_if, nullable & more)

A complete guide and examples for using **Laravel 12 conditional validation rules** such as `nullable`, `required_if`, `required_unless`, `required_with`, `required_without`, `required_with_all`, `required_without_all`, `exclude_if`, and `exclude_unless`.

👉 Detailed article available here: [Laravel 12 Conditional Validation required_if, nullable & more](https://itstuffsolutiotions.io/laravel-12-conditional-validation-required-if-nullable-and-more/)

---

## Table of Contents

- [What Is Conditional Validation?](#what-is-conditional-validation)  
- [Why Use It?](#why-use-it)  
- [Rules Covered & Examples](#rules-covered--examples)  
  - nullable  
  - required_if  
  - required_unless  
  - required_with  
  - required_without  
  - required_with_all  
  - required_without_all  
  - exclude_if  
  - exclude_unless  
- [Tips & Gotchas](#tips--gotchas)  
- [Related Blog](#related-blog)  
- [License / Credits](#license--credits)

---

## What Is Conditional Validation?

Conditional validation allows you to apply validation rules only when particular conditions are met (e.g. based on the value or presence of other fields). This makes your validation logic more **dynamic and flexible** in Laravel 12 applications.

---

## Why Use It?

- **Cleaner Code** — no repetitive `if` checks in controllers  
- **Better UX** — only validate fields when needed  
- **Greater Flexibility** — handle many scenarios with built-in rules  
- **Robust Applications** — enforce business rules consistently  

---

## Rules Covered & Examples

### `nullable`

```php
$request->validate([
    'phone_number' => 'nullable|digits:10',
]);
