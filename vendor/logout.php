<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
logout_role('vendor'); flash('success', 'Signed out.'); redirect('vendor/login.php');
