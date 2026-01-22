<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\URL;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        // Memaksa skema URL ke HTTPS di level Request
        URL::forceScheme('https');

        $response = $next($request);

        // Jika response berisi konten HTML, kita 'tembak' semua http:// menjadi https://
        if ($response instanceof \Illuminate\Http\Response || $response instanceof \Symfony\Component\HttpFoundation\Response) {
            $content = $response->getContent();
            
            // Mencari URL domain kamu yang masih http dan mengubahnya jadi https
            $currentDomain = $request->getHost();
            $content = str_replace("http://$currentDomain", "https://$currentDomain", $content);
            
            $response->setContent($content);
        }

        return $response;
    }
}