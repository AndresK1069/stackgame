<?php
return [
    'GET' => [
        '/' => ['UserController', 'index'],
        '/login' => ['UserController', 'showLogin'],
        '/logout' => ['UserController', 'submitLogout'],
        '/subscribe' => ['UserController', 'showSubscribe'],
        '/profile' => ['UserController', 'showProfile'],
        '/adminsys' => ['UserController', 'showAdminSys'],
        '/stats' => ['GameController', 'showStats'],
        '/captcha' => ['UserController', 'createCaptcha'],
        '/escape-iut' => ['GameController', 'showEscapeGame'],
        '/enigme' => ['GameController', 'showEnigme'],
        '/js/{file}' => ['AssetController', 'serveScript'],
    ],
    'POST' => [
        '/login' => ['UserController', 'submitLogin'],
        '/subscribe' => ['UserController', 'submitSubscribe'],
        '/adminsys/delete-all' => ['UserController', 'deleteStandardUsers'],
        '/adminsys/delete-user' => ['UserController', 'deleteUser'],
        '/escape-iut/finish' => ['GameController', 'saveResult'],
    ],
];
?>
