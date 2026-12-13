# ServiceHub

## 1. Project description

ServiceHub is a web-based application designed for local service discovery, appointment booking and service provider management.

**University:** Vilnius University, Kaunas Faculty  
**Course:** WWW Development Technologies  
**Year:** 2026

## 2. Team members

| Student | Responsibilities |
|---|---|
| Ismail Hanzari | Database design, backend development, PHP application logic and security. |
| Yassine Driouich | Frontend development, interface design, responsiveness and integration. |
| Both | Requirements analysis, testing, documentation and presentation. |

## 3. Technologies and dependencies

- PHP 8.x
- MariaDB
- HTML5
- CSS3
- JavaScript
- PDO
- Apache
- XAMPP
- phpMyAdmin
- Git

**Required PHP extensions:** PDO MySQL and mbstring.

**Software versions:** [Insert installed PHP, MariaDB and XAMPP versions.]

The application does not require external frameworks or package managers.

## 4. Project structure

| Directory | Description |
|---|---|
| `actions/` | Server-side request processing. |
| `app/` | Application logic and database functions. |
| `auth/` | Login and registration interfaces. |
| `config/` | Database connection configuration. |
| `customer/` | Customer functionality. |
| `database/` | Database schema and SQL queries. |
| `includes/` | Shared header, navigation and footer. |
| `provider/` | Provider management functionality. |
| `public/` | CSS and JavaScript resources. |
| `reports/` | Appointment reporting and CSV export. |

## 5. Installation

### 5.1. Local environment

1. Install XAMPP.
2. Extract the ServiceHub project into:

```text
C:\xampp\htdocs\servicehub
```

3. Open the XAMPP Control Panel.
4. Start Apache and MySQL.

### 5.2. Database installation

1. Open `http://localhost/phpmyadmin/`.
2. Create an empty database named `servicehub`.
3. Select the database.
4. Import `database/schema.sql`.
5. Create a dedicated database account using the following SQL instructions:

```sql
CREATE USER 'servicehub_app'@'localhost'
IDENTIFIED BY 'YOUR_DATABASE_PASSWORD';

GRANT SELECT, INSERT, UPDATE, DELETE
ON servicehub.*
TO 'servicehub_app'@'localhost';
```

Replace `YOUR_DATABASE_PASSWORD` with a strong password.

### 5.3. Database configuration

Create the following directory outside the public web directory:

```text
C:\xampp\servicehub-private
```

Create a file named `database.local.php` inside this directory.

```php
<?php

return [
    'host' => 'localhost',
    'dbname' => 'servicehub',
    'username' => 'servicehub_app',
    'password' => 'YOUR_DATABASE_PASSWORD'
];
```

Use the password assigned to the database account.

Database credentials must not be included in the public repository or submission package.

### 5.4. Application startup

Open the following address in a web browser:

```text
http://localhost/servicehub/
```

The application is intended for local deployment using XAMPP.

## 6. User roles and permissions

| Role | Permissions |
|---|---|
| Visitor | Browse services, search, register and log in. |
| Customer | Browse services, book appointments and manage personal reservations. |
| Provider | Manage owned services, availability, appointments and reports. |

## 7. Main functionality

- User registration, login and logout.
- Role-based authorization.
- Service CRUD operations.
- Multi-criteria relational search.
- Availability management.
- Appointment booking and status management.
- Database calculations.
- Printable appointment reports.
- CSV export.
- Asynchronous search.
- Catalogue preference cookies.

## 8. Database structure

| Table | Purpose |
|---|---|
| `users` | User accounts and roles. |
| `categories` | Service classifications. |
| `services` | Provider service information. |
| `availability` | Provider time slots. |
| `appointments` | Customer booking records. |
| `reviews` | Reserved for future review functionality. |

Primary keys, foreign keys, unique constraints and validation constraints maintain relational database integrity.

## 9. Security

The application implements the following security mechanisms:

- Password hashing and verification.
- PDO prepared statements.
- CSRF token validation.
- Secure session management.
- Role-based authorization.
- Record ownership verification.
- HTML output escaping.
- Server-side input validation.
- Database transactions and constraints.

## 10. Demonstration accounts

Use the registration page to create one customer account and one provider account.

### Provider demonstration

1. Register and log in as a provider.
2. Create a service.
3. Add a future availability slot.
4. Manage received appointments.
5. Access the appointment report and CSV export.

### Customer demonstration

1. Register and log in as a customer.
2. Search for an available service.
3. Select an available time slot.
4. Confirm the booking.
5. View or cancel the appointment.

## 11. Testing

The application can be tested manually through its interfaces, browser developer tools and phpMyAdmin.

Testing covers functional operations, invalid input, unauthorized access, database integrity, responsiveness and browser compatibility.

PHP syntax can be checked using:

```bash
php -l actions/login.php
```

JavaScript syntax can be checked using Node.js, if installed:

```bash
node --check public/js/search.js
```

Detailed testing results are documented in the technical report and its appendices.

## 12. Known limitations

- Local deployment is the primary supported environment.
- Online payments are not implemented.
- Automated notifications are not implemented.
- Customer reviews are not implemented.
- User profile management is limited.
- Some validation and error-handling mechanisms require further improvement.

## 13. Future improvements

- Reduce code duplication.
- Improve field-specific validation feedback.
- Introduce login attempt limits.
- Implement appointment notifications.
- Extend user account management.
- Introduce customer reviews and online payments.

## 14. References

- PHP documentation: https://www.php.net/docs.php
- MariaDB documentation: https://mariadb.com/docs/
- MDN Web Docs: https://developer.mozilla.org/
- XAMPP: https://www.apachefriends.org/

Third-party assets and packages: [List external resources used, if applicable.]

## 15. AI-use declaration

OpenAI ChatGPT was used as a programming assistant for CRUD implementation, debugging, code review and security implementation.

AI assistance was also used for documentation organization and technical explanations.

The team is responsible for understanding, reviewing, testing and verifying the submitted implementation.

Further information is provided in the AI-use declaration and interaction records accompanying the technical report.

## 16. Deployment

**Deployment type:** Localhost.

**Application URL:** http://localhost/servicehub/

**University hosting:** Not used.

## 17. Academic purpose

This application was developed as Practical Work 2 for the WWW Development Technologies course at Vilnius University, Kaunas Faculty.
