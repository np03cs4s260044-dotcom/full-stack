CREATE TABLE courses (
    course_id INT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    subject VARCHAR(60) NOT NULL,
    level VARCHAR(30) NOT NULL,
    duration_weeks INT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    image_alt VARCHAR(200) NOT NULL
);

CREATE TABLE resources (
    resource_id INTEGER PRIMARY KEY AUTOINCREMENT,
    course_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    url VARCHAR(500) NOT NULL,
    ThumbnailFile VARCHAR(255) NULL,
    FOREIGN KEY (course_id) REFERENCES courses (course_id)
);


INSERT INTO courses
    (course_id, title, description, subject, level, duration_weeks, image_url, image_alt)
VALUES
    (1, 'HTML and CSS Fundamentals', 'Learn how to structure webpages with HTML and style them using CSS, layouts, colors and responsive design.', 'Web development', 'Beginner', 6, 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80', 'Laptop and notebook on a study desk'),
    (2, 'Programming Basics', 'Understand variables, conditions, loops and problem-solving.', 'Programming', 'Beginner', 4, 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80', 'Programming code displayed on a computer screen'),
    (3, 'Introduction to Data', 'Discover how information can be collected, organized and understood.', 'Data skills', 'Beginner', 3, 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80', 'Charts and data displayed on a computer'),
    (4, 'Effective Study Methods', 'Build useful study habits, plan your time and prepare for assessments.', 'Study skills', 'Beginner', 1, 'https://images.unsplash.com/photo-1456324504439-367cee3b3c32?auto=format&fit=crop&w=800&q=80', 'Open notebook and books ready for studying'),
    (5, 'Working in Teams', 'Improve communication, teamwork and collaborative project skills.', 'Collaboration', 'Intermediate', 2, 'https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=800&q=80', 'People collaborating and learning together'),
    (6, 'Build Your First Website', 'Apply what you learn by planning and creating a simple website.', 'Practical skills', 'Intermediate', 3, 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80', 'Desktop computer used for a web development project');

-- Leave course 6 without a resource so the LEFT JOIN shows a NULL.
INSERT INTO resources (resource_id, course_id, title, url)
VALUES
    (1, 1, 'Start learning', 'https://developer.mozilla.org/en-US/docs/Learn'),
    (2, 2, 'View resources', 'https://www.w3schools.com/'),
    (3, 3, 'View resources', 'https://www.khanacademy.org/'),
    (4, 4, 'Read more', 'https://www.open.edu/openlearn/'),
    (5, 5, 'Explore course', 'https://www.coursera.org/');

