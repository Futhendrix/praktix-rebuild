<?php
$programs = [
    ['id' => 1, 'title' => 'Web Development Basics', 'description' => 'Learn HTML, CSS, JavaScript basics and responsive design. Build your first website from scratch.', 'category' => 'Web Development', 'duration' => '8 weeks', 'price' => 99.99, 'short_description' => 'Master HTML, CSS, and JavaScript', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=500&h=300&fit=crop', 'video' => 'https://www.youtube.com/embed/qz0aGYrrlhU', 'instructor' => 'John Smith', 'students' => 2341, 'rating' => 4.8],
    ['id' => 2, 'title' => 'Advanced PHP & Laravel', 'description' => 'Deep dive into PHP backend development with Laravel framework. Build scalable applications.', 'category' => 'Backend', 'duration' => '12 weeks', 'price' => 149.99, 'short_description' => 'Build powerful backend systems', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=500&h=300&fit=crop', 'video' => 'https://www.youtube.com/embed/qz0aGYrrlhU', 'instructor' => 'Sarah Johnson', 'students' => 1890, 'rating' => 4.9],
    ['id' => 3, 'title' => 'React.js Masterclass', 'description' => 'Learn React hooks, state management with Redux, and modern component patterns.', 'category' => 'Frontend', 'duration' => '10 weeks', 'price' => 129.99, 'short_description' => 'Create dynamic UIs with React', 'image' => 'https://images.unsplash.com/photo-1633356122544-f134324ef6db?w=500&h=300&fit=crop', 'video' => 'https://www.youtube.com/embed/qz0aGYrrlhU', 'instructor' => 'Mike Chen', 'students' => 3120, 'rating' => 4.9],
    ['id' => 4, 'title' => 'Full Stack Web App Development', 'description' => 'Build complete applications from database design to user interface. Real-world projects included.', 'category' => 'Full Stack', 'duration' => '16 weeks', 'price' => 199.99, 'short_description' => 'Build complete web applications', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=500&h=300&fit=crop', 'video' => 'https://www.youtube.com/embed/qz0aGYrrlhU', 'instructor' => 'Emma Davis', 'students' => 2670, 'rating' => 4.8],
    ['id' => 5, 'title' => 'Python for Data Science', 'description' => 'Data analysis with NumPy, Pandas, Matplotlib. Includes machine learning basics.', 'category' => 'Data Science', 'duration' => '14 weeks', 'price' => 139.99, 'short_description' => 'Analyze data and build insights', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=500&h=300&fit=crop', 'video' => 'https://www.youtube.com/embed/qz0aGYrrlhU', 'instructor' => 'Alex Kumar', 'students' => 1950, 'rating' => 4.7],
    ['id' => 6, 'title' => 'Database Design & SQL', 'description' => 'Master SQL, normalization, indexing, and optimization. Work with MySQL, PostgreSQL.', 'category' => 'Database', 'duration' => '8 weeks', 'price' => 109.99, 'short_description' => 'Design efficient databases', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=500&h=300&fit=crop', 'video' => 'https://www.youtube.com/embed/qz0aGYrrlhU', 'instructor' => 'Lisa Wong', 'students' => 2145, 'rating' => 4.8]
];

$categories = array_unique(array_column($programs, 'category'));
$selected_category = $_GET['category'] ?? '';
$selected_program_id = $_GET['program'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktix - Learn Practical Skills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #f093fb;
            --dark: #2c3e50;
            --light: #ecf0f1;
        }

        * {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 900;
            background: linear-gradient(135deg, #fff 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 2px;
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
            overflow: hidden;
            position: relative;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,.05)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,144C960,149,1056,139,1152,128C1248,117,1344,107,1392,101.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-repeat: no-repeat;
            background-size: cover;
            opacity: 0.5;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            animation: slideInDown 0.8s ease;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-section h1 {
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }

        .hero-section p {
            font-size: 1.4rem;
            opacity: 0.95;
        }

        /* Categories */
        .category-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin: 40px 0;
        }

        .btn-category {
            border-radius: 25px;
            padding: 10px 25px;
            border: 2px solid var(--primary);
            background: white;
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn-category::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            z-index: -1;
            transition: left 0.3s;
        }

        .btn-category:hover::before {
            left: 0;
        }

        .btn-category:hover,
        .btn-category.active {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-category.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-color: var(--secondary);
        }

        /* Cards */
        .program-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            animation: fadeInUp 0.6s ease;
            cursor: pointer;
            position: relative;
            height: 100%;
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

        .program-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 50px rgba(102, 126, 234, 0.3);
        }

        .card-image {
            position: relative;
            overflow: hidden;
            height: 250px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .program-card:hover .card-image img {
            transform: scale(1.1) rotate(5deg);
        }

        .card-overlay {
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
            z-index: 10;
        }

        .program-card:hover .card-overlay {
            opacity: 1;
        }

        .overlay-content {
            text-align: center;
            color: white;
        }

        .overlay-content h5 {
            font-weight: bold;
            margin-bottom: 15px;
        }

        .btn-play {
            background: var(--accent);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-play:hover {
            background: #ff7fb8;
            transform: scale(1.05);
        }

        .card-body {
            padding: 25px;
        }

        .card-title {
            color: var(--primary);
            font-weight: 900;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .card-text {
            color: #666;
            margin-bottom: 15px;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .instructor-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 15px 0;
            padding: 10px;
            background: var(--light);
            border-radius: 10px;
        }

        .instructor-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .price-tag {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            display: inline-block;
            margin: 15px 0;
            font-size: 1.2rem;
        }

        .rating {
            color: #ffc107;
            margin: 10px 0;
        }

        .badge-category {
            display: inline-block;
            background: var(--accent);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }

        .btn-view-details {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn-view-details::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-view-details:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-view-details:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        /* Modal */
        .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 30px;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 30px;
        }

        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 15px;
            margin: 20px 0;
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

        /* Section Titles */
        .section-title {
            font-size: 2.8rem;
            font-weight: 900;
            color: var(--primary);
            margin-bottom: 50px;
            text-align: center;
            position: relative;
            padding-bottom: 25px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 5px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-radius: 3px;
        }

        /* Stats */
        .stats-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 60px 0;
            margin: 60px 0;
            border-radius: 20px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
            color: white;
            padding: 50px 0 20px;
            margin-top: 100px;
        }

        footer a {
            color: var(--light);
            text-decoration: none;
            transition: color 0.3s;
        }

        footer a:hover {
            color: var(--accent);
        }

        /* Loading Animation */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .btn-category {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
        }

        /* No results */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .no-results i {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark sticky-top">
        <div class="container-fluid px-4">
            <span class="navbar-brand">
                <i class="fas fa-graduation-cap"></i> Praktix
            </span>
            <span class="text-white" style="font-size: 0.9rem;">Expert Online Courses</span>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero-section">
        <div class="container hero-content">
            <h1>Learn Practical Skills</h1>
            <p>Master in-demand technologies with our comprehensive, interactive courses</p>
        </div>
    </section>

    <!-- Stats -->
    <div class="container">
        <div class="stats-section">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-item">
                        <div class="stat-number">6</div>
                        <div class="stat-label">Expert Courses</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Happy Students</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Practical Learning</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Filter -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-book"></i> Our Programs
            </h2>
            
            <div class="category-buttons">
                <button class="btn-category <?php echo !$selected_category ? 'active' : ''; ?>" 
                        onclick="filterCategory('')">
                    <i class="fas fa-list"></i> All Programs
                </button>
                <?php foreach ($categories as $cat): ?>
                    <button class="btn-category <?php echo $selected_category === $cat ? 'active' : ''; ?>" 
                            onclick="filterCategory('<?php echo urlencode($cat); ?>')">
                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars($cat); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Programs Grid -->
            <div class="row g-4 fade-in">
                <?php 
                $display = $selected_category 
                    ? array_filter($programs, fn($p) => $p['category'] === $selected_category)
                    : $programs;
                
                if (empty($display)):
                ?>
                    <div class="col-12 no-results">
                        <i class="fas fa-search"></i>
                        <h4>No courses found in this category</h4>
                        <p>Try selecting a different category</p>
                    </div>
                <?php else:
                    foreach ($display as $program):
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="program-card">
                            <!-- Image with Overlay -->
                            <div class="card-image">
                                <img src="<?php echo $program['image']; ?>" alt="<?php echo $program['title']; ?>">
                                <div class="card-overlay">
                                    <div class="overlay-content">
                                        <h5><i class="fas fa-play-circle"></i> Watch Preview</h5>
                                        <button class="btn-play" onclick="openVideoModal(<?php echo $program['id']; ?>)">
                                            Play Video
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="card-body">
                                <span class="badge-category"><?php echo htmlspecialchars($program['category']); ?></span>
                                
                                <h3 class="card-title"><?php echo htmlspecialchars($program['title']); ?></h3>
                                
                                <p class="card-text"><?php echo htmlspecialchars(substr($program['description'], 0, 80)) . '...'; ?></p>

                                <!-- Instructor -->
                                <div class="instructor-info">
                                    <div class="instructor-avatar">
                                        <?php echo substr($program['instructor'], 0, 1); ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: bold; font-size: 0.9rem;"><?php echo htmlspecialchars($program['instructor']); ?></div>
                                        <div style="font-size: 0.8rem; color: #999;"><?php echo $program['students']; ?> students</div>
                                    </div>
                                </div>

                                <!-- Rating -->
                                <div class="rating">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <i class="fas fa-star<?php echo $i < floor($program['rating']) ? '' : '-half-alt'; ?>"></i>
                                    <?php endfor; ?>
                                    <span style="color: #333; margin-left: 10px;"><?php echo $program['rating']; ?>/5</span>
                                </div>

                                <!-- Duration & Price -->
                                <div style="display: flex; justify-content: space-between; align-items: center; margin: 15px 0;">
                                    <div style="color: #666;">
                                        <i class="fas fa-clock"></i> <?php echo htmlspecialchars($program['duration']); ?>
                                    </div>
                                </div>

                                <div class="price-tag">
                                    €<?php echo number_format($program['price'], 2); ?>
                                </div>

                                <!-- Action Buttons -->
                                <button class="btn-view-details" onclick="openModal(<?php echo $program['id']; ?>)">
                                    <i class="fas fa-eye"></i> View Full Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="modal<?php echo $program['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><?php echo htmlspecialchars($program['title']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Course Image -->
                                    <img src="<?php echo $program['image']; ?>" class="img-fluid rounded mb-4" alt="">

                                    <!-- Description -->
                                    <h6>Course Description</h6>
                                    <p><?php echo htmlspecialchars($program['description']); ?></p>

                                    <!-- Course Details -->
                                    <div class="row my-4">
                                        <div class="col-6">
                                            <h6>Duration</h6>
                                            <p><strong><?php echo htmlspecialchars($program['duration']); ?></strong></p>
                                        </div>
                                        <div class="col-6">
                                            <h6>Price</h6>
                                            <p><strong>€<?php echo number_format($program['price'], 2); ?></strong></p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6">
                                            <h6>Category</h6>
                                            <p><strong><?php echo htmlspecialchars($program['category']); ?></strong></p>
                                        </div>
                                        <div class="col-6">
                                            <h6>Instructor</h6>
                                            <p><strong><?php echo htmlspecialchars($program['instructor']); ?></strong></p>
                                        </div>
                                    </div>

                                    <!-- Video Section -->
                                    <h6 class="mt-4">Course Preview Video</h6>
                                    <div class="video-container">
                                        <iframe src="<?php echo $program['video']; ?>" allowfullscreen="" loading="lazy"></iframe>
                                    </div>

                                    <!-- Rating & Students -->
                                    <div class="my-4">
                                        <h6>Course Stats</h6>
                                        <p>
                                            <i class="fas fa-star" style="color: #ffc107;"></i>
                                            <?php echo $program['rating']; ?>/5 Rating | 
                                            <i class="fas fa-users"></i>
                                            <?php echo number_format($program['students']); ?> Students Enrolled
                                        </p>
                                    </div>

                                    <!-- What You'll Learn -->
                                    <h6>What You'll Learn</h6>
                                    <ul>
                                        <li>Master core concepts and best practices</li>
                                        <li>Build real-world projects</li>
                                        <li>Get certified upon completion</li>
                                        <li>Access to lifetime resources</li>
                                        <li>One-on-one mentor support</li>
                                    </ul>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary), var(--secondary)); border: none;">
                                        <i class="fas fa-check-circle"></i> Enroll Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php 
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <h6>About Praktix</h6>
                    <p>Leading provider of practical, interactive tech education for aspiring developers.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="#"><i class="fas fa-arrow-right"></i> Courses</a></li>
                        <li><a href="#"><i class="fas fa-arrow-right"></i> About Us</a></li>
                        <li><a href="#"><i class="fas fa-arrow-right"></i> Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h6>Follow Us</h6>
                    <p>
                        <a href="#"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="ms-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="ms-3"><i class="fab fa-linkedin fa-lg"></i></a>
                        <a href="#" class="ms-3"><i class="fab fa-youtube fa-lg"></i></a>
                    </p>
                </div>
            </div>
            <hr class="bg-white-50">
            <p class="text-center">&copy; 2026 Praktix. All rights reserved. Built by Nii Ofei Dodoo</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function openModal(id) {
        event.preventDefault();
        event.stopPropagation();
        
        const modal = new bootstrap.Modal(document.getElementById(`modal${id}`), {
            backdrop: 'static',
            keyboard: false
        });
        modal.show();
        
        // Prevent scroll to top
        document.body.style.overflow = 'hidden';
    }

    function openVideoModal(id) {
        event.preventDefault();
        event.stopPropagation();
        
        const modal = new bootstrap.Modal(document.getElementById(`modal${id}`), {
            backdrop: 'static',
            keyboard: false
        });
        modal.show();
        
        // Prevent scroll to top
        document.body.style.overflow = 'hidden';
    }

    // Re-enable scroll when modal closes
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('hidden.bs.modal', function () {
            document.body.style.overflow = 'auto';
        });
    });

    // Smooth animations on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.program-card').forEach(card => {
        observer.observe(card);
    });

    // Highlight active category
    document.querySelectorAll('.btn-category').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.btn-category').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>
</body>
</html>
