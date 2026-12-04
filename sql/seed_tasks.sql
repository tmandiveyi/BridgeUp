-- Example tasks for the BridgeUp tasks module.
-- Requires sql/seed.sql to have populated NGO users and the listed skills.
-- Run once after the main seed file; task-specific location is shown from ngo_profiles.location.
USE bridgeup;

INSERT INTO tasks (ngo_id, title, description, hours, status) VALUES
(2, 'Prepare a donor update report', 'Turn our latest programme notes and activity figures into a clear one-page update for supporters.', 5, 'open'),
(3, 'Design a tree planting event poster', 'Create a print-ready event poster and a square social graphic using our supplied copy and photos.', 4, 'open'),
(2, 'Clean up our volunteer spreadsheet', 'Remove duplicate contacts, standardise phone numbers and add filters to a small volunteer workbook.', 3, 'open'),
(3, 'Build a simple programme landing page', 'Create a responsive one-page information site from our approved text, logo and contact details.', 8, 'open'),
(2, 'Plan social media posts for reading club', 'Draft a two-week content calendar with short captions to promote our community reading sessions.', 4, 'open'),
(3, 'Research local tree nursery partners', 'Compile a short list of nurseries in Kumasi and nearby districts, including contact details and notes.', 6, 'open'),
(2, 'Enter book drive attendance data', 'Transfer attendance figures from paper sheets into the provided spreadsheet and flag missing entries.', 3, 'open'),
(3, 'Create climate education graphics', 'Prepare three simple Canva-style graphics explaining practical climate actions for young people.', 5, 'open'),
(2, 'Review website accessibility basics', 'Check key pages for heading order, image descriptions, keyboard use and readable colour contrast.', 7, 'open'),
(3, 'Map community outreach contacts', 'Organise existing school and community group contacts into a searchable outreach list.', 4, 'open');

INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Writing' WHERE t.title = 'Prepare a donor update report';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Research' WHERE t.title = 'Prepare a donor update report';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Graphic design' WHERE t.title = 'Design a tree planting event poster';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Social media' WHERE t.title = 'Design a tree planting event poster';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Spreadsheets' WHERE t.title = 'Clean up our volunteer spreadsheet';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Data entry' WHERE t.title = 'Clean up our volunteer spreadsheet';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Web development' WHERE t.title = 'Build a simple programme landing page';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Writing' WHERE t.title = 'Plan social media posts for reading club';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Social media' WHERE t.title = 'Plan social media posts for reading club';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Research' WHERE t.title = 'Research local tree nursery partners';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Data entry' WHERE t.title = 'Enter book drive attendance data';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Graphic design' WHERE t.title = 'Create climate education graphics';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Web development' WHERE t.title = 'Review website accessibility basics';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Research' WHERE t.title = 'Review website accessibility basics';
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id FROM tasks t JOIN skills s ON s.name = 'Data entry' WHERE t.title = 'Map community outreach contacts';
