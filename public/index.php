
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

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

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

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            padding: 25px;
            background-color: white;
            border-radius: 8px;
        }

        h1 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            height: 120px;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        .success {
            color: green;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Contact Us</h1>

    <?php if ($formSuccess): ?>

        <p class="success">Your form was submitted successfully!</p>

    <?php else: ?>

        <form method="post" action="index.php">

            <label>
                Name
                <input
                    type="text"
                    name="name"
                    value="<?php echo escape_html($userName); ?>"
                >
            </label>

            <?php if ($formErrors['name'] !== ''): ?>
                <p class="error">
                    <?php echo escape_html($formErrors['name']); ?>
                </p>
            <?php endif; ?>


            <label>
                Email
                <input
                    type="email"
                    name="email"
                    value="<?php echo escape_html($userEmail); ?>"
                >
            </label>

            <?php if ($formErrors['email'] !== ''): ?>
                <p class="error">
                    <?php echo escape_html($formErrors['email']); ?>
                </p>
            <?php endif; ?>


            <label>
                Message
                <textarea name="message"><?php echo escape_html($userMessage); ?></textarea>
            </label>

            <?php if ($formErrors['message'] !== ''): ?>
                <p class="error">
                    <?php echo escape_html($formErrors['message']); ?>
                </p>
            <?php endif; ?>

            <button type="submit">Send</button>

        </form>

    <?php endif; ?>

</div>

</body>
</html>
