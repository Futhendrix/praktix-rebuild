<?php
/**
 * Program Detail Page
 * Display full information about a specific program
 */

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

// Get program ID from URL
$program_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$program_id) {
    header('Location: programs.php');
    exit;
}

// Get program details
$program = getProgramById($program_id);

if (!$program) {
    header('HTTP/1.0 404 Not Found');
    $page_title = 'Program Not Found - Praktix';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <div class="container py-5 text-center">
        <h1>Program Not Found</h1>
        <p class="text-muted">The program you're looking for doesn't exist.</p>
        <a href="programs.php" class="btn btn-primary">Back to Programs</a>
    </div>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = htmlspecialchars($program['title']) . ' - Praktix';
?>

<!-- Program Hero -->
<section class="program-detail-hero">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="mb-3"><?php echo htmlspecialchars($program['title']); ?></h1>
                <p class="lead">
                    <?php echo htmlspecialchars($program['short_description']); ?>
                </p>
            </div>
            <div class="col-lg-4 text-end">
                <div class="program-price" style="color: white; font-size: 2.5rem;">
                    <?php echo formatPrice($program['price']); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Details -->
<section class="section">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Program Image -->
                <img src="<?php echo htmlspecialchars($program['image_url']); ?>" 
                     class="program-detail-image" 
                     alt="<?php echo htmlspecialchars($program['title']); ?>">
                
                <!-- Description -->
                <div class="mb-5">
                    <h2 class="mb-4">About This Program</h2>
                    <p class="lead" style="line-height: 1.8;">
                        <?php echo nl2br(htmlspecialchars($program['description'])); ?>
                    </p>
                </div>

                <!-- What You'll Learn -->
                <div class="mb-5">
                    <h2 class="mb-4">What You'll Learn</h2>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <strong>✓</strong> Comprehensive understanding of core concepts
                        </li>
                        <li class="list-group-item">
                            <strong>✓</strong> Hands-on practical experience with projects
                        </li>
                        <li class="list-group-item">
                            <strong>✓</strong> Industry best practices and standards
                        </li>
                        <li class="list-group-item">
                            <strong>✓</strong> Real-world problem-solving skills
                        </li>
                        <li class="list-group-item">
                            <strong>✓</strong> Professional certification upon completion
                        </li>
                    </ul>
                </div>

                <!-- Requirements -->
                <div class="mb-5">
                    <h2 class="mb-4">Prerequisites</h2>
                    <p>This program is suitable for:</p>
                    <ul>
                        <li>Beginners with no prior experience required</li>
                        <li>Professionals looking to upskill</li>
                        <li>Career changers wanting to transition into tech</li>
                    </ul>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Info Boxes -->
                <div class="program-info-box">
                    <h6>Category</h6>
                    <p>
                        <span class="program-category" style="font-size: 1rem;">
                            <?php echo htmlspecialchars($program['category']); ?>
                        </span>
                    </p>
                </div>

                <div class="program-info-box">
                    <h6>Duration</h6>
                    <p><?php echo htmlspecialchars($program['duration']); ?></p>
                </div>

                <div class="program-info-box">
                    <h6>Price</h6>
                    <p style="font-size: 1.5rem; color: #667eea; font-weight: bold;">
                        <?php echo formatPrice($program['price']); ?>
                    </p>
                </div>

                <!-- Enrollment Button -->
                <button class="btn btn-primary w-100 btn-lg mb-3" 
                        onclick="alert('Enrollment system coming soon! This is a demo.')">
                    Enroll Now
                </button>

                <button class="btn btn-outline-primary w-100" 
                        onclick="alert('Wishlist feature coming soon!')">
                    Add to Wishlist
                </button>

                <!-- Share -->
                <div class="mt-4 p-3 bg-light rounded">
                    <h6 class="mb-3">Share This Program</h6>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-secondary" 
                                onclick="alert('Share on Facebook')">
                            f
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" 
                                onclick="alert('Share on Twitter')">
                            𝕏
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" 
                                onclick="alert('Share on LinkedIn')">
                            in
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Programs -->
<section class="section bg-light">
    <div class="container">
        <h2 class="section-title">Related Programs</h2>
        
        <?php 
        // Get related programs from same category
        $related = getProgramsByCategory($program['category']);
        // Filter out current program
        $related = array_filter($related, function($p) use ($program) {
            return $p['id'] != $program['id'];
        });
        // Get only first 3
        $related = array_slice($related, 0, 3);
        ?>

        <?php if (empty($related)): ?>
            <p class="text-center text-muted">No related programs found.</p>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($related as $rel_program): ?>
                <div class="col-md-4">
                    <div class="card program-card">
                        <img src="<?php echo htmlspecialchars($rel_program['image_url']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($rel_program['title']); ?>">
                        
                        <div class="program-card-body">
                            <h5 class="program-card-title">
                                <?php echo htmlspecialchars($rel_program['title']); ?>
                            </h5>
                            
                            <p class="program-card-text">
                                <?php echo htmlspecialchars($rel_program['short_description']); ?>
                            </p>
                            
                            <div class="program-price">
                                <?php echo formatPrice($rel_program['price']); ?>
                            </div>
                            
                            <a href="program-detail.php?id=<?php echo $rel_program['id']; ?>" 
                               class="btn btn-primary w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
