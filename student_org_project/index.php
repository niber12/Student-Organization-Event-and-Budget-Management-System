<?php
require_once 'config.php';

$page_title = 'Welcome';

require 'includes/header.php';
?>

<section class="hero">
    <div class="pill">University clubs - Events - Finance</div>

    <h1>
        Bring campus events and club finances into one clear place.
    </h1>

    <p>
        CampusConnect helps students discover events,
        club executives organize activities, and
        administrators review budgets.
    </p>

    <div class="actions">
        <a class="button" href="register.php">Get started</a>
        <a class="button secondary" href="login.php">Sign in</a>
    </div>
</section>

<div class="grid">

    <div class="card">
        <h2>Discover events</h2>
        <p class="muted">
            Browse campus activities and register online.
        </p>
    </div>

    <div class="card">
        <h2>Manage organizations</h2>
        <p class="muted">
            Club executives can submit event proposals
            and manage attendee lists.
        </p>
    </div>

    <div class="card">
        <h2>Track budgets</h2>
        <p class="muted">
            Submit funding requests, record expenses
            and review balances.
        </p>
    </div>

</div>

<?php require 'includes/footer.php'; ?>
