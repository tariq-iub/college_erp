# Bank Reconciliation

Compares each bank statement with the deposits and payments recorded in Finance.

- Statements of a bank follow one another. Each opens with the last closing balance, and a new one needs the last one closed.
- Lines are entered by hand or imported from a CSV file with the headings Date, Description, Reference, and Debit and Credit, or Amount. An import with any problem adds nothing.
- **Match Automatically** matches a line when exactly one transaction has the same amount and reference, or the same amount within five days when one side has no reference. Anything unclear is left for a person. One line can cover several transactions.
- A line that Finance does not have can be posted as a bank charge or bank profit, or explained with a note. The ledger holds whole amounts only, so lines with paisa need a note.
- A statement closes when its lines add up and each one is matched or explained. Only the last statement of a bank can be reopened.
- Finance refuses to cancel or reverse a payment while it is matched.
- Challans paid without a bank cannot be matched. The page shows how many there are.

It uses `BankTransactions` from Finance and publishes `ReconciledTransactions` to Finance. Transactions that are older than a bank's first statement count as settled before it.
