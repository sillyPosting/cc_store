USE eqcq_store;

INSERT IGNORE INTO categories (id, name) VALUES
  (1, 'Процессоры'),
  (2, 'Видеокарты'),
  (3, 'Память');

INSERT IGNORE INTO products
  (id, category_id, name, description, price, stock_quantity, image_path)
VALUES
  (1, 1, 'Процессор', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 18990.00, 10, NULL),
  (2, 2, 'Видеокарта', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 45990.00, 5, NULL),
  (3, 3, 'Оперативная память', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 7990.00, 20, NULL);
