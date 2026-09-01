# Official eSewa hosted test checkout

NepalTravels now uses the official eSewa ePay hosted checkout in test mode. When a traveler starts payment, the site creates the signed payment request and redirects the browser to eSewa's hosted page at `https://rc-epay.esewa.com.np/api/epay/main/v2/form`. The eSewa ID, password, MPIN, and verification token are entered only on eSewa's domain; NepalTravels never collects or stores them.

For UAT testing, eSewa documents these values: product code `EPAYTEST`, secret key `8gBm/:&EnhH.1/q`, eSewa ID `9711111111`, password `Test@123`, MPIN `1122`, and token `123456`. The official test values are included in `.env.example` and are used by the application only when the environment is `test` and the product code is `EPAYTEST`.

## XAMPP steps

Copy `.env.example` to `.env` in `C:\xampp\htdocs\nepaltravels_tour\`. Keep `ESEWA_ENVIRONMENT=test`, `ESEWA_PRODUCT_CODE=EPAYTEST`, and the documented UAT secret. Restart Apache. Open a pending booking payment URL such as `http://localhost/nepaltravels_tour/booking/pay.php?booking_id=9`. NepalTravels should show its secure checkout handoff briefly, then redirect to the official eSewa UAT login page.

## Important production rule

The UAT credentials are public test credentials and must not be used for real money. Before production, replace the secret with the merchant secret issued to your account, change the environment to the production value supported by the SDK, use HTTPS callback URLs, and update the product code. Never add a real merchant secret to GitHub or send it in chat.

## Official references

- [eSewa ePay integration](https://developer.esewa.com.np/pages/Epay)
- [eSewa test credentials](https://developer.esewa.com.np/pages/Test-credentials)
