# Deploying ShopSphere on Vercel

Vercel does not include PHP as an official runtime. This project is configured with the Vercel community PHP runtime through `vercel.json`.

## Required Vercel Environment Variables

Set these in Vercel Project Settings before production use:

```ini
APP_NAME=ShopSphere
APP_ENV=production
APP_KEY=base64:generate_a_real_key
APP_DEBUG=false
APP_URL=https://your-vercel-domain.vercel.app
APP_LOCALE=en
APP_FALLBACK_LOCALE=en

SESSION_DRIVER=cookie
CACHE_STORE=array
QUEUE_CONNECTION=sync
LOG_CHANNEL=stderr
```

Use an external hosted database for real data because Vercel functions run on a read-only filesystem:

```ini
DB_CONNECTION=mysql
DB_HOST=your-host
DB_PORT=3306
DB_DATABASE=your-db
DB_USERNAME=your-user
DB_PASSWORD=your-password
```

## Deploy

```bash
npm i -g vercel
vercel login
vercel --prod
```

After configuring the database, run migrations from a trusted environment that can reach the database:

```bash
php artisan migrate --force
php artisan db:seed --force
```

For a class demo, use the local SQLite setup instead. For a public Vercel deployment, use MySQL/PostgreSQL and set the environment variables above.
