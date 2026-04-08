# Praktix - Modern Educational Platform

A rebuilt version of Praktix with improved UI/UX, clean PHP architecture, and dynamic content management.

![Praktix](https://via.placeholder.com/1200x600?text=Praktix+Platform)

## 🎯 Project Overview

This is a modernized rebuild of the Praktix website focusing on:
- **Clean Architecture** — Separation of concerns with reusable components
- **Dynamic Content** — Programs stored in MySQL, not hardcoded
- **Modern UI** — Professional design using Bootstrap 5 with custom CSS
- **Responsive Design** — Mobile-first approach, works on all devices
- **Performance** — Optimized images, clean code, fast loading times

## 📁 Project Structure

```
praktix-rebuild/
├── index.php                 # Homepage
├── programs.php              # Programs listing (filterable)
├── program-detail.php        # Individual program page
│
├── config/
│   └── database.php          # Database connection
│
├── includes/
│   ├── header.php            # Navigation (reusable)
│   ├── footer.php            # Footer (reusable)
│   └── functions.php         # Helper functions
│
├── css/
│   └── style.css             # Custom styles + Bootstrap overrides
│
├── js/
│   └── main.js               # Interactive features
│
├── database/
│   └── schema.sql            # Database setup
│
└── README.md                 # This file
```

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- XAMPP/WAMP/LAMP stack OR web hosting with PHP + MySQL

### Local Setup (XAMPP)

1. **Download & Install XAMPP**
   - Visit https://www.apachefriends.org/
   - Install on your system

2. **Clone/Copy Project**
   ```bash
   # Copy the praktix-rebuild folder to:
   # Windows: C:\xampp\htdocs\
   # Mac: /Applications/XAMPP/htdocs/
   # Linux: /opt/lampp/htdocs/
   ```

3. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL

4. **Create Database**
   - Open http://localhost/phpmyadmin/
   - Create new database: `praktix_db`
   - Import `database/schema.sql` file
   - This creates the `programs` table with sample data

5. **Update Database Credentials** (if needed)
   - Edit `config/database.php`
   - Default is:
     ```php
     $host = 'localhost';
     $user = 'root';
     $password = '';  // Empty for default XAMPP
     $database = 'praktix_db';
     ```

6. **Visit Website**
   - Open http://localhost/praktix-rebuild/
   - You should see the homepage!

### Online Hosting Setup (Infinityfree/000webhost)

1. **Upload Files**
   - Use FTP to upload all files to your `public_html` folder

2. **Create Database**
   - Use hosting panel to create MySQL database
   - Import `database/schema.sql` file

3. **Update Config**
   - Edit `config/database.php` with hosting credentials
   - Hosting provider will give you these details

4. **Visit Site**
   - Your website is now live!

## 🎨 Features & Improvements

### UI/UX Improvements Over Original
✅ **Better Layout** — Cleaner spacing, modern grid system
✅ **Improved Typography** — Clear hierarchy with better fonts
✅ **Modern Components** — Card-based design, smooth transitions
✅ **Better Navigation** — Sticky navbar, smooth scrolling
✅ **Responsive Design** — Optimized for mobile, tablet, desktop
✅ **Category Filtering** — Browse programs by category
✅ **Enhanced Forms** — Better input styling and validation ready

### Technical Improvements
✅ **MVC-Style Architecture** — Separation of database, logic, and views
✅ **Reusable Components** — Header/footer included once, used everywhere
✅ **Clean PHP Code** — Comments, organized functions, no hardcoding
✅ **Database-Driven** — Programs pulled from MySQL, easy to add more
✅ **Security** — Input sanitization, prepared statements
✅ **Performance** — Optimized CSS/JS, efficient database queries

## 📝 Database Schema

### Programs Table
```sql
CREATE TABLE programs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  category VARCHAR(100) NOT NULL,
  duration VARCHAR(50) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  image_url VARCHAR(255),
  short_description VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Sample Data Included
- Web Development Basics
- Advanced PHP & Laravel
- React.js Masterclass
- Full Stack Web App Development
- Python for Data Science
- Database Design & SQL

## 🔧 Key PHP Functions

### In `includes/functions.php`

```php
getAllPrograms()              // Get all programs from DB
getProgramById($id)           // Get specific program
getProgramsByCategory($cat)   // Filter by category
getCategories()               // Get all unique categories
formatPrice($price)           // Format to EUR currency
```

### How It Works
1. Each page includes `header.php` (navigation)
2. Each page includes `footer.php` (footer)
3. Each page includes `functions.php` (database functions)
4. Functions query MySQL and return data
5. Data is displayed using Bootstrap HTML/CSS

## 📱 Pages Overview

### Homepage (`index.php`)
- Hero section with CTA
- Featured programs section (first 3)
- "Why Praktix?" section
- CTA to browse all programs

### Programs Listing (`programs.php`)
- All programs in grid layout
- Category filter buttons
- Each program shows:
  - Image
  - Title
  - Short description
  - Category badge
  - Duration
  - Price
  - "View Details" button

### Program Detail (`program-detail.php`)
- Full program information
- Large hero section
- Complete description
- "What You'll Learn" section
- Prerequisites
- Sidebar with:
  - Category
  - Duration
  - Price
  - Enrollment button
  - Wishlist button
  - Share options
- Related programs section

## 🎓 How to Add More Programs

1. **Option A: Using phpMyAdmin**
   - Go to http://localhost/phpmyadmin/
   - Select `praktix_db` → `programs` table
   - Click "Insert" and add new row

2. **Option B: Direct SQL**
   ```sql
   INSERT INTO programs 
   (title, description, category, duration, price, image_url, short_description) 
   VALUES 
   ('Course Title', 'Full description...', 'Category', '8 weeks', 99.99, 'image_url', 'Short desc');
   ```

3. **All fields needed:**
   - `title` — Program name
   - `description` — Full detailed description
   - `category` — Web Development, Backend, Frontend, etc.
   - `duration` — "8 weeks", "12 weeks", etc.
   - `price` — Cost in EUR (decimal)
   - `image_url` — URL to image (can use placeholder)
   - `short_description` — One-liner description

## 🛠️ Customization Guide

### Change Colors
Edit `css/style.css`, modify CSS variables:
```css
:root {
    --primary-color: #007bff;      /* Main color */
    --secondary-color: #6c757d;    /* Secondary */
}
```

### Change Branding
- `includes/header.php` — Update navbar brand
- `includes/footer.php` — Update footer info
- `index.php` — Update hero text

### Add New Pages
1. Create `newpage.php`
2. Include header: `<?php require_once __DIR__ . '/includes/header.php'; ?>`
3. Your HTML content
4. Include footer: `<?php require_once __DIR__ . '/includes/footer.php'; ?>`

## 🔐 Security Notes

✅ **Input Sanitization** — Uses `htmlspecialchars()` and `real_escape_string()`
⚠️ **For Production:**
- Use prepared statements: `$stmt = $conn->prepare(...)`
- Never trust user input
- Add authentication/login system
- Use HTTPS
- Hide database credentials
- Regular backups

## 📊 Performance Optimizations

1. **CSS Framework** — Bootstrap CDN (cached globally)
2. **Images** — Using placeholder service, can replace with optimized images
3. **Database** — Indexed primary key, efficient queries
4. **Code** — No unnecessary loops, clean PHP

## 🚀 Deployment

### To Go Live:
1. Get web hosting with PHP + MySQL
2. Upload all files via FTP
3. Create database, import schema.sql
4. Update database credentials in config/database.php
5. Set proper file permissions (usually automatic)

### Recommended Hosting:
- Infinityfree.net (free, good for learning)
- 000webhost.com (free with ads)
- Heroku + Cleardb (free tier)
- AWS, DigitalOcean (paid, more reliable)

## 📈 Future Enhancements

Possible additions (not in scope of this rebuild):
- User authentication system
- Shopping cart & payment processing
- User dashboard with progress tracking
- Email notifications
- Admin panel for content management
- Student reviews & ratings
- Certificate generation
- Video hosting integration

## 🐛 Troubleshooting

### "Connection failed: Unknown database host"
- Check database credentials in `config/database.php`
- Make sure MySQL is running
- Check database name is correct

### Images not loading
- Images use placeholder.com URLs
- Replace with actual image paths
- Ensure image URLs are accessible

### Database not created
- Open phpMyAdmin at http://localhost/phpmyadmin/
- Import `database/schema.sql` manually
- Or run SQL queries directly

### 404 Not Found
- Make sure all files are in correct folder
- Check file permissions (755 for folders, 644 for files)
- Verify .php files have <?php ?> tags

## 📚 Learning Resources

- **PHP Documentation:** https://www.php.net/docs.php
- **MySQL Tutorial:** https://www.mysqltutorial.org/
- **Bootstrap 5:** https://getbootstrap.com/docs/5.0/
- **MDN Web Docs:** https://developer.mozilla.org/

## 📄 License

This is a demonstration project for educational purposes.

## 👨‍💻 Author

Built by Nii Ofei Dodoo as a technical evaluation project for Praktix.

---

**Questions or Issues?** Check the code comments for detailed explanations of how everything works!
