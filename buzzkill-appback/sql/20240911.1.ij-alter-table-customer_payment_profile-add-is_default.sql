ALTER TABLE customer_payment_profile ADD is_default BOOLEAN DEFAULT NULL DEFAULT 0 AFTER expire; 
CREATE UNIQUE INDEX is_default ON customer_payment_profile (is_default, customer_id);