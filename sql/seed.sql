-- Sample content for local development.

INSERT INTO pages (slug, title, summary, body, is_published) VALUES
('sample-page',
 'Sample Page',
 'A sample page loaded from the database.',
 '<p>This page is stored in the <code>pages</code> table and served at <code>/sample-page</code>. Edit or delete it once real content is in place.</p>',
 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);
