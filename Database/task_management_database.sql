CREATE TABLE STATUS
(
  status_id INT NOT NULL AUTO_INCREMENT,
  status_name VARCHAR(50) NOT NULL UNIQUE,
  PRIMARY KEY (status_id)
);

INSERT INTO STATUS (status_id, status_name) VALUES
(1, 'To Do'),
(2, 'In Progress'),
(3, 'Completed');


CREATE TABLE DIFFICULTY
(
  difficulty_id INT NOT NULL AUTO_INCREMENT,
  difficulty_name VARCHAR(50) NOT NULL UNIQUE,
  PRIMARY KEY (difficulty_id)
);

INSERT INTO DIFFICULTY (difficulty_id, difficulty_name) VALUES
(1, 'Easy'),
(2, 'Medium'),
(3, 'Hard');


CREATE TABLE PRIORITY
(
  priority_id INT NOT NULL AUTO_INCREMENT,
  priority_name VARCHAR(30) NOT NULL UNIQUE,
  PRIMARY KEY (priority_id)
);

INSERT INTO PRIORITY (priority_id, priority_name) VALUES
(1, 'Low'),
(2, 'Medium'),
(3, 'High');


CREATE TABLE TAG
(
  tag_id INT NOT NULL AUTO_INCREMENT,
  tag_name VARCHAR(40) NOT NULL UNIQUE,
  PRIMARY KEY (tag_id)
);

INSERT INTO TAG (tag_id, tag_name) VALUES
(1, 'Repair'),
(2, 'Planning'),
(3, 'Urgent'),
(4, 'Routine'),
(5, 'Documentation');


CREATE TABLE `USER`
(
  user_id INT NOT NULL AUTO_INCREMENT,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  PRIMARY KEY (user_id)
);

INSERT INTO `USER` (user_id, first_name, last_name) VALUES
(1, 'Luigi', 'Mario'),
(2, 'Charles', 'Leclerc'),
(3, 'Spongebob', 'Squarepants');


CREATE TABLE TASK
(
  task_id INT NOT NULL AUTO_INCREMENT,
  task_begin_date DATE NOT NULL,
  task_finish_date DATE,
  task_title VARCHAR(100) NOT NULL,
  task_desc VARCHAR(255) NOT NULL,
  status_id INT NOT NULL,
  difficulty_id INT NOT NULL,
  priority_id INT NOT NULL,
  PRIMARY KEY (task_id),
  FOREIGN KEY (status_id) REFERENCES STATUS(status_id),
  FOREIGN KEY (difficulty_id) REFERENCES DIFFICULTY(difficulty_id),
  FOREIGN KEY (priority_id) REFERENCES PRIORITY(priority_id)
);

INSERT INTO TASK (task_id, task_begin_date, task_finish_date, task_title, task_desc, status_id, difficulty_id, priority_id) VALUES
(1, '2026-05-01', '2026-05-12', 'Repair sewer pipe', 'Fix a broken underground pipe in the city sewer system', 2, 2, 3),
(2, '2026-05-03', '2026-05-10', 'Prepare race strategy', 'Analyze tire degradation and prepare the race plan', 1, 3, 3),
(3, '2026-05-05', '2026-05-20', 'Clean Krusty Krab kitchen', 'Clean the kitchen area and organize cooking equipment', 2, 1, 2),
(4, '2026-05-06', '2026-05-08', 'Create maintenance report', 'Write a short report about completed repair tasks', 3, 2, 1),
(5, '2026-05-09', '2026-05-18', 'Test kart engine', 'Check the engine performance before the next race', 1, 2, 2),
(6, '2026-05-11', '2026-05-25', 'Organize inventory list', 'Prepare a list of available tools and materials', 2, 1, 1);


CREATE TABLE TASK_USER
(
  task_id INT NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (task_id, user_id),
  FOREIGN KEY (task_id) REFERENCES TASK(task_id),
  FOREIGN KEY (user_id) REFERENCES `USER`(user_id)
);

INSERT INTO TASK_USER (task_id, user_id) VALUES
(1, 1),
(4, 1),
(6, 1),
(2, 2),
(5, 2),
(3, 3),
(6, 3);


CREATE TABLE TASK_TAG
(
  task_id INT NOT NULL,
  tag_id INT NOT NULL,
  PRIMARY KEY (task_id, tag_id),
  FOREIGN KEY (task_id) REFERENCES TASK(task_id),
  FOREIGN KEY (tag_id) REFERENCES TAG(tag_id)
);

INSERT INTO TASK_TAG (task_id, tag_id) VALUES
(1, 1),
(1, 3),
(2, 2),
(2, 3),
(3, 4),
(4, 5),
(5, 2),
(5, 3),
(6, 4),
(6, 5);