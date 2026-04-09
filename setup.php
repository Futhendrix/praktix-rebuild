<?php
$url = parse_url(getenv('DATABASE_URL'));
$host = $url['host'];
$user = $url['user'];
$password = $url['pass'];
$database = ltrim($url['path'], '/');

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS programs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  category VARCHAR(100) NOT NULL,
  duration VARCHAR(50) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  image_url VARCHAR(255),
  short_description VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$conn->query($sql);

$programs = [
    ['Web Development Basics', 'Learn the fundamentals of HTML, CSS, and JavaScript. This comprehensive course covers responsive design, modern layouts, and interactive web components. Perfect for beginners starting their web development journey.', 'Web Development', '8 weeks', 99.99, 'https://via.placeholder.com/300x200?text=Web+Dev', 'Master HTML, CSS, and JavaScript'],
    ['Advanced PHP & Laravel', 'Deep dive into PHP backend development. Learn MVC architecture, Laravel framework, REST APIs, database optimization, and deployment strategies. Build production-ready applications.', 'Backend', '12 weeks', 149.99, 'https://via.placeholder.com/300x200?text=PHP+Laravel', 'Build powerful backend systems with Laravel'],
    ['React.js Masterclass', 'Become proficient with React hooks, state management with Redux, and modern component patterns. Learn best practices for building scalable single-page applications.', 'Frontend', '10 weeks', 129.99, 'https://via.placeholder.com/300x200?text=React', 'Create dynamic UIs with React'],
    ['Full Stack Web App Development', 'Combine frontend and backend skills. Build complete applications from database design to user interface. Covers CRUD operations, authentication, and deployment.', 'Full Stack', '16 weeks', 199.99, 'https://via.placeholder.com/300x200?text=Full+Stack', 'Build complete web applications'],
    ['Python for Data Science', 'Learn Python fundamentals and data analysis with NumPy, Pandas, and Matplotlib. Includes real-world projects and machine learning introduction.', 'Data Science', '14 weeks', 139.99, 'https://via.placeholder.com/300x200?text=Python+Data', 'Analyze data and build insights'],
    ['Database Design & SQL', 'Master relational databases, SQL queries, normalization, indexing, and performance optimization. Includes MySQL, PostgreSQL, and MongoDB fundamentals.', 'Database', '8 weeks', 109.99, 'https://via.placeholder.com/300x200?text=SQL', 'Design efficient databases']
];

foreach ($programs as $p) {
    $stmt = $conn->prepare("INSERT INTO programs (title, description, category, duration, price, image_url, short_description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdsss", $p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6]);
    $stmt->execute();
}

echo "✓ Database setup complete! Your website is ready!";
?>