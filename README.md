# Learning Management System (LMS)

A complete PHP-based Learning Management System built with MySQLi and CSS for educational institutions.

## 🚀 Features

### Core Functionality
- **User Management**: Admin, Instructor, and Student roles with authentication
- **Course Management**: Create, edit, and organize courses with instructors
- **Lesson Management**: Support for Video, PDF, and Quiz content types
- **Enrollment System**: Track student progress and course completion
- **Assessment System**: Quiz submissions with grading and feedback

### Technical Features
- **Complete CRUD Operations**: Create, Read, Update, Delete for all entities
- **Database Design**: 5 tables with proper relationships and constraints
- **Security**: Password hashing, input validation, SQL injection prevention
- **Responsive Design**: Mobile-friendly CSS with modern UI
- **Error Handling**: Comprehensive validation and user feedback

## 📋 Requirements Met

✅ **Database Structure**
- 5 tables: users, courses, lessons, enrollments, quiz_submissions
- Each table has 6+ columns including timestamp
- Proper foreign key relationships
- Sample data for testing

✅ **CRUD Implementation**
- Complete CRUD for all entities
- Separate PHP pages for each operation
- Organized folder structure
- External CSS styling

✅ **Technical Requirements**
- PHP with MySQLi (no PDO)
- Clean, responsive CSS design
- Proper form validation
- Security best practices

## 🛠 Installation

### Prerequisites
- PHP 7.4+ 
- MySQL/MariaDB
- Web server (Apache/Nginx)

### Setup Instructions

1. **Download/Clone** the project to your web server directory

2. **Database Setup**:
   ```bash
   # Access via browser
   http://localhost/learning-management-system/setup_database.php
   ```

3. **Access the System**:
   ```bash
   # Main dashboard
   http://localhost/learning-management-system/
   ```

### Default Login Credentials
After running setup, these sample accounts are created:

- **Admin**: admin@lms.com / admin123
- **Instructor**: instructor@lms.com / instructor123  
- **Student**: student@lms.com / student123

## 📁 Project Structure

```
learning-management-system/
├── index.php                 # Main dashboard
├── config.php                 # Database configuration
├── setup_database.php         # Database initialization
├── style.css                  # Main stylesheet
├── users/                     # User management
│   ├── index.php              # List users
│   ├── add.php                # Add user
│   └── edit.php               # Edit user
├── courses/                   # Course management
│   ├── index.php              # List courses
│   ├── add.php                # Add course
│   └── edit.php               # Edit course
├── lessons/                   # Lesson management
│   ├── index.php              # List lessons
│   ├── add.php                # Add lesson
│   └── edit.php               # Edit lesson
├── enrollments/               # Enrollment management
│   ├── index.php              # List enrollments
│   ├── add.php                # Add enrollment
│   └── edit.php               # Edit enrollment
└── quiz_submissions/          # Quiz submissions
    ├── index.php              # List submissions
    ├── add.php                # Add submission
    └── edit.php               # Edit submission
```

## 🗄 Database Schema

### Users Table
- `user_id` (PK) - Unique identifier
- `email` - Login credential
- `password_hash` - Secure password storage
- `role` - Admin/Instructor/Student
- `status` - Active/Inactive
- `created_at` - Timestamp

### Courses Table
- `course_id` (PK) - Unique identifier
- `title` - Course title
- `description` - Course overview
- `instructor_id` (FK) - References users
- `status` - Draft/Published/Archived
- `created_at` - Timestamp

### Lessons Table
- `lesson_id` (PK) - Unique identifier
- `course_id` (FK) - References courses
- `title` - Lesson title
- `content_type` - Video/PDF/Quiz
- `order_index` - Lesson sequence
- `created_at` - Timestamp

### Enrollments Table
- `enrollment_id` (PK) - Unique identifier
- `user_id` (FK) - References users
- `course_id` (FK) - References courses
- `progress_percent` - 0-100 value
- `status` - Ongoing/Completed
- `created_at` - Timestamp

### Quiz Submissions Table
- `submission_id` (PK) - Unique identifier
- `user_id` (FK) - References users
- `lesson_id` (FK) - References lessons
- `score` - Numeric grade
- `feedback` - Instructor comments
- `created_at` - Timestamp

## 🎨 UI Features

- **Modern Design**: Clean, professional interface
- **Responsive Layout**: Works on all devices
- **Dashboard**: Statistics and overview
- **Data Tables**: Sortable, organized data display
- **Forms**: Validated input with user feedback
- **Status Indicators**: Visual status badges
- **Navigation**: Intuitive menu system

## 🔒 Security Features

- **Password Hashing**: Uses PHP's password_hash()
- **Input Validation**: Comprehensive form validation
- **SQL Injection Prevention**: Prepared statements
- **XSS Protection**: htmlspecialchars() output escaping
- **Access Control**: Role-based permissions

## 📱 Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## 🚀 Usage

1. **Setup Database**: Run `setup_database.php` once
2. **Login**: Use default credentials or create new users
3. **Manage Courses**: Add courses and assign instructors
4. **Create Lessons**: Add lessons with different content types
5. **Enroll Students**: Track progress and completion
6. **Manage Assessments**: Grade quizzes and provide feedback

## 🔄 Future Enhancements

- File upload system for course materials
- Email notifications for enrollments
- Advanced reporting and analytics
- API endpoints for mobile app
- Multi-language support
- Payment integration for paid courses

## 📞 Support

For issues or questions, please refer to the documentation or contact the development team.

---

**Version**: 1.0.0  
**Last Updated**: 2025  
**License**: MIT
