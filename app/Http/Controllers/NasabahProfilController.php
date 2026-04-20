<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NasabahProfilController extends Controller
{
    public function index(Request $request)
    {
        $activePage = 'profil';

        // Dummy user data
        $user = [
            'id_nasabah' => 1,
            'nama_nasabah' => 'Ridho Pratama',
            'username' => 'ridhopratama',
            'email' => 'ridho@example.com',
            'alamat' => 'Jl. Merdeka No. 42, Jakarta Selatan',
            'no_hp' => '082123456789',
            'saldo' => 250000,
            'tanggal_daftar' => '2024-01-10'
        ];

        session([
            'nama_nasabah' => $user['nama_nasabah'],
            'saldo' => $user['saldo'],
            'username' => $user['username'],
            'email' => $user['email'],
            'alamat' => $user['alamat'],
            'no_hp' => $user['no_hp'],
        ]);

        // Generate initials
        $initials = $this->getInitials($user['nama_nasabah'] ?? 'User');

        return view('nasabah.profil', compact(
            'activePage',
            'user',
            'initials'
        ));
    }

    private function getInitials($name)
    {
        $initials = '';
        $words = explode(' ', $name);
        foreach ($words as $word) {
            if (trim($word) !== '') {
                $initials .= strtoupper(substr($word, 0, 1));
                if (strlen($initials) >= 2) break;
            }
        }
        // Jika hanya 1 huruf, tambahkan huruf pertama lagi
        if (strlen($initials) == 1 && isset($words[0])) {
            $initials .= strtoupper(substr($words[0], 1, 1));
        }
        return $initials;
    }
}
