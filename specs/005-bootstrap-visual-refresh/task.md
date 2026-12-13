# Tasks: Bootstrap Visual Refresh

Plan: [./plan.md](./plan.md) · Spec: [./spec.md](./spec.md)

## Shared layout

- [ ] Add a shared header partial with Bootstrap 5.3 CDN CSS, the dark theme, semantic navigation, and the opening `<main>` element.
- [ ] Add a shared footer partial that closes the main content and HTML document.
- [ ] Add a responsive stylesheet with supplemental styling and no custom JavaScript.
- [ ] Render Home and Targets navigation links for both session states; show Login and Register when logged out, and a POST Logout form when logged in.
- [ ] Keep the Leaderboard link out of the navigation until its page is available.

## Existing pages

- [ ] Update the login view to use the shared layout and Bootstrap styling while preserving its labels, fields, errors, and form action.
- [ ] Update the registration view to use the shared layout and Bootstrap styling while preserving its labels, fields, errors, and form action.
- [ ] Update the targets list view to use the shared layout and responsive Bootstrap cards.
- [ ] Escape all dynamic text and attribute values rendered by the updated views with `htmlspecialchars`.

## Verify

- [ ] Confirm the login, registration, and targets pages render with the shared dark layout and responsive navigation.
- [ ] Check the pages at mobile and desktop widths and verify keyboard navigation and visible focus.
- [ ] Verify WCAG 2.2 AA criteria in scope, including contrast, labels, semantic heading order, and any image alt text.
- [ ] Confirm views contain no queries or repository calls and no controllers, services, repositories, database files, routes, or JavaScript were changed.
