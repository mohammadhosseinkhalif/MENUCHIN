<?php
csrf_check();
logout_admin();
flash('success', 'با موفقیت از حساب کاربری خارج شدید.');
redirect('/');
