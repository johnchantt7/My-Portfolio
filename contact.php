
<?php

include 'includes/header.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $user_message = trim($_POST["message"] ?? "");

    if (
        empty($name) ||
        empty($email) ||
        empty($phone) ||
        empty($subject) ||
        empty($user_message)
    ) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Enter a valid email address.";

    } else {

        $message = "Thank you! Your form has been submitted successfully.";

    }
}

?>

<div class="container mt-5">

    <h2 class="text-center">Contact Me</h2>

    <?php if ($message != "") { ?>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <?php if ($error != "") { ?>

        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php } ?>

    <form method="POST" action="">

        <div class="mb-3">

            <label>Full Name</label>

            <input
                type="text"
                name="name"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Phone Number</label>

            <input
                type="tel"
                name="phone"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Subject</label>

            <input
                type="text"
                name="subject"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Message</label>

            <textarea
                name="message"
                class="form-control"
                rows="5"
                required
            ></textarea>

        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

</div>

<?php include 'includes/footer.php'; ?>
