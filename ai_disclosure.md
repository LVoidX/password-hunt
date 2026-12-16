# AI disclosure

Throughout whole project Claude was used as guide with how to write something and how to fix bugs. However code not disclosed here was self-written. 

| Date | Tool used | What for | Where in the code |
|------|-----------|----------|-------------------|
| 2026-11-26 | Copilot | Finishing the create events table php | app/db/migrations/20261126132315_create_events_table.php |
| 2026-12-13 | Copilot | Generating targets and their stories | PasswordHuntSeeder.php |
| 2026-12-13 | Copilot | Updating project guidance and preparing the Bootstrap visual-refresh spec and plan | AGENTS.md; specs/005-bootstrap-visual-refresh/ |
| 2026-12-13 | Claude Code (Claude Opus 5.5) | Implementing the Bootstrap 5.3 dark visual refresh: shared header/footer layout, restyled login, register and targets views, supplemental stylesheet, and checking responsiveness and accessibility | app/src/Views/layout/header.php; app/src/Views/layout/footer.php; app/src/Views/auth/login.php; app/src/Views/auth/register.php; app/src/Views/targets/index.php; app/public/css/app.css; specs/005-bootstrap-visual-refresh/task.md |
