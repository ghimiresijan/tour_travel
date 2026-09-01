# eSewa setup for XAMPP

The error `Secret key cannot be empty` means the application received an empty `ESEWA_SECRET_KEY`. The eSewa SDK rejects that configuration before it can create the payment form.

For local development, create a file named `.env` in the project root:

```ini
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nepaltravels
DB_USERNAME=root
DB_PASSWORD=
SITE_URL=http://localhost/nepaltravels_tour
APP_ENV=local
ESEWA_ENVIRONMENT=test
ESEWA_PRODUCT_CODE=EPAYTEST
ESEWA_SECRET_KEY=your_eSewa_test_secret_key
```

Replace `your_eSewa_test_secret_key` with the actual secret key supplied for your eSewa test account. Do not leave it blank and do not paste the key into a public Git repository. If the application is using a different environment-file mechanism, set the same variable names in Apache/PHP configuration.

After saving the file, restart Apache from the XAMPP Control Panel and open the payment link again:

`http://localhost/nepaltravels_tour/booking/pay.php?booking_id=7`

The repaired `booking/pay.php` now checks the secret and product code before calling the SDK. If either value is missing, it shows a clear `Payment setup required` page instead of a PHP fatal error. A real eSewa test secret is still required to continue to the gateway; the application must not invent one.

Keep `ESEWA_ENVIRONMENT=test` and `ESEWA_PRODUCT_CODE=EPAYTEST` during development. Use production credentials only after the eSewa merchant account is approved and the production callback URL is configured over HTTPS.
