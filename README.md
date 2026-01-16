# Zanaka Global Academy - Student Learning Platform

A modern Laravel-based learning management system designed for Zanaka Global Academy, featuring course management with preview image support for an enhanced visual learning experience.

## Features

### 🎓 Course Management
- **Create & Edit Courses**: Full CRUD operations for managing educational courses
- **Preview Images**: Upload and display attractive preview images for each course
- **Course Information**: Track instructor names, duration, descriptions, and publication status
- **Responsive Design**: Beautiful gradient-based UI that works on all devices

### 📚 Lesson Management
- **Structured Lessons**: Organize course content into ordered lessons
- **Lesson Details**: Track lesson titles, content, duration, and video URLs
- **Visual Indicators**: Clear lesson numbering and duration display

### 🎨 User Interface
- **Modern Design**: Purple gradient theme with clean, professional styling
- **Interactive Cards**: Hover effects and smooth transitions
- **Emoji Icons**: Friendly visual elements throughout the interface
- **Responsive Layout**: Grid-based course display that adapts to screen size

## Screenshots

### Course Listing Page
![Courses Index](https://github.com/user-attachments/assets/a757370a-5ffb-45b0-b1f1-c8547028f920)
*Browse all available courses with preview images and key information*

### Course Details Page
![Course Details](https://github.com/user-attachments/assets/eb74d226-edde-4a01-b17f-70d90fa55824)
*View comprehensive course information including lessons and metadata*

### Create Course Form
![Create Course](https://github.com/user-attachments/assets/05f7857e-789f-4ab6-a916-938844888bdf)
*Easy-to-use form for creating new courses with preview image upload*

## Technology Stack

- **Framework**: Laravel 12.x
- **PHP**: 8.3
- **Database**: SQLite (easily switchable to MySQL/PostgreSQL)
- **Frontend**: Blade Templates with custom CSS
- **File Storage**: Laravel Storage (local disk)

## Installation

### Prerequisites
- PHP 8.3 or higher
- Composer
- SQLite or MySQL/PostgreSQL

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/zanaka-global-academy-company/zanaka-app.git
   cd zanaka-app
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed --class=CourseSeeder
   ```

5. **Create storage link**
   ```bash
   php artisan storage:link
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

7. **Access the application**
   Open your browser and visit: `http://localhost:8000`

## Database Structure

### Courses Table
- `id`: Primary key
- `title`: Course title
- `description`: Course description
- `preview_image`: Path to preview image
- `instructor`: Instructor name
- `duration_hours`: Course duration in hours
- `is_published`: Publication status
- `timestamps`: Created/updated timestamps

### Lessons Table
- `id`: Primary key
- `course_id`: Foreign key to courses
- `title`: Lesson title
- `content`: Lesson content
- `preview_image`: Path to lesson preview image
- `order`: Lesson order in course
- `duration_minutes`: Lesson duration
- `video_url`: Optional video URL
- `timestamps`: Created/updated timestamps

## Usage

### Creating a Course
1. Click "Add Course" in the navigation
2. Fill in the course details
3. Upload a preview image (optional)
4. Check "Publish immediately" if ready to publish
5. Click "Create Course"

### Viewing Courses
- Browse all published courses on the homepage
- Click "View Course" to see detailed information
- See associated lessons and course metadata

### Editing Courses
- Click "Edit" on any course card or detail page
- Update course information and preview image
- Save changes to update the course

## File Storage

Preview images are stored in:
- **Storage Location**: `storage/app/public/courses/`
- **Public Access**: `public/storage/courses/`

The symbolic link is created automatically with `php artisan storage:link`.

## Sample Data

The application includes a seeder with 6 sample courses covering:
- Web Development
- Data Science
- Digital Marketing
- Mobile App Development
- Graphic Design
- Business Analytics

Run `php artisan db:seed --class=CourseSeeder` to populate sample data.

## Customization

### Changing Colors
Edit the gradient colors in the Blade templates:
- Layout header: `resources/views/layouts/app.blade.php`
- Course cards: `resources/views/courses/index.blade.php`

### Adding Features
The application is built with extensibility in mind:
- Add user authentication with Laravel Breeze/Jetstream
- Implement enrollment system
- Add progress tracking
- Include quiz/assessment features
- Integrate video streaming services

## Contributing

This project is maintained for Zanaka Global Academy. For contributions:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For questions or support, please contact Zanaka Global Academy.

---

**Built with ❤️ for Zanaka Global Academy - Empowering students through quality education**
