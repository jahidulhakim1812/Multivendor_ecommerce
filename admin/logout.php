<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
logout_role('admin'); flash('success', 'Signed out.'); redirect('admin/login.php');
