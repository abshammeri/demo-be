# demo-be

A small Laravel app with Inertia (React) for testing deployment tools. The home page shows the version, commit and
database, and saves notes so you can check that the database works and survives a release.
[demo-fe](https://github.com/abshammeri/demo-fe) reads `/api/info` from it.

## Deploy
Build the `Dockerfile`, or use the image that GitHub Actions publishes for every branch and `v*` tag:
`ghcr.io/abshammeri/demo-be:<branch or tag>`. The image is private, so the server needs a registry login.

- Port: `8080`
- Health check: `/up`
- Migrations run on every start.
- With no settings it uses SQLite and its own generated key, both in `/data`. Mount a named volume there to keep them
  (a host folder must be writable by user id 82).

Settings for PostgreSQL (MySQL works the same with `mysql` and `3306`):

    APP_KEY=base64:...          # php artisan key:generate --show
    APP_URL=https://api.example.com
    DB_CONNECTION=pgsql
    DB_HOST=... DB_PORT=5432 DB_DATABASE=... DB_USERNAME=... DB_PASSWORD=...

Settings for saving files in S3-compatible storage (without them, files stay on the container's own disk and are lost
on a release). The bucket must already exist:

    FILESYSTEM_DISK=s3
    AWS_ENDPOINT=http://... AWS_USE_PATH_STYLE_ENDPOINT=true
    AWS_ACCESS_KEY_ID=... AWS_SECRET_ACCESS_KEY=... AWS_DEFAULT_REGION=... AWS_BUCKET=...
    AWS_ROOT=...                # optional folder in the bucket

Optional build argument `SOURCE_COMMIT`: the commit to show on the page.

Anyone who can open the site can add notes, so do not put real data in it.

## Run on your computer
    composer setup
    npm run build
    php artisan serve           # http://localhost:8000
    php artisan test

## Versions to test with
`v1.0.0` is blue and `v1.1.0` is green. `v1.2.0` is purple and can also save files. `develop` is orange. `v1.3.0` is teal.
