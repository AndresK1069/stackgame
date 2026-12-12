<?php
return [
    'GET' => [
        '/' => ['UserController', 'index'],
        '/login' => ['UserController', 'showLogin'],
        '/logout' => ['UserController', 'submitLogout'],
        '/subscribe' => ['UserController', 'showSubscribe'],
        '/profile' => ['UserController', 'showProfile'],
        '/adminsys' => ['UserController', 'showAdminSys'],
        '/stats' => ['UserController', 'showStats'],
        '/captcha' => ['UserController', 'createCaptcha'],
        '/escape-iut' => ['UserController', 'showEscapeGame'],
        '/enigme' => ['UserController', 'showEnigme'],
        '/js/{file}' => ['AssetController', 'serveScript'],
    ],
    'POST' => [
        '/login' => ['UserController', 'submitLogin'],
        '/subscribe' => ['UserController', 'submitSubscribe'],
        '/adminsys/delete-all' => ['UserController', 'deleteStandardUsers'],
        '/adminsys/delete-user' => ['UserController', 'deleteUser'],
        '/escape-iut/finish' => ['UserController', 'finishEscapeGame'],
    ],
];
?>
