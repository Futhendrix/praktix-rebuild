<?php
/**
 * Homepage
 * Landing page with hero and featured programs
 */

$page_title = 'Home - Praktix | Learn Practical Skills';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

// Get all programs
$programs = getAllPrograms();
// Show only first 3 for featured section
$featured = array_slice($programs, 0, 3);
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <div class="container">
            <h1>Learn Practical Skills</h1>
            <p>Master in-demand technologies from industry experts</p>
            <div class="mt-4">
                <a href="programs.php" class="btn btn-light btn-lg">Explore Programs</a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Programs Section -->
<section class="section bg-light">
    <div class="container">
        <h2 class="section-title">Featured Programs</h2>
        
        <div class="row g-4">
            <?php foreach ($featured as $program): ?>
            <div class="col-md-4">
                <div class="card program-card">
                    <img src="<?php echo htmlspecialchars($program['image_url']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($program['title']); ?>">
                    
                    <div class="program-card-body">
                        <h5 class="program-card-title">
                            <?php echo htmlspecialchars($program['title']); ?>
                        </h5>
                        
                        <p class="program-card-text">
                            <?php echo htmlspecialchars($program['short_description']); ?>
                        </p>
                        
                        <div class="program-meta">
                            <span class="program-category">
                                <?php echo htmlspecialchars($program['category']); ?>
                            </span>
                            <span class="program-duration">
                                ⏱️ <?php echo htmlspecialchars($program['duration']); ?>
                            </span>
                        </div>
                        
                        <div class="program-price">
                            <?php echo formatPrice($program['price']); ?>
                        </div>
                        
                        <div class="program-card-footer">
                            <a href="program-detail.php?id=<?php echo $program['id']; ?>" 
                               class="btn btn-primary btn-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="programs.php" class="btn btn-primary btn-lg">
                View All Programs →
            </a>
        </div>
    </div>
</section>

<!-- Why Praktix Section -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Why Choose Praktix?</h2>
        
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-chalkboard-user" style="font-size: 3rem; color: #667eea;"></i>
                </div>
                <h5>Expert Instructors</h5>
                <p>Learn from industry professionals with years of experience</p>
            </div>
            
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-laptop" style="font-size: 3rem; color: #667eea;"></i>
                </div>
                <h5>Hands-On Learning</h5>
                <p>Practical projects and real-world examples throughout</p>
            </div>
            
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-certificate" style="font-size: 3rem; color: #667eea;"></i>
                </div>
                <h5>Certifications</h5>
                <p>Earn recognized certificates upon course completion</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="hero" style="padding: 60px 0;">
    <div class="hero-content">
        <div class="container">
            <h2>Ready to Start Learning?</h2>
            <p>Join thousands of students already learning practical skills</p>
            <div class="mt-4">
                <a href="programs.php" class="btn btn-light btn-lg">Browse All Programs</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
