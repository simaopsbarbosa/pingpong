# Administrator User Management Feature

## Overview
This implementation provides complete administrator functionality for managing user accounts in the PingPong Q&A system. Administrators can search for, view, edit, create, and delete user accounts, including the ability to promote users to moderator or admin roles.

## Features Implemented

### 1. **Admin Middleware** (`app/Http/Middleware/EnsureUserIsAdmin.php`)
- Protects admin routes from unauthorized access
- Ensures only users with the 'Admin' role can access admin functionality
- Redirects non-admin users with appropriate error messages

### 2. **User Policy** (`app/Policies/UserPolicy.php`)
- Implements fine-grained authorization for user management operations
- Key policies:
  - `viewAny`: Only admins can view the user list
  - `view`: Admins can view any user; users can view their own profile
  - `create`: Only admins can create users
  - `update`: Admins can update any user; users can update their own profile
  - `delete`: Only admins can delete users (cannot delete themselves)
  - `updateRole`: Only admins can change roles (cannot change their own role)

### 3. **Admin User Controller** (`app/Http/Controllers/Admin/AdminUserController.php`)
RESTful controller with the following methods:

#### `index(Request $request)`
- Lists all users with pagination (20 per page)
- Search functionality: Search by username, email, or display name (case-insensitive)
- Filter by role: Member, Moderator, or Admin
- Ordered by newest first

#### `create()`
- Shows form for creating a new user account

#### `store(Request $request)`
- Creates a new user with validation
- Fields: username, email, display_name, role, password, bio
- Sets default reputation to 0
- Hashes password automatically

#### `show(User $user)`
- Displays detailed user information
- Shows user statistics (notifications, reputation)
- Lists recent notifications

#### `edit(User $user)`
- Shows form for editing user account
- Prevents admins from editing their own role

#### `update(Request $request, User $user)`
- Updates user information with validation
- Allows updating: username, email, display_name, role, bio, reputation, password
- Password is optional (only updates if provided)
- Enforces role change authorization

#### `destroy(User $user)`
- Deletes a user account
- Prevents admins from deleting themselves
- Shows success message after deletion

### 4. **Enhanced User Model** (`app/Models/User.php`)
Added helper methods for role checking:
- `isAdmin()`: Check if user is an administrator
- `isModerator()`: Check if user is a moderator
- `isMember()`: Check if user is a regular member
- `hasRole(string $role)`: Check for a specific role
- `canModerate()`: Check if user has moderator or admin privileges
- `notifications()`: Relationship to user notifications

### 5. **Notification Model** (`app/Models/Notification.php`)
- Model for managing user notifications
- Supports the notification relationship in User model
- Includes proper casts for boolean and datetime fields

### 6. **Admin Views**

#### User List (`resources/views/admin/users/index.blade.php`)
- Tabular view of all users
- Search bar for finding users by username, email, or display name
- Role filter dropdown
- Color-coded role badges (Admin: red, Moderator: yellow, Member: green)
- Actions: View, Edit, Delete
- Pagination controls
- "Create New User" button

#### User Details (`resources/views/admin/users/show.blade.php`)
- Comprehensive user profile view
- Displays all user information including avatar
- Statistics dashboard showing:
  - Total notifications
  - Unread notifications
  - Reputation score
- Recent notifications list
- Edit and Delete buttons
- Danger zone section for account deletion
- Prevents deletion of admin's own account

#### Create User (`resources/views/admin/users/create.blade.php`)
- Form for creating new user accounts
- Required fields: username, email, password, role
- Optional fields: display_name, bio
- Role selector (Member, Moderator, Admin)
- Validation error display
- Informational notes about account creation

#### Edit User (`resources/views/admin/users/edit.blade.php`)
- Form for editing existing user accounts
- All user fields editable
- Optional password field (only updates if filled)
- Reputation adjustment capability
- Prevents admins from changing their own role
- Warning messages for role changes
- Cancel button returns to user details

### 7. **Routes** (`routes/web.php`)
Admin routes are registered under the `/admin` prefix with the `admin.` name prefix:
- `GET /admin/users` - List users (admin.users.index)
- `GET /admin/users/create` - Show create form (admin.users.create)
- `POST /admin/users` - Store new user (admin.users.store)
- `GET /admin/users/{user}` - Show user details (admin.users.show)
- `GET /admin/users/{user}/edit` - Show edit form (admin.users.edit)
- `PUT /admin/users/{user}` - Update user (admin.users.update)
- `DELETE /admin/users/{user}` - Delete user (admin.users.destroy)

All routes are protected by `auth` and `EnsureUserIsAdmin` middleware.

### 8. **Layout Updates** (`resources/views/layouts/app.blade.php`)
- Added "Admin Panel" link in header (visible only to admins)
- Added role badge next to username showing user's current role
- Color-coded badges for quick role identification

## Database Schema Support

The implementation works with the existing database schema:
- `users` table with `role` column (UserRole ENUM: 'Member', 'Moderator', 'Admin')
- `notification` table for user notifications
- Proper foreign key relationships

## Security Features

1. **Authorization**: Policy-based authorization prevents unauthorized actions
2. **Self-Protection**: Admins cannot delete or change their own role
3. **Middleware Protection**: All admin routes require authentication and admin role
4. **Password Hashing**: Passwords are automatically hashed using Laravel's Hash facade
5. **CSRF Protection**: All forms include CSRF tokens
6. **Validation**: Comprehensive input validation on all forms

## Usage

### Accessing Admin Panel
1. Log in as a user with 'Admin' role (e.g., `admin_user` with password `1234`)
2. Click "Admin Panel" link in the header
3. You'll be directed to the user management interface

### Searching Users
- Use the search box to find users by username, email, or display name
- Filter by role using the dropdown
- Click "Search" to apply filters or "Clear" to reset

### Creating Users
1. Click "Create New User" button
2. Fill in required fields (username, email, password, role)
3. Optionally add display name and bio
4. Click "Create User"
5. New user will be created with 0 reputation

### Editing Users
1. Find the user in the list or details page
2. Click "Edit"
3. Modify any fields (password is optional)
4. Change role to promote/demote users
5. Click "Update User"

### Deleting Users
1. Find the user to delete
2. Click "Delete" in the list or details page
3. Confirm the deletion in the popup dialog
4. User will be permanently deleted

## Testing

To test the admin functionality:

```bash
# Log in as admin
Username: admin_user
Password: 1234

# Navigate to admin panel
URL: /admin/users

# Or log in as a regular user to verify access restrictions
Username: simao
Password: 1234
```

## API Alignment

This implementation aligns with the OpenAPI specification documented in `docs/a7_openapi.yaml`:
- R605: Search Users
- R606: Create User Account
- R607: View User Account
- R608: Update User Account
- R609: Delete User Account

## Future Enhancements

Potential improvements for future iterations:
1. Bulk user actions (bulk delete, bulk role change)
2. User account suspension/ban functionality
3. Activity logs for admin actions
4. Advanced filtering (by reputation range, registration date)
5. Export user list to CSV/Excel
6. Email notifications when roles are changed
7. User impersonation for debugging
8. Two-factor authentication for admins
