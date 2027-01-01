# Cloud-Based Online Examination System

PHP, MySQL, HTML, CSS, JavaScript, deployable on AWS (EC2 + RDS).

## Features
- Student registration and login
- Timed MCQ exams, auto-submit, server-side time check
- Instant results (one attempt per exam)
- Admin panel: create exams, add questions, publish
- Password hashing, prepared statements, CSRF protection

## Run locally (PHP 8.1+ with pdo_mysql, MySQL 8)
    mysql -u root -p < sql/schema.sql
    mysql -u root -p -e "CREATE USER 'exam_user'@'localhost' IDENTIFIED BY 'change_me'; GRANT SELECT,INSERT,UPDATE ON exam_db.* TO 'exam_user'@'localhost';"
    cp .env.example .env
    php -S localhost:8000 -t public

Open http://localhost:8000. To make yourself admin, register, then run:

    UPDATE exam_db.users SET role='admin' WHERE email='you@example.com';

## Deploy on AWS
1. **RDS:** create a MySQL instance with encryption on, automated backups on, and public access off.
2. **EC2:** launch Ubuntu 24.04. Allow HTTP/HTTPS from anywhere and SSH only from your IP.
3. Allow port 3306 on the RDS security group only from the EC2 security group.
4. On EC2:

        sudo apt update && sudo apt install -y apache2 php libapache2-mod-php php-mysql mysql-client git
        sudo git clone <your-repo-url> /var/www/exam
        sudo curl -o /etc/ssl/rds-global-bundle.pem https://truststore.pki.rds.amazonaws.com/global/global-bundle.pem
        mysql -h <rds-endpoint> -u <admin-user> -p < /var/www/exam/sql/schema.sql

5. Create an app user in RDS (as above, with `'exam_user'@'%'` and a strong password).
6. Copy `.env.example` to `.env`, set the RDS endpoint, password and `DB_SSL_CA`.
7. In `/etc/apache2/sites-available/000-default.conf` set `DocumentRoot /var/www/exam/public`, then `sudo systemctl restart apache2`.
8. Add HTTPS (for example with Certbot and your domain) before real use.
