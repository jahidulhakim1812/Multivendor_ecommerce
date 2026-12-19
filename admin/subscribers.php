<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
flash('info', 'The subscriber list is no longer available.');
redirect('admin/index.php');
