# Blood Donation Management System

A professional Laravel-based web application for managing blood donation camps, donors, and donation records.

## Features

### Camp Management
- Create and manage multiple blood donation camps
- Schedule camps with specific dates, times, and locations
- Track camp statistics including donations and blood collected
- Assign target donor goals for each camp
- Update camp status (upcoming, ongoing, completed, cancelled)

### Donor Management
- Register blood donors with comprehensive information
- Track donor eligibility based on medical criteria
- Maintain donor contact and address information
- Monitor donation history
- Automatic eligibility verification before donations

### Donation Tracking
- Record blood donations with detailed information
- Link donations to both donors and camps
- Track donation status (scheduled, completed, cancelled, rejected)
- Monitor blood units collected
- View donation history and statistics

### Professional Features
- Responsive Bootstrap 5 design
- Clean, intuitive user interface
- Form validation and error handling
- Pagination for large datasets
- Professional styling with custom CSS
- Status badges and visual indicators

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- Laravel 9.0 or higher
- MySQL or SQLite

### Setup Steps

1. **Clone or navigate to the project directory**
   ```bash
   cd c:\xampp\htdocs\project
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database** (edit `.env` file)
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=blood_donation
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Create database**
   ```bash
   mysql -u root -p -e "CREATE DATABASE blood_donation;"
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

8. **Access the application**
   - Open browser and navigate to `http://localhost:8000`

## Project Structure

```
app/
├── Models/
│   ├── Camp.php           # Camp model with relationships
│   ├── Donor.php          # Donor model with eligibility logic
│   └── Donation.php       # Donation model
└── Http/
    └── Controllers/
        ├── CampController.php       # Camp CRUD operations
        ├── DonorController.php      # Donor CRUD operations
        └── DonationController.php   # Donation CRUD operations

database/
├── migrations/
│   ├── create_camps_table.php
│   ├── create_donors_table.php
│   └── create_donations_table.php
└── seeders/
    └── DatabaseSeeder.php

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php    # Main layout template
│   ├── camps/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── show.blade.php
│   │   └── edit.blade.php
│   ├── donors/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── show.blade.php
│   │   └── edit.blade.php
│   ├── donations/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── show.blade.php
│   │   └── edit.blade.php
│   ├── dashboard.blade.php
│   └── welcome.blade.php

routes/
└── web.php              # Application routes

```

## Database Schema

### Camps Table
- id: Primary key
- name: Camp name
- description: Camp description
- location: Camp location
- start_date, end_date: Camp duration
- start_time, end_time: Operating hours
- contact_person: Contact information
- contact_email, contact_phone: Contact details
- target_donors: Target number of donors
- status: Camp status (upcoming, ongoing, completed, cancelled)
- image_url: Camp image
- timestamps: Created and updated timestamps

### Donors Table
- id: Primary key
- first_name, last_name: Donor name
- email, phone: Contact information (unique)
- date_of_birth: Age calculation
- gender: Donor gender
- blood_group: Blood type
- address, city, state, postal_code: Address details
- weight: Donor weight in kg
- is_active: Donor status
- last_donation_date: Previous donation date
- medical_history: Medical information
- consent_given: Consent status
- timestamps: Created and updated timestamps

### Donations Table
- id: Primary key
- donor_id: FK to donors
- camp_id: FK to camps
- donation_date: When donation occurred
- blood_group: Blood type collected
- units_donated: Amount collected in ml
- status: Donation status (scheduled, completed, cancelled, rejected)
- notes: Additional notes
- collection_staff: Staff member name
- timestamps: Created and updated timestamps

## Eligibility Rules

Donors are eligible to donate if:
- Age is between 18 and 65 years
- Weight is at least 45 kg
- Have given consent
- Are marked as active
- Have not donated within the required interval:
  - Male donors: 56 days minimum between donations
  - Female donors: 84 days minimum between donations

## Routes

### Camps
- GET `/camps` - List all camps
- GET `/camps/create` - Create camp form
- POST `/camps` - Store new camp
- GET `/camps/{id}` - View camp details
- GET `/camps/{id}/edit` - Edit camp form
- PUT `/camps/{id}` - Update camp
- DELETE `/camps/{id}` - Delete camp

### Donors
- GET `/donors` - List all donors
- GET `/donors/create` - Register donor form
- POST `/donors` - Store new donor
- GET `/donors/{id}` - View donor profile
- GET `/donors/{id}/edit` - Edit donor form
- PUT `/donors/{id}` - Update donor
- DELETE `/donors/{id}` - Delete donor

### Donations
- GET `/donations` - List all donations
- GET `/donations/create` - Record donation form
- POST `/donations` - Store new donation
- GET `/donations/{id}` - View donation details
- GET `/donations/{id}/edit` - Edit donation form
- PUT `/donations/{id}` - Update donation
- DELETE `/donations/{id}` - Delete donation

### Other
- GET `/` - Welcome page
- GET `/dashboard` - Dashboard with statistics

## Features in Detail

### Camp Management
- View all camps with pagination
- Filter by status (upcoming, ongoing, completed, cancelled)
- See camp statistics on camp detail page
- Track donations per camp
- Edit camp information
- Delete camps

### Donor Management
- Register new donors with validation
- View donor profile with donation history
- Track donation eligibility
- Automatic age calculation from DOB
- Medical history tracking
- Status management (active/inactive)

### Donation Recording
- Record donations with automatic donor eligibility check
- Link donations to camps
- Track donation status
- Collection staff assignment
- Add notes to donations
- View donation history per donor and camp

### Dashboard
- Quick statistics overview
- Upcoming camps list
- Recent donations list
- Navigation to management sections

## Styling

The application uses:
- Bootstrap 5 for responsive design
- Bootstrap Icons for UI elements
- Custom CSS for professional appearance
- Red color scheme for blood donation theme
- Smooth transitions and hover effects
- Mobile-friendly responsive layout

## Validation

The application includes comprehensive validation:
- Required field validation
- Email format validation
- Phone number validation
- Age validation (18-65 years)
- Weight validation (minimum 45kg)
- Date range validation (end date after start date)
- Unique email and phone constraints
- Blood group validation

## Error Handling

- Form validation error messages
- Session flash messages for success/error
- Confirmation dialogs for destructive actions
- Eligibility warning when recording donations
- Proper exception handling in controllers

## Usage Tips

1. **Start with Camps**: Create blood donation camps first
2. **Register Donors**: Register potential donors in the system
3. **Record Donations**: Record donations during or after camps
4. **Monitor Eligibility**: Check donor eligibility before recording donations
5. **Track Statistics**: Use the dashboard to monitor system metrics

## Support

For issues or questions, please refer to the code comments and laravel documentation.

## License

This project is open source and available under the MIT License.
