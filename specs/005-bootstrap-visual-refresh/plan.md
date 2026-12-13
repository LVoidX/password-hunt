# Plan: Bootstrap Visual Refresh

Spec: [./spec.md](./spec.md)

Add a Bootstrap 5.3 dark shared layout and restyle the login, registration, and targets list views.

## Technical context

- `app/public/index.php` starts the session and routes `/login`, `/register`, `/targets`, and `POST /logout`.
- `AuthController` includes the login and registration views with `$errors`; the target controller includes the targets view with `$targets`.
- The existing views are complete HTML documents. Shared PHP view partials can be included from them without changing controllers.
- Nginx serves static files from `app/public/`. There is no existing stylesheet or JavaScript for these pages.
- The home controller writes its response directly and is out of scope; do not modify it or restyle the home page in this work.
- Views must remain presentation-only, escape dynamic HTML output with `htmlspecialchars`, and leave backend PHP and JavaScript changes to Luca.

## Target structure

- Add `app/src/Views/layout/header.php` and `app/src/Views/layout/footer.php` for shared document structure and navigation.
- Add `app/public/css/app.css` for small responsive styles that supplement Bootstrap.
- Update `app/src/Views/auth/login.php`, `app/src/Views/auth/register.php`, and `app/src/Views/targets/index.php` to use the shared layout.
- Do not change controllers, services, repositories, database files, routes, or JavaScript.

## Implementation details

- Load Bootstrap 5.3 CSS from the official CDN and set `data-bs-theme="dark"` on the document root. Do not add a JavaScript bundle or custom JavaScript.
- The header partial opens the HTML document, includes the responsive viewport and Bootstrap stylesheet, renders a semantic `<nav>`, and opens `<main>`. The footer partial closes `<main>`, renders the footer, and closes the document.
- Use a wrapping responsive navbar so navigation works on narrow screens without JavaScript. Show Home and Targets links for either session state; show Login and Register when logged out; show Logout as a POST form when logged in. Do not show a Leaderboard link until its page is available.
- Each updated view sets a page title and includes the shared header and footer. Keep existing form actions, field names, labels, validation errors, and submitted username/email values intact.
- Use Bootstrap components/classes inspired by Sign-in for authentication forms and Album for target cards. Use CSS only for supplemental responsive spacing or visual details.
- Keep target names, intros, IDs, errors, and submitted values escaped with `htmlspecialchars` using UTF-8 and quote escaping.
- Use semantic headings in order and preserve associated `<label>` elements. Any images added must have appropriate alt text; avoid decorative images unless they can be given correct alternative text.
- Future play, leaderboard, admin CRUD, and password-guide pages receive only the design direction from the spec; do not create those pages in this work.

## Implementation order

1. Add the responsive supplemental stylesheet.
2. Add the shared header and footer partials, including Bootstrap CDN, dark theme, and session-sensitive navigation.
3. Update the login and registration views to use the shared layout and Bootstrap styling.
4. Update the targets list view to use the shared layout and Bootstrap cards.
5. Verify the views, accessibility requirements, responsive behavior, and scope boundaries.

## Out of scope

- Home page restyling and `HomeController` changes.
- Play page, leaderboard, admin targets CRUD, and password guide implementation.
- Controllers, services, repositories, database changes, route changes, and JavaScript.
