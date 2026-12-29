
<?php
$name = "John R";
$role = "AIML Student | Aspiring Web Developer";

$skills = [
    "HTML",
    "CSS",
    "Python",
    "PHP (Learning)",
    "JavaScript (Learning)",
    "Bootstrap (Learning)"
];
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero text-center">

    <div class="container">

        <h1>
            Hello, I am <?php echo htmlspecialchars($name); ?>
        </h1>

        <h3>
            <?php echo htmlspecialchars($role); ?>
        </h3>

        <p>
            Welcome to my personal portfolio website.
            I am passionate about technology and learning new skills.
        </p>

        <a href="about.php" class="btn btn-primary">
            About Me
        </a>

        <a href="contact.php" class="btn btn-success">
            Contact Me
        </a>

    </div>

</section>


<!-- Technical Skills Section -->
<section class="container mt-5">

    <h2 class="text-center">My Technical Skills</h2>

    <div class="row mt-4">

        <?php foreach ($skills as $skill) { ?>

            <div class="col-md-4 mb-3">

                <div class="card p-3 text-center">

                    <h5>
                        <?php echo htmlspecialchars($skill); ?>
                    </h5>

                </div>

            </div>

        <?php } ?>

    </div>

</section>


<!-- Projects Section -->
<section class="container mt-5">

    <h2 class="text-center">My Projects</h2>

    <div class="row mt-4">

        <div class="col-md-4">

            <div class="card p-3">

                <h5>Personal Portfolio Website</h5>

                <p>
                    A personal portfolio website developed
                    using HTML, CSS, Bootstrap and PHP.
                </p>

            </div>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>
