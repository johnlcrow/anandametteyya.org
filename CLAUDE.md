# Notes for Claude

AnandaMetteyya.org: plain PHP 8 + MySQL site, no framework. See README.md for layout and setup.

- Web root is `public/`; all requests go through `public/index.php`, and routes are defined there.
- Code lives in `src/` under the `App\` namespace (PSR-4). Keep it small and dependency-free unless a package clearly earns its place.
- Escape all output with `e()`. Send all SQL through `App\Database` prepared statements.
- Accessibility matters: semantic HTML, ordered headings, alt text, visible focus, and WCAG 2.2 AA contrast.
- Never commit `.env` or credentials.
- Check changes locally with `php -S localhost:8000 -t public public/index.php` and `php -l` on edited files.
