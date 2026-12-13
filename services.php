<?php

require_once 'app/csrf.php';
require_once 'app/services.php';

$pageTitle = 'Services';

// Read the saved display preference.
$view = $_COOKIE['service_view'] ?? 'cards';

if (!in_array($view, ['cards', 'list'], true)) {
    $view = 'cards';
}

// Read search filters.
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

if (!is_string($search) || mb_strlen($search) > 150) {
    $search = '';
}

$search = trim($search);

if (!is_string($category)) {
    $category = '';
}

if ($category !== '' &&
    (!ctype_digit($category) || $category < 1)) {
    $category = '';
}

// Load database records.
try {

    $pdo = require 'config/database.php';

    $categories = getCategories($pdo);
    $services = searchServices($pdo, $search, $category);

} catch (Throwable $e) {

    error_log('Search failed: ' . $e->getCode());

    http_response_code(500);
    exit('Unable to load services.');
}

include 'includes/header.php';
include 'includes/navbar.php';

?>

<main>

    <h2>Explore Services</h2>

    <!-- Display preference form -->

    <form method="post" action="actions/preference.php" class="preference-form">

        <input type="hidden" name="csrf_token"
               value="<?= serviceEscape($_SESSION['csrf_token']) ?>">

        <label for="view">Display preference</label>

        <select id="view" name="view">

            <option value="cards"
                <?= $view === 'cards' ? 'selected' : '' ?>>
                Card view
            </option>

            <option value="list"
                <?= $view === 'list' ? 'selected' : '' ?>>
                List view
            </option>

        </select>

        <button type="submit">Save Preference</button>

    </form>

    <!-- Search form -->

    <form id="search-form" method="get" action="services.php" class="search-form">

        <label for="search">Search services or providers</label>

        <input type="search" id="search" name="search"
               maxlength="150"
               value="<?= serviceEscape($search) ?>">

        <label for="category">Category</label>

        <select id="category" name="category">

            <option value="">All categories</option>

            <?php foreach ($categories as $item): ?>

                <option value="<?= (int) $item['id'] ?>"
                    <?= $category == $item['id'] ? 'selected' : '' ?>>

                    <?= serviceEscape($item['name']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Search</button>

        <a href="services.php" class="button button-light">Reset</a>

    </form>

    <!-- AJAX loading and error messages -->

    <p id="search-status" role="status"></p>

    <!-- Search results -->

    <div id="search-results">

        <p class="result-count"><?= count($services) ?> services found.</p>

        <?php if (empty($services)): ?>
            <p class="empty-state">No matching services found.</p>
        <?php endif; ?>

        <div class="catalogue-<?= $view ?>">

            <?php foreach ($services as $service): ?>

                <article class="service-card">

                    <h3><?= serviceEscape($service['title']) ?></h3>

                    <p>Provider: <?= serviceEscape($service['provider']) ?></p>

                    <p>Category: <?= serviceEscape($service['category']) ?></p>

                    <p class="service-price">Price: €<?= number_format($service['price'], 2) ?></p>

                    <p>Duration: <?= (int) $service['duration_minutes'] ?> minutes</p>

                    <p>Location: <?= serviceEscape($service['location']) ?></p>

                    <a href="service.php?id=<?= (int) $service['id'] ?>" class="button">
                        View Details
                    </a>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</main>

<script src="public/js/search.js" defer></script>

<?php include 'includes/footer.php'; ?>
