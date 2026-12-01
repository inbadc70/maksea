<?php
// Local XAMPP defaults only. Set environment variables on production.
return new PDO('mysql:host='.(getenv('MAKS_DB_HOST')?:'localhost').';dbname='.(getenv('MAKS_DB_NAME')?:'maks_academy').';charset=utf8mb4',getenv('MAKS_DB_USER')?:'root',getenv('MAKS_DB_PASSWORD')?:'',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
