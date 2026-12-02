# Expoz365 industry hall directory

1. Import `expoz365-halls.sql` in the existing `worlds` database. It adds the nullable `industry` column to `worlds` and seeds industries for the six original hall IDs. The last query shows the assignments so you can compare titles and slugs to the intended industries. If you have already added the column, run the UPDATE and SELECT statements only. If you tried the earlier two-table package, carry over any custom assignments to `worlds.industry` before switching pages. This migration leaves those tables in place.
2. Reuse your existing `/var/www/expoz365-db.php` if configured. Otherwise, copy `expoz365-db.example.php` to that path, outside the web root, and fill in credentials for an account with SELECT access on `worlds.worlds`. PHP-FPM needs read access to the config file. For other installations, set `EXPOZ365_DB_CONFIG` in PHP’s runtime environment to the absolute path of the config file.
3. Upload `halls.php` and the bundled `images/halls/` folder to `/var/www/html/expos/`. Test `halls.php?id=2`, then click the hall card to check the 3D hall route.
4. Replace the homepage with the included `index.php`. The homepage uses the previously supplied plural industry PNGs in the existing `images/` directory.

| Industry code | Industry | Homepage PNG |
|---:|---|---|
| 1 | Food and Beverage | food-beverage.png |
| 2 | Real Estate | real-estate.png |
| 3 | Business Franchises | business-franchises.png |
| 4 | Home Furnishings | home-furnishings.png |
| 5 | Hospitality | hospitality.png |
| 6 | Electric Vehicles | electric-vehicles.png |

## Add another trade hall

Set `industry` on the hall’s existing row in `worlds`. For example, a new Real Estate hall with world ID 27 has `industry = 2`. It appears at `halls.php?id=2` while `world_type = 'hall'` and `active = 1`, and the card opens `hall.htm?id=27`.

The directory uses the title from `worlds.title`. For an optional hall card image, place `hall-27.webp` in `expos/images/halls/`. A hall without an image still displays a clickable card. Leave `industry` as NULL to keep a world off the directory.
