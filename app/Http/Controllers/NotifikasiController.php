<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'belum_dibaca' => $user->unreadNotifications()->count(),
            'data' => $user->notifications()->latest()->limit(20)->get()->map(fn ($n) => [
                'id' => $n->id,
                'judul' => $n->data['judul'] ?? '',
                'pesan' => $n->data['pesan'] ?? '',
                'ikon' => $n->data['ikon'] ?? 'fa-bell',
                'dibaca' => (bool) $n->read_at,
                'waktu' => $n->created_at->locale('id')->diffForHumans(),
            ]),
        ]);
    }

    /** Tandai dibaca lalu buka halaman tujuannya. */
    public function buka(Request $request, string $id)
    {
        $notifikasi = $request->user()->notifications()->findOrFail($id);
        $notifikasi->markAsRead();

        return redirect($notifikasi->data['url'] ?? route('dashboard'));
    }

    public function bacaSemua(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json(['status' => true]);
    }
}
