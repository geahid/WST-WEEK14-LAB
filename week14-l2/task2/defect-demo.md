# Task 2 - Break it, then fix it

Target: task1/vague-output.php (do NOT edit it. Copy it if you want to test.)

## Defect 1: SQL injection through ?page=
Attack input (type in the address bar):

    vague-output.php?page=1 UNION SELECT id, name, course FROM students

Better first test, no extra table needed:

    vague-output.php?page=abc

The value goes straight into the SQL, so MySQL gets broken input and the
page errors or shows the wrong rows. Run it and paste what you really see:

    (screenshot / output)

## Defect 2: XSS through the name column
In phpMyAdmin run:

    UPDATE students SET name = '<script>alert(1)</script>' WHERE id = 1;

Open vague-output.php. Result you see: (write it)
Then undo the change.

## Your fix (write it yourself in task2/fixed.php)
Hints only, no answer: what should happen to a value from $_GET before it
touches SQL? What should happen to a value from the database before it
touches HTML?

## Why your fix works (your words, 3-5 sentences)

