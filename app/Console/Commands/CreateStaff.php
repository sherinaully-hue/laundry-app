<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateStaff extends Command
{
    protected $signature = 'staff:create';

    protected $description = 'Create one of the four authorized laundry staff accounts';

    public function handle(): int
    {
        if (User::count() >= 4) {
            $this->error('Batas empat akun staf sudah tercapai.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nama petugas'));
        $username = trim((string) $this->ask('Nama pengguna'));
        $password = (string) $this->secret('Kata sandi (minimal 12 karakter)');
        $confirmation = (string) $this->secret('Ulangi kata sandi');

        $validator = Validator::make(
            compact('name', 'username', 'password'),
            [
                'name' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'max:255', 'unique:users,username'],
                'password' => ['required', 'string', 'min:12'],
            ]
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        if (! hash_equals($password, $confirmation)) {
            $this->error('Konfirmasi kata sandi tidak cocok.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'username' => $username,
            'password' => Hash::make($password),
        ]);

        $this->info('Akun staf berhasil dibuat.');

        return self::SUCCESS;
    }
}
