@echo off
if not exist storage\tmp mkdir storage\tmp
if not exist public\storage php artisan storage:link
php -d upload_tmp_dir="%CD%\storage\tmp" -d upload_max_filesize=10M -d post_max_size=12M -S 127.0.0.1:8000 -t public vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php