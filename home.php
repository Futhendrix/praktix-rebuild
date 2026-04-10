<?php
$programs = [
    ['id' => 1, 'title' => 'Web Development Basics', 'description' => 'Learn HTML, CSS, JavaScript basics and responsive design.', 'category' => 'Web Development', 'duration' => '8 weeks', 'price' => 99.99, 'short_description' => 'Master HTML, CSS, and JavaScript'],
    ['id' => 2, 'title' => 'Advanced PHP & Laravel', 'description' => 'Deep dive into PHP backend development with Laravel framework.', 'category' => 'Backend', 'duration' => '12 weeks', 'price' => 149.99, 'short_description' => 'Build powerful backend systems'],
    ['id' => 3, 'title' => 'React.js Masterclass', 'description' => 'Learn React hooks, state management, and modern patterns.', 'category' => 'Frontend', 'duration' => '10 weeks', 'price' => 129.99, 'short_description' => 'Create dynamic UIs with React'],
    ['id' => 4, 'title' => 'Full Stack Web App Development', 'description' => 'Build complete applications from database to UI.', 'category' => 'Full Stack', 'duration' => '16 weeks', 'price' => 199.99, 'short_description' => 'Build complete web applications'],
    ['id' => 5, 'title' => 'Python for Data Science', 'description' => 'Data analysis with NumPy, Pandas, and Matplotlib.', 'category' => 'Data Science', 'duration' => '14 weeks', 'price' => 139.99, 'short_description' => 'Analyze data and build insights'],
    ['id' => 6, 'title' => 'Database Design & SQL', 'description' => 'Master SQL, normalization, indexing, and optimization.', 'category' => 'Database', 'duration' => '8 weeks', 'price' => 109.99, 'short_description' => 'Design efficient databases']
];

$categories = array_unique(array_column($programs, 'category'));
$selected_category = $_GET['category'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktix - Learn Practical Skills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card { transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Praktix</span>
        </div>
    </nav>

    <section class="hero-section text-white text-center py-5">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Learn Practical Skills</h1>
            <p class="lead">Master in-demand technologies with our comprehensive courses</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Our Programs</h2>
            
            <div class="row mb-4">
                <div class="col-12">
                    <a href="home.php" class="btn btn-outline-primary me-2">All</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="?category=<?php echo urlencode($cat); ?>" class="btn btn-outline-primary me-2">
                            <?php echo htmlspecialchars($cat); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="row">
                <?php 
                $display = $selected_category 
                    ? array_filter($programs, fn($p) => $p['category'] === $selected_category)
                    : $programs;
                    
                foreach ($display as $program): 
                ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/300x200?text=<?php echo urlencode($program['title']); ?>" class="card-img-top" alt="">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($program['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($program['short_description']); ?></p>
                                <p class="text-muted small">⏱️ <?php echo htmlspecialchars($program['duration']); ?></p>
                                <h6 class="text-primary">€<?php echo number_format($program['price'], 2); ?></h6>
                                <p class="small text-secondary"><?php echo htmlspecialchars($program['category']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container text-center">
            <p>&copy; 2026 Praktix. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>