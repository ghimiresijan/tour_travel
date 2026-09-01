<?php
$siteName = 'NepalTravels';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Privacy Policy — <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
<main class="container" style="max-width:820px;padding-top:64px;padding-bottom:80px;">
  <p class="eyebrow">NepalTravels</p>
  <h1>Privacy Policy</h1>
  <p>This page explains the information the NepalTravels application uses to operate accounts, bookings, support requests, and payment handoffs.</p>
  <h2>Information used</h2>
  <p>The application may store your name, email address, phone number, booking details, travel date, traveler count, notes, and payment status when you submit those details through the site.</p>
  <h2>How information is used</h2>
  <p>Information is used to authenticate your account, manage bookings, respond to support requests, and reconcile payment status. Payment credentials are handled by the configured payment gateway rather than stored as plain text in this application.</p>
  <h2>Security and retention</h2>
  <p>Passwords are stored using one-way password hashing. Access to booking and admin information is restricted by account permissions. Hosting operators should secure the database, `.env` file, backups, and server logs.</p>
  <h2>Questions</h2>
  <p>For privacy questions, contact <a href="mailto:info@nepaltravels.com">info@nepaltravels.com</a>.</p>
  <p><a class="btn btn-dark" href="index.php">Return home</a></p>
</main>
</body>
</html>
