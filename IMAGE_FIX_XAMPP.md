# NepalTravels image fix for XAMPP

The missing package images were caused by Windows backslashes being carried into the generated URL when the application calculated its XAMPP subfolder. For a project installed at `C:\xampp\htdocs\nepaltravels_tour`, that could produce an invalid image URL.

The fix is included in `config/config.php`. It normalizes Windows separators to `/` before building the URL. The package listing now also uses a real `<img>` element with a local fallback, the logged-in dashboard has the same fallback, and the admin package table displays thumbnails.

## Install the fix

1. Stop Apache in XAMPP.
2. Replace the old project with the contents of this package, or copy these files into your existing folder:
   `config/config.php`, `packages/views/trek_list_view.php`, `user/views/dashboard_view.php`, `admin/views/manage_packages_view.php`, `assets/css/main.css`, and `.env.example`.
3. Confirm these files exist:
   `assets/img/packages/everest-base-camp.webp`,
   `assets/img/packages/pokhara-annapurna.jpg`,
   `assets/img/packages/chitwan-jungle-safari.jpg`, and
   `assets/img/packages/lumbini-pilgrimage.jpg`.
4. If you have a `.env` file, set `SITE_URL=http://localhost/nepaltravels_tour`.
5. Start Apache and clear the browser cache with `Ctrl + F5`.
6. Open `http://localhost/nepaltravels_tour/packages/trek_list.php` and `http://localhost/nepaltravels_tour/user/dashboard.php`.

If an image still does not load, open the image URL in a new browser tab. It must contain `/nepaltravels_tour/assets/img/packages/` and the exact filename. Do not rename the files or put them in `assets/images/`; the application uses `assets/img/packages/`.

## Verification

The modified PHP files pass syntax linting, all four local package assets are present and non-empty, and the package list and dashboard contain `onerror` fallbacks. The fallback prevents a broken image icon, but the four asset files must still be copied with the project.
