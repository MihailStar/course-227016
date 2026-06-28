-- 1
INSERT INTO
  users (id, name)
VALUES
  (4, 'Rainbow Dash');

-- 2
UPDATE products
SET
  price = 19.99
WHERE
  id = 2;

-- 3
DELETE FROM employees
WHERE
  department = 'Sales'
  AND hire_date > '2023-01-01';

-- 4
INSERT INTO
  orders
VALUES
  (101, 5, '2024-07-23', 250.75);

-- 5
INSERT INTO
  artworks
VALUES
  (101, 'The Starry Night', 'Vincent van Gogh', 1889, 1000000);

-- 6
INSERT INTO
  astronauts
VALUES
  (7, 'Aurora Borealis', 'Galactic Exploration', '2025-06-01', 'Commander');

-- 7
SELECT
  product AS 'Название продукта',
  ROUND(SUM(quantity * price), 2) AS 'Общая сумма продаж'
FROM
  sales
WHERE
  product = 'Laptop';

-- 8
SELECT
  departments.department_name AS department,
  ROUND(AVG(employees.salary), 2) AS average_salary
FROM
  employees
  INNER JOIN departments ON employees.department_id = departments.department_id
GROUP BY
  department_name
HAVING
  average_salary > 60000;
