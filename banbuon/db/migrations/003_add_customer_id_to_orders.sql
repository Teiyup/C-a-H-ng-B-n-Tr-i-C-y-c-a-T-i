-- Add customer_id column to orders table
ALTER TABLE orders ADD COLUMN customer_id INT AFTER id;
ALTER TABLE orders ADD FOREIGN KEY (customer_id) REFERENCES users(user_id) ON DELETE SET NULL;
ALTER TABLE orders ADD INDEX idx_customer_id (customer_id);
