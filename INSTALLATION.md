# Employee Management System - Installation Guide

## Prerequisites

Before installing the Employee Management System, ensure you have:

1. **Web Server**: Apache or Nginx
2. **PHP**: Version 7.4 or higher with PDO extension
3. **MySQL**: Version 5.7 or higher (or MariaDB 10.2+)
4. **Web Browser**: Modern browser (Chrome, Firefox, Safari, Edge)

## Installation Steps

### 1. Download and Extract Files

1. Download all the system files
2. Extract to your web server directory (e.g., `htdocs`, `www`, or `public_html`)
3. Create a folder named `employee_management` and place all files there

### 2. Database Setup

1. **Open phpMyAdmin** or your preferred MySQL client
2. **Import the database**:
   - Open `database.sql` file
   - Copy and paste the SQL content into phpMyAdmin SQL tab
   - Click "Go" to execute

   OR

   **Command Line Method**:
   ```bash
   mysql -u root -p < database.sql
   ```

### 3. Configure Database Connection

1. Open `config.php` file
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');     // Your database host
   define('DB_USER', 'root');          // Your database username
   define('DB_PASS', '');              // Your database password
   define('DB_NAME', 'employee_db');   // Database name
   ```

### 4. Set File Permissions (Linux/macOS)

```bash
chmod 755 /path/to/employee_management/
chmod 644 /path/to/employee_management/*.php
chmod 644 /path/to/employee_management/*.css
chmod 644 /path/to/employee_management/*.js
```

### 5. Test Installation

1. Open your web browser
2. Navigate to: `http://localhost/employee_management/` (adjust path as needed)
3. You should see the Employee Management System dashboard with sample data

## File Structure

```
employee_management/
├── config.php              # Database configuration
├── Employee.php             # Employee class with all operations
├── index.php                # Main dashboard page
├── style.css                # Custom styling
├── script.js                # JavaScript functions
├── database.sql             # Database setup file
└── INSTALLATION.md          # This installation guide
```

## Default Features

✅ **CRUD Operations**: Create, Read, Update, Delete employees  
✅ **Search & Filter**: Search by name, email, phone, or department  
✅ **Pagination**: Navigate through large employee lists  
✅ **Responsive Design**: Works on desktop, tablet, and mobile  
✅ **Data Validation**: Client-side and server-side validation  
✅ **Statistics Dashboard**: Employee counts and department summaries  
✅ **Modern UI**: Bootstrap 5 with custom styling  
✅ **Security**: SQL injection protection with PDO prepared statements  

## Sample Data

The system includes 10 sample employees across different departments:
- IT Department
- HR Department  
- Finance Department
- Marketing Department
- Sales Department
- Operations Department

## Customization Options

### 1. Database Configuration
- Modify `config.php` for different database settings
- Add new database functions in the configuration file

### 2. Styling
- Edit `style.css` to customize colors, fonts, and layout
- Modify Bootstrap classes in `index.php` for different appearance

### 3. Functionality
- Add new fields by modifying the database table and forms
- Extend the `Employee.php` class with additional methods
- Add new pages by creating additional PHP files

### 4. Validation Rules
- Modify validation functions in `config.php`
- Add new validation rules in `script.js`

## Troubleshooting

### Common Issues:

**1. Database Connection Error**
- Check database credentials in `config.php`
- Ensure MySQL service is running
- Verify database `employee_db` exists

**2. Blank Page or PHP Errors**
- Enable error reporting by adding to `config.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```
- Check PHP error logs
- Ensure PHP PDO extension is installed

**3. Bootstrap/CSS Not Loading**
- Check internet connection (CDN links)
- Verify file paths are correct
- Clear browser cache

**4. JavaScript Functions Not Working**
- Check browser console for errors
- Ensure Bootstrap JavaScript is loading
- Verify jQuery/Bootstrap versions are compatible

### Error Checking

Add this to the top of `config.php` for debugging:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Security Notes

1. **Change default database password** in production
2. **Remove sample data** before going live
3. **Use HTTPS** in production environment
4. **Regular backups** of database recommended
5. **Keep PHP and MySQL updated**

## Support

For issues or questions:
1. Check troubleshooting section above
2. Verify all installation steps were followed
3. Check PHP and MySQL error logs
4. Ensure all required PHP extensions are installed

## System Requirements

- **Minimum PHP Version**: 7.4+
- **MySQL Version**: 5.7+ or MariaDB 10.2+
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Browser Support**: Chrome 80+, Firefox 75+, Safari 13+, Edge 80+

## Performance Tips

- Enable PHP OPcache for better performance
- Use MySQL query cache
- Optimize images and assets
- Consider using a CDN for Bootstrap files
- Implement database indexing for large datasets

---

**Installation Complete!** Your Employee Management System is ready to use.