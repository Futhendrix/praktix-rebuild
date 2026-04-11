<?php
$programs = [
    ['id' => 1, 'title' => 'Web Development Basics', 'description' => 'Learn HTML, CSS, JavaScript basics and responsive design.', 'category' => 'Web Development', 'duration' => '8 weeks', 'price' => 99.99, 'short_description' => 'Master HTML, CSS, and JavaScript', 'video' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
    ['id' => 2, 'title' => 'Advanced PHP & Laravel', 'description' => 'Deep dive into PHP backend development with Laravel framework.', 'category' => 'Backend', 'duration' => '12 weeks', 'price' => 149.99, 'short_description' => 'Build powerful backend systems', 'video' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
    ['id' => 3, 'title' => 'React.js Masterclass', 'description' => 'Learn React hooks, state management, and modern patterns.', 'category' => 'Frontend', 'duration' => '10 weeks', 'price' => 129.99, 'short_description' => 'Create dynamic UIs with React', 'video' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
    ['id' => 4, 'title' => 'Full Stack Web App Development', 'description' => 'Build complete applications from database to UI.', 'category' => 'Full Stack', 'duration' => '16 weeks', 'price' => 199.99, 'short_description' => 'Build complete web applications', 'video' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
    ['id' => 5, 'title' => 'Python for Data Science', 'description' => 'Data analysis with NumPy, Pandas, and Matplotlib.', 'category' => 'Data Science', 'duration' => '14 weeks', 'price' => 139.99, 'short_description' => 'Analyze data and build insights', 'video' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
    ['id' => 6, 'title' => 'Database Design & SQL', 'description' => 'Master SQL, normalization, indexing, and optimization.', 'category' => 'Database', 'duration' => '8 weeks', 'price' => 109.99, 'short_description' => 'Design efficient databases', 'video' => 'https://www.youtube.com/embed/dQw4w9WgXcQ']
];

$gallery_images = [
    ['title' => 'Web Development', 'url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&h=300&fit=crop'],
    ['title' => 'Backend Development', 'url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&h=300&fit=crop'],
    ['title' => 'Frontend Design', 'url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&h=300&fit=crop'],
    ['title' => 'Data Science', 'url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&h=300&fit=crop'],
    ['title' => 'Database Design', 'url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&h=300&fit=crop'],
    ['title' => 'Full Stack Development', 'url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&h=300&fit=crop'],
];

$categories = array_unique(array_column($programs, 'category'));
$selected_category = $_GET['category'] ?? '';
$selected_program = $_GET['program'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktix - Learn Practical Skills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
        }

        * {
            transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            animation: slideDown 0.6s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .hero-section p {
            font-size: 1.3rem;
            opacity: 0.95;
        }

        .navbar {
            background: linear-gradient(to right, #2c3e50, #34495e) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white !important;
            letter-spacing: 2px;
        }

        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
            border-radius: 25px;
            padding: 8px 20px;
            margin: 5px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-outline-primary.active {
            background-color: var(--primary-color);
            color: white;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        .card-body {
            padding: 20px;
        }

        .card-title {
            color: var(--primary-color);
            font-weight: bold;
            font-size: 1.2rem;
        }

        .price-badge {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin: 10px 0;
        }

        .category-badge {
            background: var(--accent-color);
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            cursor: pointer;
            aspect-ratio: 1;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .gallery-item:hover img {
            transform: scale(1.1) rotate(2deg);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(102, 126, 234, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay p {
            color: white;
            font-weight: bold;
            text-align: center;
        }

        .video-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 60px 0;
            border-radius: 15px;
            margin: 40px 0;
        }

        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            padding-bottom: 20px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        footer {
            background: linear-gradient(to right, #2c3e50, #34495e);
            color: white;
            padding: 40px 0;
            text-align: center;
        }

        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
        }

        .close {
            color: white;
            filter: brightness(0) invert(1);
        }

        .stats-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            margin: 40px 0;
        }

        .stat-box {
            text-align: center;
            padding: 20px;
            flex: 1;
            min-width: 150px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .stat-label {
            color: #666;
            margin-top: 10px;
        }

        .interactive-button {
            position: relative;
            overflow: hidden;
        }

        .interactive-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            transform: translate(-50%, -50%);
        }

        .interactive-button:hover::before {
            animation: ripple 0.6s ease-out;
        }

        @keyframes ripple {
            to {
                width: 300px;
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-dark sticky-top">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="fas fa-graduation-cap"></i> Praktix
            </span>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Learn Practical Skills</h1>
            <p>Master in-demand technologies with our comprehensive courses</p>
        </div>
    </section>

    <!-- Stats Section -->
    <div class="container my-5">
        <div class="stats-container">
            <div class="stat-box">
                <div class="stat-number">6</div>
                <div class="stat-label">Expert Courses</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">1000+</div>
                <div class="stat-label">Happy Students</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">100%</div>
                <div class="stat-label">Practical Learning</div>
            </div>
        </div>
    </div>

    <!-- Gallery Section -->
    <section class="container my-5">
        <h2 class="section-title">
            <i class="fas fa-images"></i> Course Gallery
        </h2>
        <div class="row g-4">
            <?php foreach ($gallery_images as $img): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="gallery-item">
                        <img src="<?php echo $img['url']; ?>" alt="<?php echo $img['title']; ?>">
                        <div class="gallery-overlay">
                            <p><?php echo $img['title']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="container my-5">
        <h2 class="section-title">
            <i class="fas fa-book"></i> Our Programs
        </h2>
        
        <div class="text-center mb-5">
            <a href="?category=" class="btn btn-outline-primary <?php echo !$selected_category ? 'active' : ''; ?>">
                <i class="fas fa-list"></i> All
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="?category=<?php echo urlencode($cat); ?>" 
                   class="btn btn-outline-primary <?php echo $selected_category === $cat ? 'active' : ''; ?>">
                    <i class="fas fa-tag"></i> <?php echo htmlspecialchars($cat); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">
            <?php 
            $display = $selected_category 
                ? array_filter($programs, fn($p) => $p['category'] === $selected_category)
                : $programs;
                
            foreach ($display as $program): 
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <img src="https://via.placeholder.com/400x200?text=<?php echo urlencode($program['title']); ?>" 
                             class="card-img-top" alt="">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-laptop-code"></i> <?php echo htmlspecialchars($program['title']); ?>
                            </h5>
                            <p class="card-text"><?php echo htmlspecialchars($program['short_description']); ?></p>
                            
                            <div class="mb-3">
                                <span class="category-badge">
                                    <i class="fas fa-bookmark"></i> <?php echo htmlspecialchars($program['category']); ?>
                                </span>
                            </div>

                            <p class="text-muted small">
                                <i class="fas fa-clock"></i> <?php echo htmlspecialchars($program['duration']); ?>
                            </p>
                            
                            <div class="price-badge">
                                €<?php echo number_format($program['price'], 2); ?>
                            </div>

                            <button class="btn btn-primary w-100 mt-3 interactive-button" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#programModal<?php echo $program['id']; ?>">
                                <i class="fas fa-info-circle"></i> View Details
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Program Detail Modal -->
                <div class="modal fade" id="programModal<?php echo $program['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?php echo htmlspecialchars($program['title']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><?php echo htmlspecialchars($program['description']); ?></p>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Duration:</strong> <?php echo htmlspecialchars($program['duration']); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Price:</strong> €<?php echo number_format($program['price'], 2); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">
                                    <i class="fas fa-check-circle"></i> Enroll Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Videos Section -->
    <section class="video-section">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-play-circle"></i> Featured Videos
            </h2>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="mb-3">Course Preview</h5>
                    <div class="video-container">
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3">Student Testimonials</h5>
                    <div class="video-container">
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Features -->
    <section class="container my-5">
        <h2 class="section-title">
            <i class="fas fa-star"></i> Why Choose Praktix?
        </h2>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card text-center p-4">
                    <i class="fas fa-chalkboard-user fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h5>Expert Instructors</h5>
                    <p class="text-muted">Learn from industry professionals with years of experience</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card text-center p-4">
                    <i class="fas fa-certificate fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h5>Certified Courses</h5>
                    <p class="text-muted">Get recognized credentials upon course completion</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card text-center p-4">
                    <i class="fas fa-globe fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h5>Learn Anywhere</h5>
                    <p class="text-muted">Access courses from any device, anytime, anywhere</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card text-center p-4">
                    <i class="fas fa-handshake fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h5>Job Support</h5>
                    <p class="text-muted">Get help landing your dream job after graduation</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4">
                    <h6>About Praktix</h6>
                    <p>Leading provider of practical tech education</p>
                </div>
                <div class="col-md-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50">Courses</a></li>
                        <li><a href="#" class="text-white-50">About Us</a></li>
                        <li><a href="#" class="text-white-50">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Follow Us</h6>
                    <p>
                        <a href="#" class="text-white-50 me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white-50 me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white-50"><i class="fab fa-linkedin"></i></a>
                    </p>
                </div>
            </div>
            <hr class="bg-white-50">
            <p>&copy; 2026 Praktix. All rights reserved. Built by Nii Ofei Dodoo</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Active category button
        const urlParams = new URLSearchParams(window.location.search);
        const category = urlParams.get('category');
        document.querySelectorAll('.btn-outline-primary').forEach(btn => {
            btn.classList.remove('active');
        });
        if (category) {
            document.querySelector(`a[href="?category=${category}"]`)?.classList.add('active');
        } else {
            document.querySelector('a[href="?category="]')?.classList.add('active');
        }
    </script>
</body>
</html>
