-- Show all tables
SHOW TABLES;

-- Show table structures
DESCRIBE users;
DESCRIBE categories;
DESCRIBE services;
DESCRIBE availability;
DESCRIBE appointments;

-- Show users
SELECT id, name, email, role FROM users;

-- Show providers
SELECT id, name, email FROM users
WHERE role = 'provider';

-- Show customers
SELECT id, name, email FROM users
WHERE role = 'customer';

-- Show services
SELECT * FROM services;

-- Show appointments
SELECT * FROM appointments;

-- Count registered users
SELECT COUNT(*) AS total_users FROM users;