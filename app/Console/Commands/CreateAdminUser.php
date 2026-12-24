<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    protected $signature = 'portal:create-admin {name? : Nama admin} {email? : Alamat email admin}';

    protected $description = 'Membuat akun admin portal secara interaktif tanpa menyimpan kredensial di kode';

    public function handle(): int
    {
        $name = trim((string) ($this->argument('name') ?? $this->ask('Nama admin')));
        $email = trim((string) ($this->argument('email') ?? $this->ask('Alamat email admin')));
        $password = (string) $this->secret('Kata sandi admin (minimal 8 karakter, kombinasi huruf dan angka)');
        $confirmation = (string) $this->secret('Ulangi kata sandi admin');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'name.required' => 'Nama admin wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $this->info('Akun admin berhasil dibuat. Kata sandi tidak ditampilkan atau disimpan di repositori.');

        return self::SUCCESS;
    }
}
