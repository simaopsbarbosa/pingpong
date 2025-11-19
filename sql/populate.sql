-----------------------------------------
-- Population Script
-----------------------------------------

-- Set schema
SET search_path TO "thingy";

-- R01: users
-- Passwords are placeholders (e.g., 'password123' hashed)
INSERT INTO users (username, email, "password", display_name, bio, avatar_url, reputation, "role") VALUES
('admin_user', 'admin@pingpong.com', '$2y$10$Ifw.tZ1B.AxzP6.Jc.Y/B.JtEwYx/tEw.Jc.Y/B.JtEwYx/tEw', 
'Admin', 'Site Administrator', 'https://placehold.co/100x100/3F51B5/FFFFFF?text=A', 9999, 'Admin'),
('mod_user', 'mod@pingpong.com', '$2y$10$Ifw.tZ1B.AxzP6.Jc.Y/B.JtEwYx/tEw.Jc.Y/B.JtEwYx/tEw', 
'Moderator', 'Community Moderator. Keeping things clean.', 'https://placehold.co/100x100/FFC107/FFFFFF?text=M', 1000, 'Moderator'),
('simao', 'simao@example.com', '$2y$10$Ifw.tZ1B.AxzP6.Jc.Y/B.JtEwYx/tEw.Jc.Y/B.JtEwYx/tEw', 
'Simão Barbosa', 'Backend dev @ FEUP. PingPong enthusiast.', 'https://placehold.co/100x100/E8F5E9/4CAF50?text=S', 150, 'Member'),
('alex', 'alex@example.com', '$2y$10$Ifw.tZ1B.AxzP6.Jc.Y/B.JtEwYx/tEw.Jc.Y/B.JtEwYx/tEw', 
'Alex Ferreira', 'Frontend developer. Here for the JS questions.', 'https://placehold.co/100x100/E1F5FE/03A9F4?text=A', 40, 'Member'), -- Rep < 50, cannot downvote
('dinis', 'dinis@example.com', '$2y$10$Ifw.tZ1B.AxzP6.Jc.Y/B.JtEwYx/tEw.Jc.Y/B.JtEwYx/tEw', 
'Dinis Lima', 'Docker and CI/CD expert.', 'https://placehold.co/100x100/F3E5F5/9C27B0?text=D', 200, 'Member'),
('raul', 'raul@example.com', '$2y$10$Ifw.tZ1B.AxzP6.Jc.Y/B.JtEwYx/tEw.Jc.Y/B.JtEwYx/tEw', 
'Raul Oliveira', 'Just trying to learn SQL.', 'https://placehold.co/100x100/FFF3E0/FF9800?text=R', 5, 'Member'); -- Rep < 50, cannot downvote

-- R05: tag
INSERT INTO tag (name) VALUES
('laravel'), ('postgresql'), ('docker'), ('php'), ('web-security'), ('authentication');

-- R02: badge
INSERT INTO badge (name, description) VALUES
('First Question', 'Posted your first question'),
('First Answer', 'Posted your first answer'),
('Good Question', 'Question received 10 upvotes'),
('Helpful Answer', 'Answer received 10 upvotes'),
('Commentator', 'Left 10 comments');

-- R06: question
INSERT INTO question (author_id, title, body, created_at) VALUES
(3, 'How to handle CSRF tokens in Laravel API?', 'I am building a Vue frontend with a Laravel backend. My API routes are protected by CSRF, but my Vue component gets a 419 "Page Expired" error. How do I properly send the X-CSRF-TOKEN?', '2025-10-27 10:00:00'),
(5, 'What is the best way to deploy a Laravel + Postgres app with Docker?', 'I have a Dockerfile for my Laravel app and another for Postgres. What is the best practice to link them for development and production using docker-compose?', '2025-10-28 14:30:00'),
(4, 'Why is my Postgres query slow?', 'My SELECT query with a JOIN on two large tables is taking over 5 seconds. How can I debug this? I think I need an index.', '2025-10-28 17:00:00');

-- R10: question_tag (Linking questions to tags)
INSERT INTO question_tag (question_id, tag_id) VALUES
(1, 1), -- Q1 -> laravel
(1, 5), -- Q1 -> web-security
(2, 1), -- Q2 -> laravel
(2, 2), -- Q2 -> postgresql
(2, 3), -- Q2 -> docker
(3, 2); -- Q3 -> postgresql

-- R07: answer
INSERT INTO answer (author_id, question_id, body, created_at) VALUES
(5, 1, 'You need to make sure your frontend first makes a request to /sanctum/csrf-cookie. This will set the cookie, and then Axios (or whatever you use) will automatically include it in subsequent requests.', '2025-10-27 11:00:00'),
(3, 2, 'You should use docker-compose.yml. Define two services: `app` (for Laravel) and `db` (for Postgres). Use a volume for the database data and link the app service to the db service. Make sure to set environment variables in the `app` service to point to the `db` service hostname.', '2025-10-28 15:00:00'),
(2, 3, 'You should use `EXPLAIN ANALYZE` before your query. This will show you the query plan. Most likely, you are missing an index on the foreign key column you are using in the `JOIN` or the column in your `WHERE` clause.', '2025-10-28 18:00:00');

-- R08: comment
INSERT INTO comment (author_id, question_id, body) VALUES
(4, 1, 'Are you using Sanctum or standard web routes? The middleware is different.');

INSERT INTO comment (author_id, answer_id, body) VALUES
(3, 3, 'EXPLAIN ANALYZE worked! It was doing a Seq Scan. Adding an index fixed it. Thanks!');

-- R13: question_vote
INSERT INTO question_vote (user_id, question_id, is_positive) VALUES
(5, 1, TRUE), -- Dinis upvotes Q1
(2, 1, TRUE), -- Mod upvotes Q1
-- (3, 2, TRUE), -- Simao upvotes Q2 (This will be blocked by trigger BR111)
(5, 3, FALSE); -- Dinis (rep 200) downvotes Q3 (allowed by BR110)
-- (4, 3, FALSE); -- Alex (rep 40) downvotes Q3 (This will be blocked by trigger BR110)

-- R14: answer_vote
INSERT INTO answer_vote (user_id, answer_id, is_positive) VALUES
(3, 1, TRUE), -- Simao upvotes A1
(2, 2, TRUE), -- Mod upvotes A2
(4, 3, TRUE); -- Alex upvotes A3

-- R09: report
INSERT INTO report (reporter_id, reported_user_id, answer_id, reason) VALUES
(4, 5, 1, 'This answer is promoting a paid package and is just spam.');

-- R04: notification
INSERT INTO notification (user_id, content, type) VALUES
(3, 'Dinis posted an answer to your question "How to handle CSRF tokens..."', 'Answer Posted'),
(5, 'Your answer to "How to handle CSRF tokens..." received an upvote.', 'Vote Received');

-- R03: user_badge
INSERT INTO user_badge (user_id, badge_id) VALUES
(3, 1), -- Simao gets 'First Question'
(5, 2), -- Dinis gets 'First Answer'
(4, 1), -- Alex gets 'First Question'
(2, 2); -- Mod gets 'First Answer'

-- R11: question_follow
INSERT INTO question_follow (user_id, question_id) VALUES
(1, 1), -- Admin follows Q1
(4, 1); -- Alex follows Q1

-- R12: tag_follow
INSERT INTO tag_follow (user_id, tag_id) VALUES
(3, 1), -- Simao follows 'laravel'
(3, 2), -- Simao follows 'postgresql'
(5, 3); -- Dinis follows 'docker'

-- R15: tag_synonym
INSERT INTO tag_synonym (tag_id, name) VALUES
(1, 'laravel-10'),
(2, 'postgres'),
(2, 'pgsql');

-- R16: attachment
INSERT INTO attachment (question_id, file_path) VALUES
(1, '/uploads/attachments/csrf_error_screenshot.png'),
(1, '/uploads/attachments/my_api_routes.txt');

-----------------------------------------
-- end
-----------------------------------------