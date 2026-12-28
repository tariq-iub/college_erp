# Library

Book catalog, issue and return, and library fines.

- **Book Catalog** holds books and their copies. Each copy has its own accession number. Many copies can be imported from a CSV file; either every row is added or none is.
- **Issue and Return** finds a student or employee, and issues, renews, or takes back a book. Someone with an overdue book cannot borrow another.
- **Library Rules** sets the loan days, the number of books, renewals, and the daily fine for students. Employees are not fined.
- A late fine or the price of a lost book goes to the student ledger through Finance, and is collected with the fees. A fine can be lowered with a reason, or reversed while it is unpaid.
- `Contracts\LibraryClearance` tells Certificates who still has books. It takes over the Library clearance as soon as the catalog has a copy, so enter books that are already out before relying on it.
