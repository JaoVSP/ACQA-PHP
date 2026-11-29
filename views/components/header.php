<header id="header">
    <?php require_once "../controllers/user.controller.php"; ?>
    <?php $user = new UserController(); ?>
    <h1><?php echo $user->getUser(); ?></h1>
    <nav class="menu">
        <ul>
            <li><a href="./dashboard.php?page=dashboard"> dashboard </a></li>
            <li><a href="./reviews.php?page=reviews"> reviews </a></li>
        </ul>
    </nav>
</header>
