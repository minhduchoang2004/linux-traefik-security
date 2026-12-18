CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(12,2) NOT NULL
);

INSERT INTO products (name, price) VALUES
('Keyboard', 350000),
('Mouse', 200000),
('Monitor', 2500000);
