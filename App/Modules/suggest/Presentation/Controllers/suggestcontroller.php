<?php

namespace App\Modules\suggest\Presentation\Controllers;

use App\Modules\suggest\Application\Services\FormatService;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Handles media suggestion requests,
 * form validation, and email sending.
 */
class SuggestController
{
    private FormatService $formatService;

    public function __construct(
        FormatService $formatService
    ) {
        $this->formatService = $formatService;
    }

    /**
     * Display suggestion form page
     */
    public function index()
    {
        $pageTitle = "Suggest a media item";

        $section = "suggest";

        $hideSearch = true;

        // Default form values
        $name =
        $email =
        $category =
        $title =
        $format =
        $genre =
        $year =
        $details = null;

        $error_message = null;

        /**
         * Handle form submit
         */
        if (
            $_SERVER["REQUEST_METHOD"] === "POST"
        ) {

            $result = $this->handleForm();

            extract($result);
        }

        /**
         * Dropdown data
         */
        $categories =
            $this->formatService
                ->category_drop_down();

        $formats =
            $this->formatService
                ->format_array();

        $genres =
            $this->formatService
                ->genres_array();

        require BASE_PATH . '/view/suggest.php';
    }

    /**
     * Handle form submission
     */
  private function handleForm(): array
{
    $data = [
        'name' => '',
        'email' => '',
        'category' => '',
        'title' => '',
        'format' => '',
        'genre' => '',
        'year' => '',
        'details' => '',
        'error_message' => null
    ];

    /**
     * Sanitize input
     */
    $data['name'] = trim(
        filter_input(
            INPUT_POST,
            'name',
            FILTER_SANITIZE_SPECIAL_CHARS
        ) ?? ''
    );

    $data['email'] = trim(
        filter_input(
            INPUT_POST,
            'email',
            FILTER_SANITIZE_EMAIL
        ) ?? ''
    );

    $data['category'] = trim(
        filter_input(
            INPUT_POST,
            'category',
            FILTER_SANITIZE_SPECIAL_CHARS
        ) ?? ''
    );

    $data['title'] = trim(
        filter_input(
            INPUT_POST,
            'title',
            FILTER_SANITIZE_SPECIAL_CHARS
        ) ?? ''
    );

    $data['format'] = trim(
        filter_input(
            INPUT_POST,
            'format',
            FILTER_SANITIZE_SPECIAL_CHARS
        ) ?? ''
    );

    $data['genre'] = trim(
        filter_input(
            INPUT_POST,
            'genre',
            FILTER_SANITIZE_SPECIAL_CHARS
        ) ?? ''
    );

    $data['year'] = trim(
        filter_input(
            INPUT_POST,
            'year',
            FILTER_SANITIZE_NUMBER_INT
        ) ?? ''
    );

    $data['details'] = trim(
        filter_input(
            INPUT_POST,
            'details',
            FILTER_SANITIZE_SPECIAL_CHARS
        ) ?? ''
    );

    /**
     * Validation
     */
    if (
        empty($data['name']) ||
        empty($data['email']) ||
        empty($data['category']) ||
        empty($data['title'])
    ) {
        $data['error_message'] =
            'Please fill in required fields.';

        return $data;
    }

    /**
     * Honeypot spam protection
     */
    if (!empty($_POST['address'])) {
        $data['error_message'] =
            'Bad form input';

        return $data;
    }

    /**
     * Validate email
     */
    if (!PHPMailer::validateAddress($data['email'])) {
        $data['error_message'] =
            'Invalid email address';

        return $data;
    }

    /**
     * Build email body
     */
    $email_body =
        "Name: {$data['name']}\n" .
        "Email: {$data['email']}\n\n" .
        "Category: {$data['category']}\n" .
        "Title: {$data['title']}\n" .
        "Format: {$data['format']}\n" .
        "Genre: {$data['genre']}\n" .
        "Year: {$data['year']}\n" .
        "Details:\n{$data['details']}\n";

    try {

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $_ENV['MAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME'];
        $mail->Password = $_ENV['MAIL_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int) $_ENV['MAIL_PORT'];

        $mail->setFrom(
            $_ENV['MAIL_FROM_EMAIL'],
            $_ENV['MAIL_FROM_NAME']
        );

        $mail->addAddress(
            'thaetone712021@gmail.com'
        );

        $mail->addReplyTo(
            $data['email'],
            $data['name']
        );

        $mail->Subject =
            'Library Suggestion from: ' .
            $data['name'];

        $mail->Body = $email_body;

        $mail->send();

        header(
            'Location: index.php?page=suggest&status=thanks'
        );

        exit;

    } catch (Exception $e) {

        $data['error_message'] =
            'Mailer Error: ' .
            $mail->ErrorInfo;

        return $data;
    }
}
}
