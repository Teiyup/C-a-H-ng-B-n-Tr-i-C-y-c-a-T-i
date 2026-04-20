    -- Create cart_items table
    CREATE TABLE IF NOT EXISTS cart_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        session_id VARCHAR(255) NOT NULL,
        product_id INT NOT NULL,
        product_name VARCHAR(255) NOT NULL,
        product_price DECIMAL(15, 2) NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_session_product (session_id, product_id),
        KEY idx_session_id (session_id),
        KEY idx_product_id (product_id)
    );

    -- Add this to your users table if you want to link carts to users
    -- ALTER TABLE users ADD COLUMN IF NOT EXISTS cart_id INT;
    -- ALTER TABLE users ADD FOREIGN KEY (cart_id) REFERENCES cart_items(id);
