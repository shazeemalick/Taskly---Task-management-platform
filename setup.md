# End-to-End Laravel 11 Deployment Guide (Taskly App)

This guide provides step-by-step instructions to deploy your Laravel application to a live hosting environment (such as Hostinger Shared Hosting, cPanel, or VPS) and set up all required services (Database, Queue Worker, Storage Link, and WebSockets).

---

## Phase 1: Local Preparation

Before uploading, prepare your codebase to ensure optimal production performance and minimize file upload sizes.

1. **Build Assets**: Compile your CSS/JS files using Vite:
   ```bash
   npm run build
   ```
2. **Clear and Cache Configs**: Clear all development configurations:
   ```bash
   php artisan optimize:clear
   ```
3. **Export Database**:
   - Open your local database tool (phpMyAdmin, TablePlus, etc.).
   - Export your local database as a `.sql` file (e.g., `taskly.sql`).
4. **Compress Project Files**:
   - Create a ZIP archive of your project directory (`d:\myproject`).
   - **Tip**: To speed up upload, **exclude** `node_modules`, `tests`, and the `.git` directory. The production server only needs compiled assets (`public/build`) and Composer dependencies.

---

## Phase 2: Upload & Directory Structure Setup

You can deploy using either **Shared Hosting** (cPanel/Hostinger hPanel) or a **VPS**.

### Option A: Shared Hosting (Hostinger/cPanel)
Since shared hosting doesn't allow changing the main domain root easily:

1. **Upload Zip**: Open File Manager, upload your ZIP to `/domains/yourdomain.com/` and extract it.
2. **Rename Directory**: Rename the extracted project folder to `laravel_app`.
3. **Reposition Public Folder**:
   - Create a new directory named `public_html` (if not already there).
   - Move the **entire contents** of `laravel_app/public` (including `.htaccess` and `index.php`) into the main `public_html` folder.
4. **Update Paths in index.php**:
   Open `public_html/index.php` and modify lines pointing to the vendor and bootstrap paths:
   ```php
   // Change this:
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';
   
   // To this:
   require __DIR__.'/../laravel_app/vendor/autoload.php';
   $app = require_once __DIR__.'/../laravel_app/bootstrap/app.php';
   ```

### Option B: VPS Deployment (Ubuntu/Nginx) - Recommended
For complete control over WebSockets and background services:

1. Clone or upload your project files to `/var/www/taskly`.
2. Configure your Nginx virtual host `root` to point directly to the public folder:
   ```nginx
   root /var/www/taskly/public;
   ```
3. Ensure directory permissions are set correctly:
   ```bash
   chown -R www-data:www-data /var/www/taskly/storage /var/www/taskly/bootstrap/cache
   chmod -R 775 /var/www/taskly/storage /var/www/taskly/bootstrap/cache
   ```

---

## Phase 3: Database & Environment Setup

1. **Create MySQL Database**:
   - In your host management panel, create a new MySQL database, user, and write down the credentials.
2. **Import Data**:
   - Enter **phpMyAdmin** on your live host, click the **Import** tab, and upload your `taskly.sql` file.
3. **Configure Environment Variables**:
   - Create a `.env` file in the root of your Laravel application (`laravel_app` or `/var/www/taskly`) and insert production configurations:
   ```env
   APP_NAME=Taskly
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_production_db_name
   DB_USERNAME=your_production_db_user
   DB_PASSWORD=your_production_db_password
   ```

4. **Install Composer Dependencies**:
   - If you have SSH access, run:
     ```bash
     composer install --no-dev --optimize-autoloader
     ```

---

## Phase 4: Create Storage Symbolic Link

Laravel uploads files to `storage/app/public`. To make these files accessible from the web:

- **If you have SSH access**:
  ```bash
  php artisan storage:link
  ```
- **If you are on Shared Hosting (No SSH)**:
  Create a temporary PHP route inside `routes/web.php`:
  ```php
  Route::get('/symlink-setup', function () {
      $target = $_SERVER['DOCUMENT_ROOT'].'/../laravel_app/storage/app/public';
      $shortcut = $_SERVER['DOCUMENT_ROOT'].'/storage';
      symlink($target, $shortcut);
      return 'Storage link established successfully.';
  });
  ```
  Visit `https://yourdomain.com/symlink-setup` in your browser once, then delete the temporary route.

---

## Phase 5: Configure Background Tasks (Queues & AI)

Your application uses Laravel Queues to process **Gen AI Risk Assessments** and priority predictions without slowing down the user experience.

### Option A: Shared Hosting (Cron Jobs)
Since shared hosting doesn't support persistent background workers:
1. Navigate to **Cron Jobs** in your host panel.
2. Set the frequency to **Every Minute** (`* * * * *`).
3. Set the command to process jobs and then stop:
   ```bash
   cd /home/username/domains/yourdomain.com/laravel_app && php artisan queue:work --stop-when-empty > /dev/null 2>&1
   ```

### Option B: VPS (Supervisor Daemon)
For continuous processing, configure a Supervisor daemon:
1. Install Supervisor: `sudo apt-get install supervisor`
2. Create a configuration file `/etc/supervisor/conf.d/laravel-worker.conf`:
   ```ini
   [program:laravel-worker]
   process_name=%(program_name)s_%(process_num)02d
   command=php /var/www/taskly/artisan queue:work --sleep=3 --tries=3 --max-time=3600
   autostart=true
   autorestart=true
   stopasgroup=true
   killasgroup=true
   user=www-data
   numprocs=2
   redirect_stderr=true
   stdout_logfile=/var/www/taskly/storage/logs/worker.log
   stopwaitsecs=3600
   ```
3. Start the worker:
   ```bash
   sudo supervisorctl reread
   sudo supervisorctl update
   sudo supervisorctl start laravel-worker:*
   ```

---

## Phase 6: Real-Time Sockets (WebSockets)

Your project uses WebSockets for real-time dashboard sync.

### Option A: Using Pusher (Shared Hosting / Simple Setup)
Shared hosting blocks WebSocket ports. The easiest solution is Pusher:
1. Register for a free account at [Pusher](https://pusher.com).
2. Configure your `.env` file to use Pusher:
   ```env
   BROADCAST_CONNECTION=pusher
   
   PUSHER_APP_ID=your-pusher-app-id
   PUSHER_APP_KEY=your-pusher-key
   PUSHER_APP_SECRET=your-pusher-secret
   PUSHER_APP_CLUSTER=mt1
   ```

### Option B: Using Laravel Reverb (VPS Only)
If you are on a VPS, you can run the Reverb WebSocket server directly:
1. Start the server using Supervisor:
   Create `/etc/supervisor/conf.d/reverb.conf`:
   ```ini
   [program:reverb]
   process_name=%(program_name)s
   command=php /var/www/taskly/artisan reverb:start --host=0.0.0.0 --port=8080
   autostart=true
   autorestart=true
   user=www-data
   redirect_stderr=true
   stdout_logfile=/var/www/taskly/storage/logs/reverb.log
   ```
2. Enable port `8080` in your firewall and configure Nginx to proxy WebSocket connections to Reverb.
