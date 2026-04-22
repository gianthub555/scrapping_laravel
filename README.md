Deploying Laravel Project on Debian 12 with Apache
This guide provides step-by-step instructions to deploy a Laravel project on a Debian 12 server using Apache as the web server, with PHP and MySQL.
Prerequisites

A Debian 12 server with SSH access.
A Laravel project hosted in a Git repository (e.g., GitHub, GitLab, or Bitbucket).
Domain name (optional) or server IP address.
Basic knowledge of Linux command-line operations.

Step 1: Update the Server
Ensure your server is up-to-date to avoid compatibility issues.
sudo apt update && sudo apt upgrade -y

Step 2: Install Required Software
Install the necessary software stack: PHP, Composer, Apache, MySQL, and Git.
Install PHP and Extensions
Laravel requires PHP 8.1 or higher (check your Laravel version for specific requirements). Install PHP and the required extensions:
sudo apt install -y php php-cli php-mysql php-xml php-mbstring php-curl php-zip php-gd php-bcmath unzip libapache2-mod-php

Verify PHP installation:
php -v

Install Composer
Composer is Laravel's dependency manager. Install it globally:
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

Verify Composer installation:
composer --version

Install Apache
Install Apache web server:
sudo apt install -y apache2

Start and enable Apache:
sudo systemctl start apache2
sudo systemctl enable apache2

Install MySQL
Install MySQL for the database:
sudo apt install -y mysql-server

Secure MySQL installation:
sudo mysql_secure_installation

Log in to MySQL and create a database for your Laravel project:
sudo mysql -u root -p

CREATE DATABASE laravel_db;
CREATE USER 'laravel_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON laravel_db.* TO 'laravel_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

Install Git
Install Git to clone your repository:
sudo apt install -y git

Step 3: Clone the Laravel Project
Create a directory for your project and clone the repository:
sudo mkdir -p /var/www/your_project_name
sudo git clone https://github.com/your_username/your_project_name.git /var/www/your_project_name

Set proper permissions:
sudo chown -R www-data:www-data /var/www/your_project_name
sudo chmod -R 755 /var/www/your_project_name

Step 4: Configure the Laravel Environment
Navigate to the project directory:
cd /var/www/your_project_name

Copy the .env.example file to .env:
cp .env.example .env

Edit the .env file to configure your database and other settings:
nano .env

Update the following fields (adjust as needed):
APP_NAME=YourAppName
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=http://your_domain_or_ip

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=your_secure_password

Generate an application key:
php artisan key:generate

Install PHP dependencies:
composer install --optimize-autoloader --no-dev

Run database migrations and seeders (if applicable):
php artisan migrate
php artisan db:seed

Set storage directory permissions:
sudo chmod -R 775 storage
sudo chmod -R 775 bootstrap/cache

Step 5: Configure Apache
Create a new virtual host configuration:
sudo nano /etc/apache2/sites-available/your_project_name.conf

Add the following configuration:
<VirtualHost *:80>
    ServerName your_domain_or_ip
    DocumentRoot /var/www/your_project_name/public

    <Directory /var/www/your_project_name/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/your_project_name_error.log
    CustomLog ${APACHE_LOG_DIR}/your_project_name_access.log combined
</VirtualHost>

Enable the site and rewrite module:
sudo a2ensite your_project_name.conf
sudo a2enmod rewrite

Restart Apache to apply changes:
sudo systemctl restart apache2

Step 6: Set Up SSL (Optional)
For secure connections, install Certbot to obtain an SSL certificate from Let's Encrypt:
sudo apt install -y certbot python3-certbot-apache

Obtain and install the SSL certificate:
sudo certbot --apache -d your_domain

Follow the prompts to configure SSL. Certbot will automatically update your Apache configuration.
Step 7: Optimize Laravel
Run Laravel optimization commands:
php artisan config:cache
php artisan route:cache
php artisan view:cache

Step 8: Test the Application
Open your browser and navigate to http://your_domain_or_ip or https://your_domain_or_ip if SSL is configured. You should see your Laravel application running.
Troubleshooting

500 Internal Server Error: Check file permissions and ensure .env is correctly configured.
Database Connection Error: Verify database credentials in .env and ensure MySQL is running (sudo systemctl status mysql).
Logs: Check Laravel logs in storage/logs/laravel.log or Apache logs in /var/log/apache2/.

Maintenance

Update Dependencies: Periodically run composer update to keep dependencies up-to-date.
Backup: Regularly back up your database and project files.
Monitor: Use tools like htop or fail2ban to monitor server performance and security.
