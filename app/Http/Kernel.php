protected $routeMiddleware = [
    // ...
    protected $routeMiddleware = [
    'auth' => \App\Http\Middleware\Authenticate::class,
    'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
    'superadmin' => \App\Http\Middleware\SuperAdminMiddleware::class,
];


