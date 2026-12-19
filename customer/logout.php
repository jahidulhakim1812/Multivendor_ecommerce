<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
logout_role('customer'); flash('success', 'You have been signed out.'); redirect('index.php');
