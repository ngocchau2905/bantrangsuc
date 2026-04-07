<?php

require __DIR__ . '/bootstrap.php';

logout_user();
set_flash('success', t('flash.logout'));
redirect('login.php');
