# ADR-001 - Organization Domain

## Status

Accepted

---

## Date

2026-07-03

---

## Context

ABSENSIIQ dikembangkan sebagai Human Resource Information System (HRIS) berbasis SaaS yang mendukung banyak perusahaan (Multi Company).

Seluruh modul dalam sistem harus memiliki hubungan yang jelas agar tidak terjadi perubahan struktur database di masa mendatang.

---

## Decision

Company ditetapkan sebagai root entity.

Relationship yang digunakan adalah:

Company
├── Department
│   └── Position
├── Shift
├── Employee
├── Attendance
├── Leave
└── Overtime

---

## Consequences

### Department

- Dimiliki oleh satu Company.

### Position

- Dimiliki oleh satu Department.

### Shift

- Dimiliki oleh satu Company.

### Employee

Menyimpan referensi ke:

- Company
- Department
- Position
- Shift

### Attendance

Menyimpan referensi ke:

- Company
- Employee
- Shift

---

## Benefits

- Mendukung Multi Company.
- Query lebih sederhana.
- Struktur database mudah dikembangkan.
- Mengurangi refactor pada sprint berikutnya.

---

## Approved By

Technical Lead

ABSENSIIQ Project