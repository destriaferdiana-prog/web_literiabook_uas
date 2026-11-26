<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pengguna extends BaseController
{
    public function index()
    {
        $users = (new UserModel())
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('admin/index', [
            'users' => $users,
        ]);
    }

    public function ubahRole(int $id)
    {
        $roleBaru = (string) $this->request->getPost('role');

        if (! in_array($roleBaru, ['admin', 'user'], true)) {
            return redirect()->to('/admin/pengguna')->with('error', 'Role tidak valid.');
        }

        if ((int) session()->get('user_id') === $id && $roleBaru !== 'admin') {
            return redirect()->to('/admin/pengguna')->with('error', 'Anda tidak dapat menurunkan role akun sendiri.');
        }

        $model = new UserModel();
        $user  = $model->find($id);

        if ($user === null) {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengguna tidak ditemukan.');
        }

        $model->update($id, ['role' => $roleBaru]);

        return redirect()->to('/admin/pengguna')->with('success', 'Role pengguna berhasil diperbarui.');
    }
}