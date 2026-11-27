-- BridgeUp seed data for local development and school server testing.
-- Password hashes were generated with PHP password_hash(..., PASSWORD_DEFAULT).
-- See docs/test-accounts.md for test login credentials.

USE bridgeup;

INSERT INTO skills (id, name) VALUES
    (1, 'Writing'),
    (2, 'Graphic design'),
    (3, 'Spreadsheets'),
    (4, 'Data entry'),
    (5, 'Web development'),
    (6, 'Social media'),
    (7, 'Research'),
    (8, 'Translation'),
    (9, 'Photography');

INSERT INTO users (id, role, name, email, password_hash, status, photo) VALUES
    (1, 'admin',   'BridgeUp Admin',            'admin@bridgeup.edu.gh',       '$2y$10$ucGnkKBaRHfj4irAm24T3OcKDkiBw2M.JwYdmAflxIvaJkNq3KG2W', 'active',  NULL),
    (2, 'ngo',     'Accra Literacy Initiative', 'accra.literacy@ngo.org.gh',   '$2y$10$9a0eYbvp/T4JIgAHY3IhkOjuumEPwfQ4zOTJqvKbqBUKo80Uuaz0a', 'active',  NULL),
    (3, 'ngo',     'Green Ghana Network',       'green.ghana@ngo.org.gh',      '$2y$10$wHwvZjGJrDFT7SyKGEHH9OHA376XwqBkqCis.6Emv/BPNrUbisjIa', 'active',  NULL),
    (4, 'ngo',     'Volta Community Health',    'pending.health@ngo.org.gh',   '$2y$10$6gh6V2slst78UAkS8XfuvuraOvc.B5ouYHjd6uUZAAIcwLld.su7C', 'pending', NULL),
    (5, 'student', 'Ama Mensah',                'ama.mensah@ashesi.edu.gh',    '$2y$10$GGiAoaKF/WAFHdIshsu6xecIamb3NGgyvVGIInul6.rv32GIwz01m', 'active',  NULL),
    (6, 'student', 'Kwame Boateng',             'kwame.boateng@ashesi.edu.gh', '$2y$10$G1z8xbki2OQS/i/di1rUKO.e/9NkTLE1dVrUSfKvY8Tpdmkqp4yUK', 'active',  NULL),
    (7, 'student', 'Efua Owusu',                'efua.owusu@ashesi.edu.gh',    '$2y$10$qOzwiNF3HBuqHG8IdMjlU.x67LaRspIO1Z1NB/ormOCRCWv2tNv/e', 'active',  NULL);

INSERT INTO ngo_profiles (user_id, org_name, description, website, location) VALUES
    (2, 'Accra Literacy Initiative', 'Community reading clubs and primary school book drives across Greater Accra.', 'https://example.org/accra-literacy', 'Accra, Ghana'),
    (3, 'Green Ghana Network', 'Youth-led urban tree planting and climate awareness workshops.', 'https://example.org/green-ghana', 'Kumasi, Ghana'),
    (4, 'Volta Community Health', 'Rural maternal health outreach and clinic data digitization.', 'https://example.org/volta-health', 'Ho, Ghana');

INSERT INTO student_profiles (user_id, university, bio) VALUES
    (5, 'Ashesi University', 'Computer Science student interested in web tools and education access.'),
    (6, 'Ashesi University', 'Business Administration student focused on operations, spreadsheets, and impact reporting.'),
    (7, 'Ashesi University', 'MIS student passionate about digital storytelling, design, and community outreach.');

INSERT INTO user_skills (user_id, skill_id) VALUES
    (5, 5), -- Ama: Web development
    (5, 7), -- Ama: Research
    (5, 1), -- Ama: Writing
    (6, 3), -- Kwame: Spreadsheets
    (6, 4), -- Kwame: Data entry
    (6, 7), -- Kwame: Research
    (7, 2), -- Efua: Graphic design
    (7, 6), -- Efua: Social media
    (7, 9); -- Efua: Photography
