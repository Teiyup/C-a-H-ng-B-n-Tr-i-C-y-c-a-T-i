-- Fix foreign key constraint - xóa tất cả constraint cũ
ALTER TABLE orders DROP FOREIGN KEY IF EXISTS fk_orders_customer;
ALTER TABLE orders DROP FOREIGN KEY IF EXISTS fk_orders_user;
ALTER TABLE orders DROP FOREIGN KEY IF EXISTS orders_ibfk_1;

-- Thêm constraint mới tham chiếu tới users table (cho phép NULL cho guest checkout)
ALTER TABLE orders ADD CONSTRAINT fk_orders_user FOREIGN KEY (customer_id) REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE;
