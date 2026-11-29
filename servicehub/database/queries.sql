-- Display existing tables
SHOW TABLES;

-- Examine table structures
DESCRIBE users;
DESCRIBE providers;
DESCRIBE services;
DESCRIBE appointments;

-- Display users
SELECT id, name, email, role
FROM users;

-- Display providers
SELECT id, name, email
FROM users
WHERE role = 'provider';

-- Count users
SELECT COUNT(*) AS total_users
FROM users;