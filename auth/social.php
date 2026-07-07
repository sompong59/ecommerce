<?php
require_once __DIR__ . '/../config/config.php';

// Social login stub - to fully enable OAuth:
// 1. Set GOOGLE_CLIENT_ID / SECRET or FACEBOOK_APP_ID / SECRET in config/config.php
// 2. Configure redirect URI in provider's console: {BASE_URL}/auth/social.php
// 3. Install a library like league/oauth2-client via composer, or write raw OAuth2 flow.

$provider = $_GET['provider'] ?? '';

if ($provider === 'google' && GOOGLE_CLIENT_ID) {
    // Redirect to Google OAuth
    $redirect = urlencode(url('auth/social.php?provider=google'));
    $url = "https://accounts.google.com/o/oauth2/v2/auth?client_id=" . GOOGLE_CLIENT_ID . "&redirect_uri=$redirect&response_type=code&scope=email%20profile";
    header("Location: $url");
    exit;
}

// If credentials not set — show message
flash('error', 'Social Login ຍັງບໍ່ໄດ້ຕັ້ງຄ່າ. ກະລຸນາຕັ້ງ OAuth credentials ໃນ config/config.php');
redirect('auth/login.php');
