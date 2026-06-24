# Bihar Sports Repository Management System

A comprehensive web application for managing Bihar Sports Repository operations including athlete registration, KYC management, and administrative functions.

## Features

### User Roles
- **Super Admin**: Full system access and management
- **State Admin**: State-level athlete and KYC management
- **Athlete**: Profile management and registration

### Core Modules
- **Authentication**: Multi-role login system with Google OAuth
- **Registration**: 4-step athlete registration with KYC verification
- **KYC Management**: Aadhaar-based identity verification
- **Athlete Management**: CRUD operations with state-based filtering
- **Roles & Permissions**: Granular access control system
- **Reports**: Data export and analytics
- **Import/Export**: Excel-based bulk operations

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd fms
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Storage setup**
   ```bash
   php artisan storage:link
   ```

6. **Start the application**
   ```bash
   php artisan serve
   npm run dev
   ```

## Default Credentials

### Super Admin
- Email: `admin@biharsports.in`
- Password: `admin123`

### State Admins
- State Admins will be created by Super Admin through admin panel

### Athletes
- Athletes register through the registration flow at `/registration`

## System Architecture

### Database Structure
- `super_admins`: Super administrator accounts
- `state_admins`: State-level administrators with permissions
- `athletes`: Athlete profiles and authentication
- `roles`: System roles for state admins
- `permissions`: Granular permissions system

### Security Features
- Role-based access control (RBAC)
- State-based data isolation
- Permission middleware protection
- Secure authentication flow
- Input validation and sanitization

### Key Components
- **MultiUserProvider**: Custom authentication provider
- **Middleware**: Role and permission enforcement
- **Controllers**: Business logic with security checks
- **Models**: Eloquent relationships and role methods
- **Views**: Role-based UI rendering

## Configuration

### Google OAuth Setup
1. Create Google OAuth credentials
2. Update `.env` with:
   ```
   GOOGLE_CLIENT_ID=your_client_id
   GOOGLE_CLIENT_SECRET=your_client_secret
   ```

### Database Configuration
Update `.env` with your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bihar_sports_db
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## Usage

### Admin Access
1. Login at `/admin/login`
2. Use Super Admin or State Admin credentials
3. Access role-appropriate features

### Athlete Registration
1. Visit `/registration`
2. Complete 4-step process:
   - Google OAuth login
   - Aadhaar KYC verification
   - Admin approval
   - Profile completion

### Permission Management
- Super Admin can create/manage roles
- Assign permissions to State Admins
- Permissions are enforced at route and controller level

## Development

### Code Structure
```
app/
├── Http/
│   ├── Controllers/     # Business logic
│   └── Middleware/      # Security layers
├── Models/              # Database models
└── Providers/           # Custom providers

resources/views/
├── admin/               # Admin interface
├── athlete/             # Athlete dashboard
└── layouts/             # Shared layouts

routes/
└── web.php              # Application routes
```

### Security Guidelines
- All admin routes protected by middleware
- State-based data filtering enforced
- Permission checks at multiple levels
- Input validation on all forms
- Secure file upload handling

## Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Configure proper database credentials
4. Set up SSL certificates
5. Configure web server (Apache/Nginx)
6. Run `php artisan optimize`

## Support

For technical support or feature requests, contact the development team.

## License

This project is proprietary software developed for Bihar Sports Repository.