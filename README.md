# Bank Management System - DBMS Mini Project

A complete, responsive Bank Management System website built with PHP, MySQL, HTML, CSS, and JavaScript. This project is designed for college DBMS mini projects with a user-friendly interface and secure backend implementation.

## Project Overview

This bank management system provides a complete solution for managing bank accounts, deposits, withdrawals, and transaction histories. It includes user authentication, account creation, and transaction management with a clean, attractive UI.

## Features

### User Management
- **User Registration**: Create new accounts with name, email, phone, and password
- **User Login**: Secure login with session management
- **User Logout**: Properly destroy sessions
- **User Dashboard**: View all accounts and account details

### Bank Account Management
- **Create Bank Account**: Create multiple account types (Savings, Checking, Student, Senior Citizen)
- **View Account Details**: Check account number, type, and balance
- **Account Balance**: Real-time balance updates

### Financial Transactions
- **Deposit Money**: Add funds to any account
- **Withdraw Money**: Withdraw funds with balance validation
- **Transaction History**: View complete transaction history for each account
- **Transaction Details**: See transaction type, amount, date, and remaining balance

## Project Structure

```
Bank/
├── config/
│   └── config.php              # Database connection and helper functions
├── css/
│   └── style.css               # Main stylesheet with responsive design
├── js/
│   └── script.js               # JavaScript validation and interactions
├── database/
│   └── bank_db.sql             # Database schema and tables
├── index.php                   # Home page
├── register.php                # User registration page
├── login.php                   # User login page
├── dashboard.php               # Main dashboard with account management
├── deposit.php                 # Deposit money page
├── withdraw.php                # Withdraw money page
├── view_transactions.php       # Transaction history page
├── logout.php                  # Logout handler
└── README.md                   # This file
```

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Accounts Table
```sql
CREATE TABLE accounts (
    account_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    account_number VARCHAR(20) UNIQUE NOT NULL,
    account_type VARCHAR(50) NOT NULL,
    balance DECIMAL(15, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Transactions Table
```sql
CREATE TABLE transactions (
    transaction_id INT PRIMARY KEY AUTO_INCREMENT,
    account_id INT NOT NULL,
    type VARCHAR(20) NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    description VARCHAR(255),
    balance_after DECIMAL(15, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (account_id) REFERENCES accounts(account_id) ON DELETE CASCADE
);
```

## Installation & Setup

### Prerequisites
- XAMPP (PHP 7.4 or higher with MySQLi extension)
- Web Browser (Chrome, Firefox, Safari, Edge)
- Text Editor (VS Code, Notepad++, etc.)

### Step 1: Download and Extract

1. Navigate to `C:\xampp\htdocs\`
2. Ensure the Bank folder is already in the htdocs directory

### Step 2: Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Click **Start** for both:
   - Apache
   - MySQL

### Step 3: Create Database

1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click on **SQL** tab (top menu)
3. Copy and paste the contents of `database/bank_db.sql`
4. Click **Go** to execute the SQL commands
5. Wait for the message: "Queries were executed successfully"

**Alternative Method:**
1. In phpMyAdmin, select the left sidebar
2. Click on **New** to create a new database
3. Name it: `bank_management_system`
4. Click **Create**
5. Import the `database/bank_db.sql` file

### Step 4: Access the Application

Open your browser and navigate to:
```
http://localhost/Bank/
```

You should see the Bank Management System home page.

## Usage Guide

### 1. Registration
- Click **"Create Account"** or **"Register"** button
- Fill in your details:
  - Full Name (minimum 3 characters)
  - Email Address (valid email format)
  - Phone Number (10 digits)
  - Password (minimum 6 characters)
  - Confirm Password
- Click **Register** button
- You will see a success message

### 2. Login
- Click **"Login"** button on home page
- Enter your registered email and password
- Click **Login** button
- You will be redirected to the dashboard

### 3. Dashboard
After login, you can:
- View all your bank accounts
- See your total balance
- Create new bank accounts
- Access account actions (Deposit, Withdraw, History)

### 4. Create Bank Account
- On dashboard, select account type from dropdown
- Optionally enter initial balance
- Click **Create Account**
- Your account number will be displayed

### 5. Deposit Money
- Click **Deposit** button on any account card
- Enter the deposit amount
- Optionally add a description
- Click **Deposit Now**
- Transaction will be recorded in history

### 6. Withdraw Money
- Click **Withdraw** button on any account card
- Enter the withdrawal amount (cannot exceed current balance)
- Optionally add a description
- Click **Withdraw Now**
- Transaction will be recorded in history

### 7. View Transaction History
- Click **History** button on any account card, or
- Go to **Transactions** menu
- Select account from dropdown
- View all transactions with details

### 8. Logout
- Click **Logout** button in navbar
- You will be redirected to home page

## Security Features

### Frontend Security
- Client-side form validation using JavaScript
- Input sanitization
- Password confirmation matching

### Backend Security
- Prepared statements to prevent SQL injection
- Password hashing using bcrypt algorithm
- Session-based authentication
- Server-side validation for all inputs
- Secure database connection using MySQLi

### Data Protection
- Passwords are never stored in plain text
- Foreign keys maintain data integrity
- Cascading delete prevents orphaned records

## Technical Implementation

### PHP Features Used
- Object-oriented programming with MySQLi
- Prepared statements for secure queries
- Session management
- Password hashing (bcrypt)
- Input validation and sanitization
- Error handling

### Database Features
- Normalized schema design
- Primary and foreign keys
- Indexes for performance optimization
- Default values and constraints
- Timestamps for audit trails

### JavaScript Features
- Real-time form validation
- Email, phone, and amount validation
- Auto-hiding alerts
- DOM manipulation
- Event listeners

### CSS Features
- Responsive grid layout
- Flexbox for component alignment
- CSS variables for theming
- Media queries for mobile devices
- Gradient backgrounds
- Card-based design system

## Account Types Available

1. **Savings Account**: For regular savings
2. **Checking Account**: For frequent transactions
3. **Student Account**: Special account for students
4. **Senior Citizen Account**: For senior citizens

## File Descriptions

| File | Purpose |
|------|---------|
| config/config.php | Database connection, helper functions, session handling |
| index.php | Home page with features overview |
| register.php | User registration form and processing |
| login.php | User login form and authentication |
| dashboard.php | Main user dashboard and account management |
| deposit.php | Deposit money interface |
| withdraw.php | Withdraw money interface |
| view_transactions.php | Transaction history display |
| logout.php | Session termination |
| css/style.css | All styling and responsive design |
| js/script.js | Client-side validation and interactions |
| database/bank_db.sql | Database schema and structure |

## Test Credentials

You can create test accounts during registration. Example:
- **Name**: John Doe
- **Email**: john@example.com
- **Phone**: 9876543210
- **Password**: 123456

Then create test accounts with initial balances and perform transactions.

## Troubleshooting

### Issue: "Connection failed" error
**Solution**: 
- Check if MySQL is running in XAMPP
- Verify database name is `bank_management_system`
- Check username (default: `root`) and password (default: empty)

### Issue: Database not found
**Solution**:
- Go to phpMyAdmin (http://localhost/phpmyadmin)
- Import the `database/bank_db.sql` file manually
- Or create database and run SQL commands manually

### Issue: Page shows "Access Denied" or redirects to login
**Solution**:
- Clear browser cookies
- Close all browser tabs with the application
- Log back in

### Issue: Deposits/Withdrawals not working
**Solution**:
- Check if amount is greater than 0
- Check if withdrawal amount doesn't exceed balance
- Verify account exists and belongs to logged-in user

### Issue: Images or styles not loading
**Solution**:
- Clear browser cache (Ctrl+Shift+Delete)
- Hard refresh (Ctrl+F5)
- Check file paths in browser developer tools

## Future Enhancements

- Email notifications for transactions
- Mobile app (Android/iOS)
- Advanced reporting and analytics
- Multiple currency support
- Recurring transfers
- Fund transfer between accounts
- Account statement PDF download
- Admin panel for user management
- Two-factor authentication
- API integration with payment gateways

## Performance Optimization

- Indexes created on frequently queried columns (user_id, account_id, email)
- Prepared statements prevent query compilation overhead
- Limited transaction history display to 50 recent transactions
- CSS and JavaScript are minified in production

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Safari
- Microsoft Edge
- Opera
- Mobile browsers (iOS Safari, Chrome Mobile)

## Support & Documentation

For detailed information about each feature, refer to the code comments in:
- PHP files: Function documentation and logic explanation
- CSS file: Component styling documentation
- JavaScript file: Validation function descriptions

## Academic Integrity

This project is designed for educational purposes. Students are encouraged to:
- Study the code and understand the implementation
- Modify and extend features for learning
- Implement additional security measures
- Optimize database queries
- Add new features as required

## Disclaimer

This is a college mini project and should not be used for production banking systems. Real banking systems require:
- Advanced security measures (SSL/TLS, encryption)
- PCI DSS compliance
- Multi-factor authentication
- Audit logging
- Professional security testing

## License

This project is provided as-is for educational purposes.

## Author Notes

### Key Learning Points for DBMS:
1. **Normalization**: Database is normalized to 3NF
2. **Constraints**: Primary keys, foreign keys, and unique constraints
3. **Transactions**: Transaction integrity maintained
4. **Indexing**: Performance optimization through strategic indexing
5. **Data Integrity**: Cascading deletes maintain referential integrity

### Key Learning Points for Web Development:
1. **Security**: SQL injection prevention, password hashing
2. **Validation**: Client and server-side validation
3. **Session Management**: Secure user authentication
4. **Responsive Design**: Mobile-first approach
5. **User Experience**: Intuitive interface and error handling

## Getting Help

If you encounter issues:
1. Check the troubleshooting section above
2. Review browser console for JavaScript errors (F12)
3. Check XAMPP error logs
4. Verify all files are in correct directories
5. Ensure database tables are created properly

---

**Last Updated**: April 2026
**Version**: 1.0
**Status**: Production Ready for Academic Use
#   B a n k - _ M a n a g e m e n t _ S y s t e m  
 