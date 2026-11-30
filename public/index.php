
<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

$userName = '';
$userEmail = '';
$userMessage = '';

$formErrors = [
    'name' => '',
    'email' => '',
    'message' => ''
];

$formSuccess = isset($_GET['success']) && $_GET['success'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $userName = isset($_POST['name']) && is_string($_POST['name'])
        ? $_POST['name'] : '';

    $userEmail = isset($_POST['email']) && is_string($_POST['email'])
        ? $_POST['email'] : '';

    $userMessage = isset($_POST['message']) && is_string($_POST['message'])
        ? $_POST['message'] : '';

    if (!validate_required($userName)) {
        $formErrors['name'] = 'Name is required.';
    } elseif (!validate_length($userName, 2, 60)) {
        $formErrors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($userEmail)) {
        $formErrors['email'] = 'Email is required.';
    } elseif (!validate_email($userEmail)) {
        $formErrors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($userMessage)) {
        $formErrors['message'] = 'Message is required.';
    } elseif (!validate_length($userMessage, 10, 1000)) {
        $formErrors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if (
        $formErrors['name'] === '' &&
        $formErrors['email'] === '' &&
        $formErrors['message'] === ''
    ) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
</head>

<body>

    <h1>Contact Us</h1>

    <?php if ($formSuccess): ?>

        <p> Your form was submitted successfully! </p>

    <?php else: ?>

        <form method="post" action="index.php">

            <label>
                Name
                <input
                    type="text"
                    name="name"
                    value="<?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?>"
                >
            </label>

            <?php if ($formErrors['name'] !== ''): ?>
                <p class="error">
                    <?php echo htmlspecialchars($formErrors['name'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
            <?php endif; ?>

            <br>

            <label>
                Email
                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8'); ?>"
                >
            </label>

            <?php if ($formErrors['email'] !== ''): ?>
                <p class="error">
                    <?php echo htmlspecialchars($formErrors['email'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
            <?php endif; ?>

            <br>

            <label>
                Message
                <textarea name="message"><?php echo htmlspecialchars($userMessage, ENT_QUOTES, 'UTF-8'); ?></textarea>
            </label>

            <?php if ($formErrors['message'] !== ''): ?>
                <p class="error">
                    <?php echo htmlspecialchars($formErrors['message'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
            <?php endif; ?>

            <br>

            <button type="submit">Send</button>

        </form>

    <?php endif; ?>

</body>
</html>
