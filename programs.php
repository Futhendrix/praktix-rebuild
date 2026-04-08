<?php
/**
 * Programs Listing Page
 * Display all programs with category filtering
 */

$page_title = 'Programs - Praktix | Explore Courses';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

// Get all categories
$categories = getCategories();

// Get selected category (if any)
$selected_category = isset($_GET['category']) ? $_GET['category'] : null;

// Get programs (filtered or all)
if ($selected_category) {
    $programs = getProgramsByCategory($selected_category);
} else {
    $programs = getAllPrograms();
}
?>

<!-- Page Header -->
<section class="program-detail-hero">
    <div class="container py-5">
        <h1 class="mb-2">Our Programs</h1>
        <p class="lead">Choose from our wide range of expert-led courses</p>
    </div>
</section>

<!-- Programs Section -->
<section class="section">
    <div class="container">
        <!-- Category Filter -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <!-- All Programs button -->
                    <a href="programs.php" 
                       class="btn <?php echo !$selected_category ? 'btn-primary' : 'btn-outline-primary'; ?>">
                        All Programs
                    </a>
                    
                    <!-- Category buttons -->
                    <?php foreach ($categories as $category): ?>
                    <a href="programs.php?category=<?php echo urlencode($category); ?>" 
                       class="btn <?php echo $selected_category === $category ? 'btn-primary' : 'btn-outline-primary'; ?>">
                        <?php echo htmlspecialchars($category); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Programs Grid -->
        <?php if (empty($programs)): ?>
            <div class="alert alert-info text-center" role="alert">
                <h4 class="alert-heading">No programs found</h4>
                <p>Try a different category or <a href="programs.php">view all programs</a></p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($programs as $program): ?>
                <div class="col-md-6 col-lg-4">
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
                                <button class="btn btn-outline-primary btn-sm" 
                                        onclick="alert('Enrollment coming soon!')">
                                    Enroll
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Results Count -->
        <div class="text-center mt-5">
            <p class="text-muted">
                Showing <?php echo count($programs); ?> program<?php echo count($programs) !== 1 ? 's' : ''; ?>
                <?php if ($selected_category): ?>
                    in <strong><?php echo htmlspecialchars($selected_category); ?></strong>
                <?php endif; ?>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
