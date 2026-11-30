# Task 1 - Same request, twice

Files: vague-prompt.txt, vague-output.php, specific-prompt.txt, specific-output.php
(Both outputs were written by an AI assistant. Note which one and the date in your log.)

Test both pages yourself in XAMPP before filling this in.
Use YOUR card 6 checklist for the row names. Rows below are a starting point.

| Check                          | Vague output           | Specific output | Your note |
|--------------------------------|------------------------|-----------------|-----------|
| Database API                   | mysqli_query           | PDO             |           |
| SQL built from user input      | yes, $page in the SQL  | no, bound ints  |           |
| page validated / clamped       | no                     | yes             |           |
| Output escaped for HTML        | no                     | yes             |           |
| Stable ordering (ORDER BY)     | no                     | yes             |           |
| Error handling                 | none                   | exceptions on   |           |
| Count method                   | loads every row        | COUNT(*)        |           |
| Prev / Next links              | page numbers only      | yes             |           |
| Function you can reuse         | no, one script         | yes             |           |

## Named security defect (vague output)
SQL injection through $_GET['page']: it goes into the query unchanged.
Also stored XSS: name and course are printed without escaping.

## What it tells me
(write 2-3 sentences yourself: what did the extra detail in the prompt change?)
