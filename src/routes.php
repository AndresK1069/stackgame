<?php
return [
    'GET' => [
        '/' => ['UserController', 'index'],
        '/login' => ['UserController', 'showLogin'],
        '/logout' => ['UserController', 'submitLogout'],
        '/subscribe' => ['UserController', 'showSubscribe'],
        '/profile' => ['UserController', 'showProfile'],
        '/adminsys' => ['UserController', 'showAdminSys'],
        '/captcha' => ['UserController', 'createCaptcha'],
        '/escape-iut' => ['UserController', 'showEscapeGame'],
        '/enigme' => ['UserController', 'showEnigme'],
        '/js/{file}' => ['AssetController', 'serveScript'],
    ],
    'POST' => [
        '/login' => ['UserController', 'submitLogin'],
        '/subscribe' => ['UserController', 'submitSubscribe'],
        '/adminsys' => ['UserController', 'flushUserTable'],
    ],
];
?>
