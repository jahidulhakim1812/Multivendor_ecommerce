<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/config.php';
$email=trim(readline('Super admin email: ')); $password=readline('New password (visible in terminal): ');
if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<12)exit("Use a valid email and at least 12 characters.\n");
$hash=password_hash($password,PASSWORD_DEFAULT);db("UPDATE users SET email=?,password=? WHERE role='admin'",'ss',$email,$hash);echo "Admin credentials updated.\n";
