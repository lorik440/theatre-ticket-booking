# theatre-ticket-booking
Theatre ticket booking web app built with PHP, MySQL (PDO), HTML, CSS and JavaScript. Includes role-based login, stored procedures, triggers, file upload and an admin panel.



### Planed project structure

```
theatre-tickets/
├── index.php                  home: upcoming performances (planned)
├── shows.php                  list/filter of plays (planned)
├── show-details.php           one play + its performances (planned)
├── buy-ticket.php             ticket purchase form + handler (planned)
├── my-tickets.php             the logged-in user's bookings (planned)
├── login.php / logout.php / register.php        (planned)
├── contact.php / about.php                      (planned)
├── 403.php / 404.php                            (planned)
├── admin/                                       (planned)
│   ├── shows-manage.php       CRUD for plays + poster upload
│   ├── performances-manage.php
│   ├── bookings-list.php
│   └── audit-history.php      reads auditi_rezervimeve
├── includes/                                    (planned, shared code)
│   ├── header.php  menu.php  footer.php
│   ├── auth.php               session start, login checks, role checks, CSRF
│   ├── functions.php          e() escape helper, small utilities
│   ├── filters.php            input validation with filter_var
│   ├── crypto.php             encrypt/decrypt ticket code
│   ├── file-tools.php         read/write text files, validated upload
│   └── error-handler.php      error + exception handlers, logging
├── config/
│   ├── database.php           PDO connection (exists)
│   └── .htaccess              denies direct web access (exists)
├── database/                  SQL scripts, run in order (exist)
├── data/                      about.txt, messages.txt, receipts/ (text files written/read by PHP)
├── uploads/posters/           uploaded poster images
├── assets/css/style.css  assets/js/main.js      (planned)
├── tests/                     run-tests.php + checklist.md (planned)
└── tools/create-user.php      CLI: create a user with a random password (exists)
```
 


### Planed Features
- Role-based login system (Admin, User)
- Admin panel for managing shows, bookings, and users
- User panel for browsing shows and booking tickets
- File upload for show images
- Stored procedures and triggers for database operations
- Responsive design for mobile and desktop devices
- Input validation and error handling
- Secure password hashing and authentication
- Database connection using PDO for secure and efficient database interactions
- Search functionality for shows and bookings
- Pagination for show listings and booking history
- Email notifications for booking confirmations and cancellations
- User-friendly interface with intuitive navigation

### Booking Rules
The proposed MVP booking behavior and its database responsibilities are documented in
[docs/booking-rules.md](docs/booking-rules.md).
