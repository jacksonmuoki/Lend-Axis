# LendAxis System Administrator Dashboard & Navigation

## Implementation Specification

**Project:** LendAxis\
**Framework:** Laravel 13, PHP 8.5, Blade, Tailwind CSS, Alpine.js,
Vite\
**Authorization:** Spatie Laravel Permission\
**Primary administrator role:** `super_admin`

------------------------------------------------------------------------

## 1. Objective

Implement a dedicated System Administrator dashboard for LendAxis.

The `super_admin` must have a separate administration area and see its
navigation links. All other users must not see System Administration
navigation links. Hiding navigation is not sufficient security: every
administration route and action must also be protected by server-side
authorization.

This is a single-company microfinance application. Preserve the existing
organisation structure:

**Company → Region → Area → Branch**

Do not introduce multi-tenancy.

## 2. Required behaviour

### 2.1 Dedicated dashboard

Create a dedicated route and page:

-   URL: `/admin/dashboard`
-   Route name: `admin.dashboard`
-   Controller: `SystemAdminDashboardController` (or an equivalent
    existing controller if one already exists)
-   Access: `super_admin` only

The page should be distinct from the normal operational dashboard. It
should provide a central entry point to administration features and may
show high-level system indicators such as total users, active users,
pending invitations, and recent administrative activity when reliable
data sources exist.

Do not expose sensitive credentials, password values, OTP secrets, or
recovery codes on the dashboard.

### 2.2 Navigation visibility

Add a dedicated **System Administration** navigation group to the main
application layout/sidebar.

Show the group only when the authenticated user has the `super_admin`
role.

Suggested navigation links:

  ------------------------------------------------------------------------
  Label                   Suggested URL            Purpose
  ----------------------- ------------------------ -----------------------
  Admin Dashboard         `/admin/dashboard`       Administration overview

  User Management         `/admin/users`           Create and manage user
                                                   accounts

  Roles & Permissions     `/admin/roles`           Manage access roles and
                                                   permissions

  OTP & Security          `/admin/security/otp`    Configure user OTP
                                                   policies

  Audit Logs              `/admin/audit-logs`      Review
                                                   administrative/system
                                                   events

  Email History           `/admin/email-history`   Review invitation,
                                                   reset and OTP email
                                                   events

  System Settings         Existing settings route  Manage permitted global
                                                   settings
  ------------------------------------------------------------------------

Use existing routes and pages where they already exist. Do not create
duplicate pages or route names. If a feature is not implemented yet,
either omit its link until available or create a clearly labelled
placeholder page; do not link to a broken route.

For every non-`super_admin` user:

-   Do not render the System Administration group.
-   Do not render any admin-only links elsewhere in the sidebar or
    navigation.
-   Keep their normal operational navigation unchanged, subject to their
    existing permissions.

Use Blade authorization directives or an equivalent server-side
condition, for example:

``` blade
@role('super_admin')
    {{-- System Administration navigation --}}
@endrole
```

If the project uses a different guard, ensure the role check uses the
correct guard. Do not rely on CSS or JavaScript to hide administrator
links.

### 2.3 Route and action protection

Protect all `/admin/*` routes with authentication and a server-side role
or permission middleware.

Example:

``` php
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [SystemAdminDashboardController::class, 'index'])
            ->name('dashboard');
    });
```

This is an example, not an instruction to duplicate existing route
groups. Inspect `routes/web.php` first and integrate with its existing
middleware, guard, naming and route conventions.

Requirements:

-   Unauthenticated users must be sent through the existing login flow.
-   Authenticated users without `super_admin` must receive HTTP 403 (or
    the application's established unauthorized response).
-   Protect controller actions and data endpoints as well as page
    routes.
-   Do not treat a hidden navigation link as authorization.
-   Do not grant `super_admin` privileges to other roles to make the
    page work.

### 2.4 User administration capabilities

The System Administrator area should support:

-   List, search, filter and paginate users.
-   Create a user and send an invitation email.
-   Send a secure, expiring password-creation link to a new user.
-   Resend a pending invitation.
-   Send a secure password-reset email to an existing user.
-   Activate, deactivate, suspend and reactivate accounts.
-   Assign and update roles and permissions.
-   Assign region, area and branch according to the existing hierarchy.
-   View account status, password setup status and last login where
    tracked.
-   Force a password change at next login.
-   Revoke active sessions where session storage and the authentication
    architecture support it.

Never display, email, log, or allow an administrator to retrieve a
user's password. Use Laravel's password broker or another secure,
expiring, single-use token flow. Do not invent a separate plaintext
password mechanism.

Prevent dangerous administrative actions, including disabling or
demoting the current account in a way that locks out the system, and
removing or disabling the last active super administrator.

### 2.5 OTP and two-factor policy

Provide an OTP policy per user with exactly these policy choices:

1.  **Required** --- the user must complete OTP verification before
    reaching the authenticated application.
2.  **Optional** --- the user may enrol in or disable OTP according to
    the application's self-service policy.
3.  **Disabled** --- OTP is unavailable for that user.

Display the policy and the user's actual enrolment/verification status
separately. A policy of `Required` does not mean the user is already
enrolled or verified.

Support:

-   Email OTP.
-   SMS OTP only when a working SMS provider is configured.
-   Configurable code expiry.
-   Resend throttling and attempt limits.
-   Secure recovery and administrator-assisted recovery.
-   Audit records for policy changes, enrolment, successful
    verification, failed attempts, recovery and administrative resets.

Security requirements:

-   Enforce required OTP in the authentication flow before granting
    access to protected application pages.
-   Do not mark the login as fully authenticated for protected
    application access until required verification is complete. Use a
    carefully designed pending-authentication state or equivalent.
-   Store OTP values securely (prefer a hash; never store plaintext
    codes).
-   Make codes short-lived, single-use, rate-limited and bound to the
    intended user and authentication attempt.
-   Never log OTP values, recovery codes, or OTP secrets.
-   Do not reveal whether an email or phone belongs to an account in
    public password/OTP request flows.
-   Require recent authentication or an equivalent secure confirmation
    for sensitive changes.
-   Do not silently downgrade a required policy when delivery fails.
    Provide a controlled recovery process and audit it.

### 2.6 Audit and email history

Record administrator actions with:

-   Acting administrator.
-   Target user or affected resource.
-   Action/event type.
-   Timestamp.
-   Result (success/failure where appropriate).
-   IP address and user-agent where appropriate.
-   Relevant before/after metadata, excluding secrets.

Track email events such as invitation, password reset and OTP delivery
attempts. Store delivery status and provider reference where available.
Never store email credentials, reset tokens, OTP codes or other secrets
in audit records.

Keep loan approval history (`loan_application_approval_logs`) separate
from general system audit logs. Do not repurpose or overwrite the loan
approval history.

## 3. Permissions and role boundaries

-   `super_admin`: full access to the System Administrator area.
-   `operations_manager`: no System Administration navigation and no
    access to `/admin/*`, unless a specific, separately approved
    non-admin permission is intentionally introduced.
-   `regional_manager`, `area_manager`, `branch_manager`,
    `loan_officer`, `accountant` and other operational roles: no System
    Administration navigation and no access to `/admin/*`.

Do not change existing operational role permissions or
branch/area/region scoping as a side effect of this feature.

Use Spatie Permission consistently with the application's configured
guard. If granular permissions are used inside the admin area, ensure
the route-level policy still prevents non-administrators from entering
the area.

## 4. UI and design requirements

-   Follow the existing Customers page visual language.
-   Use the application's existing Blade layout and sidebar; do not
    create a second unrelated layout unless the project architecture
    requires it.
-   Respect the current light/dark theme and the `lendaxis-theme`
    preference.
-   Reuse existing CSS variables, spacing, typography, buttons, cards,
    form controls and responsive breakpoints.
-   Keep the interface responsive for desktop, tablet and mobile.
-   Provide clear validation messages, success/error feedback, loading
    states and confirmation for destructive actions.
-   Use accessible labels, keyboard navigation and visible focus states.
-   Do not introduce a new CSS framework or replace the existing
    navigation system.

## 5. Suggested routes

Adapt these to existing route conventions and controllers. Do not
register duplicate routes.

  ---------------------------------------------------------------------------------------------------------
  Method            URI                                    Route name                     Purpose
  ----------------- -------------------------------------- ------------------------------ -----------------
  GET               `/admin/dashboard`                     `admin.dashboard`              Admin overview

  GET               `/admin/users`                         `admin.users.index`            User list

  GET/POST          `/admin/users/create`                  `admin.users.create` /         Create user
                                                           `admin.users.store`            

  GET               `/admin/users/{user}/edit`             `admin.users.edit`             Edit user

  PUT/PATCH         `/admin/users/{user}`                  `admin.users.update`           Update user

  POST              `/admin/users/{user}/invite`           `admin.users.invite`           Send/resend
                                                                                          invitation

  POST              `/admin/users/{user}/password-reset`   `admin.users.password-reset`   Send reset email

  PATCH             `/admin/users/{user}/status`           `admin.users.status`           Change account
                                                                                          status

  PATCH             `/admin/users/{user}/otp-policy`       `admin.users.otp-policy`       Change OTP policy

  GET               `/admin/roles`                         `admin.roles.index`            Roles and
                                                                                          permissions

  GET               `/admin/security/otp`                  `admin.otp.index`              OTP policy
                                                                                          overview

  GET               `/admin/audit-logs`                    `admin.audit-logs.index`       Audit history

  GET               `/admin/email-history`                 `admin.email-history.index`    Email events
  ---------------------------------------------------------------------------------------------------------

Use POST/PATCH/PUT with CSRF protection for state-changing operations.
Avoid state changes through GET requests.

## 6. Implementation sequence

1.  Inspect the existing `User` model, migrations, authentication
    controllers, password broker configuration, mail configuration,
    sidebar/layout, routes and Spatie roles.
2.  Identify existing user-management, settings, audit and OTP
    functionality. Reuse it; do not duplicate it.
3.  Add only the necessary database migrations and model fields/tables.
4.  Implement secure invitation and password-reset workflows using
    Laravel's supported mechanisms.
5.  Implement per-user OTP policy and the login-time enforcement flow.
6.  Implement the System Administrator dashboard and supporting pages.
7.  Add server-side route/controller authorization.
8.  Add the role-conditional sidebar navigation.
9.  Add audit and email event recording.
10. Test all roles, login paths, account states and security edge cases.

Do not overwrite existing files blindly. Read each current file before
proposing a replacement, preserve unrelated logic, and provide complete
replacement files when a replacement is necessary.

## 7. Acceptance criteria

The feature is complete only when all of the following pass:

### Navigation and access

-   [ ] A `super_admin` sees the System Administration navigation group.
-   [ ] A `super_admin` can open `/admin/dashboard`.
-   [ ] Every non-super-admin role sees no System Administration links.
-   [ ] A non-super-admin who manually enters `/admin/dashboard`
    receives 403.
-   [ ] A non-super-admin cannot invoke admin actions through direct
    HTTP requests.
-   [ ] Existing operational navigation and dashboards still work.

### User and password workflows

-   [ ] Admin can create a user without setting or viewing a plaintext
    password.
-   [ ] New user receives a secure password-creation invitation.
-   [ ] Invitation expires and cannot be reused.
-   [ ] Admin can resend an invitation.
-   [ ] Admin can send a password-reset email to an existing user.
-   [ ] Account activation/deactivation and role assignment are
    correctly enforced.
-   [ ] Last active super administrator cannot be accidentally removed
    or disabled.

### OTP

-   [ ] Required OTP blocks access to protected pages until successful
    verification.
-   [ ] Optional OTP can be enabled and disabled according to policy.
-   [ ] Disabled OTP cannot be used to bypass the policy.
-   [ ] Email OTP works end-to-end.
-   [ ] SMS OTP is offered only when configured and operational.
-   [ ] Expiry, resend throttling and attempt limits work.
-   [ ] Codes are single-use and are never stored or logged in
    plaintext.
-   [ ] Recovery is secure and creates an audit event.
-   [ ] OTP policy and enrolment status are displayed separately.

### Audit, email and regression

-   [ ] Administrator changes are recorded with actor, target, action
    and timestamp.
-   [ ] Invitation, reset and OTP email attempts are traceable without
    storing secrets.
-   [ ] Loan approval logs remain intact and separate.
-   [ ] Existing login, password reset, roles, permissions and
    operational workflows continue to work.
-   [ ] Tests cover unauthorized access and critical security cases.

## 8. Final delivery expected from the implementer

Provide:

1.  A concise list of files created or modified.
2.  Complete code for new or replaced files.
3.  Migrations and exact commands to run them.
4.  Any required mail/SMS configuration keys, documented without
    exposing real credentials.
5.  Tests and their results.
6.  A short manual test checklist for each role.

**Important:** Do not claim the feature is complete until the backend
authorization, OTP login enforcement, email workflows and acceptance
tests have all been implemented and verified.
