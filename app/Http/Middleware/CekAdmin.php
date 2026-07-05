<?php

   namespace App\Http\Middleware;

   use Closure;
   use Illuminate\Http\Request;
   use Illuminate\Support\Facades\Auth;

   class CekAdmin
   {
       public function handle(Request $request, Closure $next)
       {
           // Jika user belum login, atau rolenya 2 (Pelelang), tendang ke halaman depan!
           if (!Auth::check() || Auth::user()->role == 2) {
               return redirect('/')->with('error', 'Anda tidak memiliki akses ke Dashboard!');
           }

           return $next($request);
       }
   }