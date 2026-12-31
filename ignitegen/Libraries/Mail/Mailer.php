<?php

namespace IgniteGen\Libraries\Mail;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Mailer
 *
 * Thin wrapper around PHPMailer.
 * Configuration is loaded from the .env file via helper functions.
 *
 * Usage:
 *   $mailer = new \IgniteGen\Libraries\Mail\Mailer();
 *   $mailer->to('user@example.com', 'User Name')
 *          ->subject('Welcome')
 *          ->body('<p>Hello!</p>')
 *          ->send();
 */
class Mailer
{
    protected PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->configure();
    }

    protected function configure(): void
    {
        $m = $this->mailer;

        $m->isSMTP();
        $m->Host       = env('mail.host', 'smtp.example.com');
        $m->SMTPAuth   = true;
        $m->Username   = env('mail.username', '');
        $m->Password   = env('mail.password', '');
        $m->SMTPSecure = env('mail.encryption', PHPMailer::ENCRYPTION_STARTTLS);
        $m->Port       = (int) env('mail.port', 587);

        $m->setFrom(
            env('mail.fromAddr', 'noreply@example.com'),
            env('mail.fromName', 'IgniteGen4')
        );

        $m->isHTML(true);
        $m->CharSet = PHPMailer::CHARSET_UTF8;
    }

    public function to(string $address, string $name = ''): static
    {
        $this->mailer->addAddress($address, $name);
        return $this;
    }

    public function cc(string $address, string $name = ''): static
    {
        $this->mailer->addCC($address, $name);
        return $this;
    }

    public function bcc(string $address, string $name = ''): static
    {
        $this->mailer->addBCC($address, $name);
        return $this;
    }

    public function subject(string $subject): static
    {
        $this->mailer->Subject = $subject;
        return $this;
    }

    public function body(string $html, string $altText = ''): static
    {
        $this->mailer->Body    = $html;
        $this->mailer->AltBody = $altText ?: strip_tags($html);
        return $this;
    }

    public function attach(string $filePath, string $fileName = ''): static
    {
        $this->mailer->addAttachment($filePath, $fileName);
        return $this;
    }

    /**
     * Send the email.
     *
     * @throws Exception  If sending fails.
     */
    public function send(): bool
    {
        return $this->mailer->send();
    }

    /**
     * Return the last error message without throwing.
     */
    public function getError(): string
    {
        return $this->mailer->ErrorInfo;
    }
}
