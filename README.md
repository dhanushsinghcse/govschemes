# GovSchemes — Government Schemes Portal

A web-based Government Schemes Portal built with PHP and MySQL, designed to help citizens discover government schemes, submit applications online, track application status, and allow administrators to manage schemes, users, applications, and contact inquiries.

## Key Features

### Citizen & Public Portal
- **Scheme Discovery (`index.php`, `schemes.php`, `scheme-detail.php`)**: Browse available government schemes and view full details for each scheme.
- **Authentication & Password Recovery (`register.php`, `login.php`, `logout.php`, `forgot_password.php`, `reset_password.php`)**: Register new accounts, sign in and out, and recover or reset forgotten passwords.
- **User Dashboard & Account Settings (`user/dashboard.php`, `user/profile.php`, `user/change-password.php`)**: View account activity, update profile information, and change passwords.
- **Applications & Tracking (`user/apply.php`, `user/my-applications.php`)**: Apply for eligible schemes and monitor submitted applications.
- **Contact & Utilities (`contact.php`, `cal.php`)**: Send inquiries through the contact page and access built-in tools.

### Admin Panel
- **Admin Dashboard (`admin/dashboard.php`)**: Monitor platform activity and key records.
- **Scheme Management (`admin/schemes.php`, `admin/add-scheme.php`, `admin/edit-scheme.php`)**: Add new schemes, list existing ones, and edit scheme details.
- **Application Management (`admin/applications.php`, `admin/view-application.php`)**: Review submitted applications and inspect individual application details.
- **User & Contact Management (`admin/users.php`, `admin/contacts.php`)**: Manage registered users and view messages submitted via the contact form.

## Tech Stack
- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS (`assets/css/style.css`), JavaScript (`assets/js/validate.js`)
- **Local Development Environment**: [Laragon](https://laragon.org/)

## Folder Structure

```text
govschemes/
├── admin/
│   ├── add-scheme.php
│   ├── applications.php
│   ├── contacts.php
│   ├── dashboard.php
│   ├── edit-scheme.php
│   ├── schemes.php
│   ├── users.php
│   └── view-application.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── validate.js
├── includes/
│   ├── config.php
│   ├── db.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── user/
│   ├── apply.php
│   ├── change-password.php
│   ├── dashboard.php
│   ├── my-applications.php
│   └── profile.php
├── cal.php
├── contact.php
├── forgot_password.php
├── index.php
├── login.php
├── logout.php
├── register.php
├── reset_password.php
├── scheme-detail.php
└── schemes.php
