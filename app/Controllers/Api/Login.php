<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\LoginorclModel;

class Login extends BaseController
{
    public function index()
    {
        // PAKAI RAW INPUT (PALING STABIL)
        //$data = $this->request->getRawInput();

       // $namaUser = $data['NAMA_USER'] ?? null;
       // $passb    = $data['PASSB'] ?? null;

        // Ambil RAW JSON
        $data = $this->request->getJSON(true);

        // Fallback kalau bukan JSON
        if (!$data) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Request harus JSON'
            ]);
        }

        $namaUser = $data['NAMA_USER'] ?? null;
        $passb    = $data['PASSB'] ?? null;

        if (!$namaUser || !$passb) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'NAMA_USER dan PASSB wajib diisi'
            ]);
        }

        $model = new LoginorclModel();
        $user  = $model->login($namaUser, $passb);

        if (!$user) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 'error',
                'message' => 'Username atau password salah'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'source' => 'oracle',
            'data'   => $user
        ]);
    }
}
