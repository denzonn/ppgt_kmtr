<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;

class CekMenu
{
    public function handle(Request $request, Closure $next, string $menu)
    {
        $user = $request->user();

        if (! $user->bisaMenu($menu) && $langkah = $user->langkahAwal()) {
            $pesan = 'Isi ' . Role::MENU_KEPENGURUSAN[$langkah] . ' terlebih dahulu. Urutannya: Bidang, Jabatan, lalu Pengurus.';

            abort_if($request->expectsJson(), 403, $pesan);

            return redirect()->route("kepengurusan.{$langkah}.index", $user->periode_id)->with('warning', $pesan);
        }

        abort_unless($user->bisaMenu($menu), 403);

        return $next($request);
    }
}
