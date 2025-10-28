# TicketFlow - Twig/PHP Version

A modern ticket management web application built with PHP and Twig templating engine. This application provides a complete ticket management system with authentication, dashboard analytics, and full CRUD operations.

## 🚀 Features

### Core Functionality
- **Landing Page**: Eye-catching hero section with wavy SVG background and decorative elements
- **User Authentication**: Secure login and signup with session-based authentication
- **Dashboard**: Real-time statistics showing total, open, in-progress, and closed tickets
- **Ticket Management**: Complete CRUD operations (Create, Read, Update, Delete)
- **Form Validation**: Client-side and server-side validation with inline error messages
- **Status Management**: Color-coded ticket statuses (Open: Green, In Progress: Amber, Closed: Gray)
- **Responsive Design**: Mobile-first responsive layout that works on all devices

### Design Features
- **Max Width**: Content centered with max-width of 1440px on large screens
- **Wavy Background**: SVG wave design on hero section
- **Decorative Elements**: Circular and box-shaped decorative elements throughout
- **Card-Based Layout**: Modern card design for tickets and statistics
- **Accessibility**: Semantic HTML, proper focus states, and sufficient color contrast

## 📋 Technologies Used

### Backend
- **PHP 8.4**: Server-side programming language
- **Twig 3.x**: Modern templating engine for PHP
- **Composer**: Dependency management

### Frontend
- **Custom CSS**: Responsive design with CSS Grid and Flexbox
- **Vanilla JavaScript**: Client-side form validation and interactivity
- **SVG Graphics**: Wavy background and decorative elements

### Data Storage
- **JSON Files**: Simple file-based storage for users and tickets

## 🛠️ Setup Instructions

### Prerequisites
- PHP 8.0 or higher
- Composer

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd ticketflow-twig
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Start the development server**
   ```bash
   php -S localhost:5000 -t public
   ```

4. **Access the application**
   Open your browser and navigate to: `http://localhost:5000`

## 👤 Demo Credentials

Use these credentials to test the application:

- **Email**: demo@ticketapp.com
- **Password**: demo123

Or create your own account using the signup page.

## 📁 Project Structure

```
ticketflow-twig/
├── public/                 # Web-accessible files
│   ├── css/
│   │   └── style.css      # Main stylesheet
│   ├── js/
│   │   └── app.js         # Client-side JavaScript
│   └── index.php          # Entry point
├── src/                   # Application source code
│   ├── Controllers/       # Request handlers
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── HomeController.php
│   │   └── TicketController.php
│   ├── Middleware/        # Authentication middleware
│   │   └── AuthMiddleware.php
│   └── App.php           # Main application class
├── templates/            # Twig templates
│   ├── layouts/
│   │   └── base.html.twig
│   ├── components/
│   │   ├── navbar.html.twig
│   │   └── footer.html.twig
│   └── pages/
│       ├── landing.html.twig
│       ├── login.html.twig
│       ├── signup.html.twig
│       ├── dashboard.html.twig
│       ├── tickets.html.twig
│       ├── ticket-form.html.twig
│       └── 404.html.twig
├── data/                 # JSON data storage
│   ├── users.json
│   └── tickets.json
├── vendor/              # Composer dependencies
├── composer.json        # PHP dependencies
└── README.md           # This file
```

## 🎨 UI Components

### Layouts
- **Base Layout**: Common structure with navigation and footer
- **Navbar**: Responsive navigation with user greeting and authentication links
- **Footer**: Site-wide footer with contact information

### Pages
1. **Landing Page**: Hero section with wavy background, features grid, and call-to-action
2. **Login Page**: Authentication form with validation and demo credentials
3. **Signup Page**: User registration with password confirmation
4. **Dashboard**: Statistics cards showing ticket counts by status
5. **Tickets List**: Grid of ticket cards with status badges and action buttons
6. **Ticket Form**: Create/edit form with validation for title, description, status, and priority

### Components
- **Status Badges**: Color-coded badges for ticket statuses
- **Stat Cards**: Dashboard cards with icons and statistics
- **Toast Notifications**: Success and error messages
- **Form Validation**: Inline error messages and field highlighting

## 🔐 Authentication & Security

### Session Management
- Sessions stored in `$_SESSION` with `ticketapp_session` token
- Secure password hashing using PHP's `password_hash()` and `password_verify()`
- Protected routes redirect unauthorized users to login page

### Route Protection
- Dashboard and ticket pages require authentication
- Middleware checks for valid session before allowing access
- Session expiration messages for unauthorized access

## ✅ Data Validation

### Required Fields
- **Title**: Required for all tickets
- **Status**: Must be one of: `open`, `in_progress`, `closed`

### Validation Rules
- Email must be valid format
- Passwords must be at least 6 characters
- Password confirmation must match
- Status values are strictly validated

### Error Handling
- Inline error messages below form fields
- Toast notifications for success/error feedback
- Clear, descriptive error messages
- Server-side and client-side validation

## 🎨 Design Consistency

### Color Scheme
- **Primary**: Indigo (#4f46e5)
- **Success/Open**: Green (#10b981)
- **Warning/In Progress**: Amber (#f59e0b)
- **Danger/Error**: Red (#ef4444)
- **Neutral/Closed**: Gray (#6b7280)

### Layout Rules
- Max width: 1440px (centered on large screens)
- Consistent padding and spacing
- Card-based design with shadows
- Rounded corners (0.5rem - 1.5rem)
- Responsive grid layouts

### Accessibility Features
- Semantic HTML5 elements
- Proper heading hierarchy
- Focus states on interactive elements
- Sufficient color contrast ratios
- Alt text for decorative elements
- Keyboard navigation support

## 🔄 Ticket CRUD Operations

### Create
- Navigate to `/tickets/create`
- Fill in title (required), description, status (required), and priority
- Validation ensures required fields are filled
- Success message on creation

### Read
- View all tickets at `/tickets`
- Tickets displayed as cards with status badges
- Sorted by creation date (newest first)
- Empty state shown when no tickets exist

### Update
- Click "Edit" button on any ticket card
- Modify fields and submit
- Validation applied on update
- Success notification on save

### Delete
- Click "Delete" button on ticket card
- Confirmation dialog prevents accidental deletion
- Ticket removed from system
- Success message displayed

## 📱 Responsive Breakpoints

- **Mobile**: < 768px (single column layout)
- **Tablet**: 768px - 1024px (2-3 column grid)
- **Desktop**: > 1024px (multi-column grid with max-width constraint)

## 🐛 Known Issues

None at this time. If you encounter any issues, please report them.

## 📝 Development Notes

### State Management
- User sessions managed via PHP `$_SESSION` superglobal
- Tickets and users stored in JSON files in `data/` directory
- Auto-increment IDs for new records

### Routing
- Simple router in `App.php` using `switch` statement
- Route matching with regex for dynamic parameters
- Middleware applied to protected routes

### Templating
- Twig templates provide separation of concerns
- Template inheritance for consistent layout
- Components for reusable UI elements

## 🚀 Future Enhancements

- Pagination for large ticket lists
- Search and filter functionality
- Ticket assignment to multiple users
- Email notifications
- File attachments
- Ticket comments and activity log
- Export tickets to CSV/PDF
- Database migration (SQLite/MySQL)

## 📄 License

This project is created for educational purposes.

## 👥 Contributing

This is a demonstration project. Feel free to fork and modify for your own use.

---

**Built with ❤️ using PHP and Twig**
