## Goal

Restyle the Password Hunt pages with a responsive, accessible Bootstrap 5.3 dark theme and a shared page layout.

## Requirements

- Load Bootstrap 5.3 through a CDN and use its dark theme with `data-bs-theme="dark"`.
- Use Bootstrap's official Sign-in example as inspiration for login and registration, Album for the targets list, Dashboard for admin targets CRUD, and Headers for navigation. Keep the Cover example as inspiration for a future home/start page.
- Provide a shared layout with a header and navigation, a main content area, and a footer. Logged-out navigation includes Home, Targets, Login, and Register. Logged-in navigation includes Home, Targets, and Logout; add Leaderboard when that page is available.
- Restyle the existing login, register, and targets list pages.
- Keep the design responsive on mobile and desktop.
- Use semantic HTML, including `<nav>`, `<main>`, and headings in order.
- Meet WCAG 2.2 AA, including labels on form fields, sufficient contrast, and alt text on images.
- Keep views presentation-only, and escape all dynamic HTML output with `htmlspecialchars`.
- Establish a consistent style for planned pages: a play page with Fakebook and Onstogram posts, a guess form and hint button; a leaderboard; admin targets CRUD; and a password guide.

## Acceptance Criteria

- Bootstrap 5.3 is loaded from a CDN and the shared layout uses the dark theme.
- Login, register, and targets list use the shared layout and are restyled consistently.
- The shared header includes the specified logged-out or logged-in navigation according to the session, with main content and a footer. The Leaderboard link appears only when the page is available.
- The layout and existing pages are usable on mobile and desktop.
- The pages meet WCAG 2.2 AA: form fields have labels, the markup is semantic with headings in order, images have alt text, and text and controls have sufficient contrast for the dark theme.
- Dynamic HTML output in views is escaped with `htmlspecialchars`, and views contain no database queries.
- The planned play page, leaderboard, admin targets CRUD, and password guide follow the same visual direction.

## Out of Scope

- Controllers, services, repositories, and database changes.
- JavaScript fetch logic.
- Restyling the home page or changing `HomeController`.
