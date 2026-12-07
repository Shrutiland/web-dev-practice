# Web Development Practice: SQL, JavaScript and PHP

Small practice programs I wrote while learning databases and web programming.
Each file is short and runs on its own.

## Contents

| Folder | What it covers |
|---|---|
| `sql/` | DDL and DML basics: CREATE, ALTER, INSERT, UPDATE, primary keys, constraints |
| `javascript/` | Data types (strings, numbers, booleans, undefined/null), variables, operators, ternary operator, and a calculator |
| `php/basics/` | Syntax, echo, variables, arrays, classes and objects, null values |
| `php/database/` | MySQL with `mysqli`: connect, create database/table, insert, update, delete, select and display rows in an HTML table |

## How to run

**JavaScript:** open any file in `javascript/` in a browser.

**PHP + MySQL:**
1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy the `php/` folder into `htdocs/`.
3. In phpMyAdmin, run `sql/school_setup.sql` to create the `school` database and `student` table.
4. Open, for example, `http://localhost/php/database/fetch_and_display.php`.

The database examples use the default XAMPP login (`root`, no password). Do not use that on a real server.

## Notes

- These are learning exercises. The queries are written directly as strings, so they are open to SQL injection. For real applications, use prepared statements.
- `sql/school_setup.sql` was written to match the queries used in the PHP examples.

## License

MIT
