
public function handle($request, Closure $next, ...$guards)
{
    $guards = empty($guards) ? [null] : $guards;

    foreach ($guards as $guard) {
        if (auth()->guard($guard)->check()) {
            return $next($request);  // Changed from redirect('/home')
        }
    }

    return $next($request);
}