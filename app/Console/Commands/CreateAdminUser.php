<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'إنشاء حساب مدير نظام (أدمن) جديد — الدور الوحيد الذي لا يمكن التسجيل به من واجهة الموقع';

    public function handle(): int
    {
        $name = $this->ask('اسم المدير');
        $email = $this->ask('البريد الإلكتروني');
        $password = $this->secret('كلمة المرور (لن تظهر أثناء الكتابة)');
        $passwordConfirmation = $this->secret('تأكيد كلمة المرور');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $admin = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->info("تم إنشاء حساب المدير بنجاح: {$admin->email}");

        return self::SUCCESS;
    }
}

