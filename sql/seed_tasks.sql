-- Example tasks for the BridgeUp tasks module.
-- Requires sql/seed.sql to have populated NGO users and the listed skills.
-- Run once after the main seed file; task-specific location is shown from ngo_profiles.location.
USE bridgeup;

-- These NGO IDs and skill names match the sample rows in seed.sql.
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

-- Match each sample task to skills by name so the seed does not depend on skill IDs.
INSERT INTO task_skills (task_id, skill_id)
SELECT t.id, s.id
FROM (
    SELECT 'Prepare a donor update report' AS task_title, 'Writing' AS skill_name
    UNION ALL SELECT 'Prepare a donor update report', 'Research'
    UNION ALL SELECT 'Design a tree planting event poster', 'Graphic design'
    UNION ALL SELECT 'Design a tree planting event poster', 'Social media'
    UNION ALL SELECT 'Clean up our volunteer spreadsheet', 'Spreadsheets'
    UNION ALL SELECT 'Clean up our volunteer spreadsheet', 'Data entry'
    UNION ALL SELECT 'Build a simple programme landing page', 'Web development'
    UNION ALL SELECT 'Plan social media posts for reading club', 'Writing'
    UNION ALL SELECT 'Plan social media posts for reading club', 'Social media'
    UNION ALL SELECT 'Research local tree nursery partners', 'Research'
    UNION ALL SELECT 'Enter book drive attendance data', 'Data entry'
    UNION ALL SELECT 'Create climate education graphics', 'Graphic design'
    UNION ALL SELECT 'Review website accessibility basics', 'Web development'
    UNION ALL SELECT 'Review website accessibility basics', 'Research'
    UNION ALL SELECT 'Map community outreach contacts', 'Data entry'
) AS task_skills_to_add
JOIN tasks t ON t.title = task_skills_to_add.task_title
JOIN skills s ON s.name = task_skills_to_add.skill_name;
