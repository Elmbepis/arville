# Install the Expoz365 booth sign-up page

Copy all three website files into the existing `expos/` directory. The homepage button opens `lease-booth.htm`. Serve the page through XAMPP or your PHP-enabled web server so the form can submit to the PHP handler.

Each successful submission is stored as a timestamped JSON record with a unique reference. The form collects a preferred trade hall, the lease term, the payment preference and the visitor’s contact details. A successful request opens a receipt page. The team reviews the saved files to arrange the booking and payment.

## Set up the submission folder

| Environment | Default folder |
|---|---|
| Local XAMPP | `F:/xampp/expoz365-private/booth-signups/` |
| Ubuntu | `/var/www/expoz365-private/booth-signups/` |

Create the folder if PHP cannot create it. Keep it outside the public web root and grant the PHP server account write access. For the usual Ubuntu PHP-FPM setup, run:

```bash
sudo install -d -m 700 -o www-data -g www-data /var/www/expoz365-private/booth-signups
```

To use a different private folder, set `EXPOZ365_SIGNUP_DIR` in the PHP runtime environment. Use an absolute path.

## Verify on your server

Open the homepage through your normal server URL, click **Lease a Booth**, and send a test request with fictional details. Confirm the reference on the receipt matches a JSON file in the folder above.
