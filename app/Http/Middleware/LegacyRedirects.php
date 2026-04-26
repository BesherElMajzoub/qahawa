<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LegacyRedirects
{
    private array $redirects = [
        '/services/شراء-اثاث-مستعمل-بجدة' => '/',
        '/services/شراء-مكيفات-مستعملة-بجدة' => '/',
        '/services/شراء-مطابخ-مستعملة-بجدة' => '/',
        '/services/شراء-اجهزة-مستعملة-بجدة' => '/',
        '/services/شراء-غرف-نوم-مستعملة-بجدة' => '/',
        '/services/شراء-عفش-مستعمل-بجدة' => '/',
        '/services/شراء-معدات-مطاعم-مستعملة-بجدة' => '/',
        '/services/شراء-سكراب-بجدة' => '/',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $path = '/' . trim(rawurldecode($request->getPathInfo()), '/');

        if (isset($this->redirects[$path])) {
            return redirect($this->redirects[$path], 301);
        }

        if (str_contains($path, 'اثاث') || str_contains($path, 'عفش') || str_contains($path, 'بجدة')) {
            return redirect('/', 301);
        }

        return $next($request);
    }
}
