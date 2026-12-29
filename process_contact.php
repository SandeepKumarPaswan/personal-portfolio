
<?php

session_start();

require_once __DIR__ . "/config/db.php";

// Initialize validation
$has_error = false;

$errors = [
    "name" => "",
    "email" => "",
    "subject" => "",
    "message" => ""
];

// Initialize form values
$name = "";
$email = "";
$subject = "";
$message = "";

// Check form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form values
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // ==================================
    // NAME VALIDATION
    // ==================================

    if ($name === "") {

        $errors['name'] = "Name cannot be empty.";

    } elseif (mb_strlen($name) < 2) {

        $errors['name'] = "Name must contain at least 2 characters.";

    } elseif (mb_strlen($name) > 50) {

        $errors['name'] = "Name cannot exceed 50 characters.";

    } elseif (!preg_match("/^[\p{L}\s]+$/u", $name)) {

        $errors['name'] = "Name can contain only letters";

    }

    // ==================================
    // EMAIL VALIDATION
    // ==================================

    if ($email === "") {

        $errors['email'] = "Email cannot be empty.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors['email'] = "Please enter a valid email address.";

    } elseif (strlen($email) > 150) {

        $errors['email'] = "Email cannot exceed 150 characters.";

    }

    // ==================================
    // SUBJECT VALIDATION
    // ==================================

    if ($subject === "") {

        $errors['subject'] = "Subject cannot be empty.";

    } elseif (mb_strlen($subject) < 3) {

        $errors['subject'] = "Subject must contain at least 3 characters.";

    } elseif (mb_strlen($subject) > 100) {

        $errors['subject'] = "Subject cannot exceed 100 characters.";

    }

    // ==================================
    // MESSAGE VALIDATION
    // ==================================

    if ($message === "") {

        $errors['message'] = "Message cannot be empty.";

    } elseif (mb_strlen($message) < 5) {

        $errors['message'] = "Message must contain at least 5 characters.";

    } elseif (mb_strlen($message) > 500) {

        $errors['message'] = "Message cannot exceed 500 characters.";

    }

    // ==================================
    // CHECK VALIDATION ERRORS
    // ==================================

    $has_error = !empty(array_filter($errors));

    if ($has_error) {

        $_SESSION['form_errors'] = $errors;

        // Preserve previously entered values
        $_SESSION['old_input'] = [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message
        ];

    } else {

        // ==================================
        // INSERT DATA INTO DATABASE
        // ==================================

        $sql = "INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $name,
                $email,
                $subject,
                $message
            );

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION['success_message'] =
                    "Thank you! Your message has been sent successfully.";

                unset($_SESSION['old_input']);

            } else {

                $_SESSION['error_message'] =
                    "Unable to send your message. Please try again.";

                $_SESSION['old_input'] = [
                    'name' => $name,
                    'email' => $email,
                    'subject' => $subject,
                    'message' => $message
                ];

            }

            mysqli_stmt_close($stmt);

        } else {

            $_SESSION['error_message'] =
                "Something went wrong. Please try again.";

        }

    }

    mysqli_close($conn);

        // Reply with JSON for AJAX requests
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {

        $response = [
            'success' => isset($_SESSION['success_message']),
            'message' => $_SESSION['success_message'] ?? $_SESSION['error_message'] ?? '',
            'errors'  => array_filter($errors)
        ];

        unset(
            $_SESSION['success_message'],
            $_SESSION['error_message'],
            $_SESSION['form_errors'],
            $_SESSION['old_input']
        );

        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }

    // Redirect to contact section
    header("Location: index.php#contact");
    exit();

} else {

    header("Location: index.php#contact");
    exit();

}

?>
