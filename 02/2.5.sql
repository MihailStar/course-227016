-- 1
SELECT
  average_ratings.genre AS name
FROM
  (
    SELECT
      g.name AS genre,
      ROUND(AVG(b.rating), 1) AS average_rating
    FROM
      books AS b
      INNER JOIN genres AS g ON b.genre_id = g.id
    GROUP BY
      g.name
  ) AS average_ratings
ORDER BY
  average_ratings.average_rating DESC
LIMIT
  1;

-- 1
SELECT
  name
FROM
  genres
WHERE
  id = (
    SELECT
      genre_id
    FROM
      books
    GROUP BY
      genre_id
    ORDER BY
      AVG(rating) DESC
    LIMIT
      1
  );

-- 2
SELECT
  name
FROM
  employees
WHERE
  id = (
    SELECT
      employee_id
    FROM
      sales
    GROUP BY
      employee_id
    ORDER BY
      SUM(amount) DESC
    LIMIT
      1
  );

-- 3
SELECT
  name
FROM
  categories
WHERE
  id = (
    SELECT
      category_id
    FROM
      products
    GROUP BY
      category_id
    ORDER BY
      SUM(sales) DESC
    LIMIT
      1
  );

-- 4
SELECT
  name
FROM
  stores
WHERE
  id = (
    SELECT
      s.store_id
    FROM
      sales AS s
      INNER JOIN products AS p ON s.product_id = p.id
    GROUP BY
      s.store_id
    ORDER BY
      SUM(s.quantity * p.price) DESC
    LIMIT
      1
  );

-- 5
SELECT
  name
FROM
  customers
WHERE
  id = (
    SELECT
      customer_id
    FROM
      orders
    GROUP BY
      customer_id
    ORDER BY
      COUNT(*) DESC
    LIMIT
      1
  );

-- 6
SELECT
  model
FROM
  buses
WHERE
  id = (
    SELECT
      bus_id
    FROM
      trips
    GROUP BY
      bus_id
    ORDER BY
      AVG(passengers) DESC
    LIMIT
      1
  );

-- 7
SELECT
  name
FROM
  players
WHERE
  id = (
    SELECT
      player_id
    FROM
      matches
    GROUP BY
      player_id
    ORDER BY
      AVG(points) DESC
    LIMIT
      1
  );

-- 8
Select
  lakes.name As lake_name,
  fishermen.name As fisherman_name
From
  lakes
  Inner Join fishermen
Where
  fishermen.id = (
    Select
      fisherman_id
    From
      catches
    Where
      lakes.id = catches.lake_id
    Group By
      fisherman_id
    Order By
      Sum(weight) Desc
    Limit
      1
  );
