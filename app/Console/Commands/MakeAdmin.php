<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'apotek:make-admin {email : Email akun yang sudah terdaftar}';

    protected $description = 'Jadikan akun yang sudah terdaftar sebagai admin apotek';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Akun dengan email tersebut tidak ditemukan. Daftarkan akun terlebih dahulu.');

            return self::FAILURE;
        }

        $user->forceFill(['role' => User::ROLE_ADMIN])->save();

        $this->info("{$user->email} sekarang berperan sebagai admin.");

        return self::SUCCESS;
    }
}
