ALTER TABLE job ADD payment_profile_id INT UNSIGNED DEFAULT NULL AFTER end_datetime; 
ALTER TABLE job ADD CONSTRAINT FOREIGN KEY (payment_profile_id) REFERENCES customer_payment_profile(profile_id);