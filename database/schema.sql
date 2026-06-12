CREATE TABLE clients (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 full_name TEXT NOT NULL,
 phone TEXT,
 national_id TEXT,
 address TEXT,
 guarantor TEXT,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE employees (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 name TEXT NOT NULL,
 username TEXT UNIQUE,
 phone TEXT,
 role TEXT,
 password TEXT,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE loans (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 client_id INTEGER,
 amount REAL,
 interest REAL,
 total_payable REAL,
 balance REAL,
 issue_date TEXT,
 due_date TEXT,
 repayment_frequency TEXT,
 status TEXT
);

CREATE TABLE payment_schedules (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 loan_id INTEGER,
 expected_date TEXT,
 expected_amount REAL,
 status TEXT
);

CREATE TABLE payments (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 loan_id INTEGER,
 collector_id INTEGER,
 amount REAL,
 payment_date TEXT,
 receipt_number TEXT,
 notes TEXT
);

CREATE TABLE audit_logs (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 user_id INTEGER,
 action TEXT,
 timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
);

