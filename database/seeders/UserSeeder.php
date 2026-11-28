<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@foodorder.vn'],
            [
                'name' => 'Quản trị viên Hệ thống',
                'phone' => '0901000001',
                'address' => '123 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('Admin@123'),
            ]
        );

        $customer1 = User::updateOrCreate(
            ['email' => 'khachhang@foodorder.vn'],
            [
                'name' => 'Nguyễn Văn An',
                'phone' => '0909123456',
                'address' => '45 Lê Lợi, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh',
                'role' => User::ROLE_CUSTOMER,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
            ]
        );

        UserAddress::updateOrCreate(
            ['user_id' => $customer1->id, 'label' => 'Nhà riêng'],
            [
                'recipient_name' => 'Nguyễn Văn An',
                'recipient_phone' => '0909123456',
                'address_line' => '45 Lê Lợi',
                'ward' => 'Phường Bến Nghé',
                'district' => 'Quận 1',
                'city' => 'TP. Hồ Chí Minh',
                'is_default' => true,
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'minhanh@example.com'],
            [
                'name' => 'Trần Thị Minh Anh',
                'phone' => '0918654321',
                'address' => '210 Cách Mạng Tháng 8, Quận 3, TP. Hồ Chí Minh',
                'role' => User::ROLE_CUSTOMER,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
            ]
        );

        UserAddress::updateOrCreate(
            ['user_id' => $customer2->id, 'label' => 'Văn phòng'],
            [
                'recipient_name' => 'Trần Thị Minh Anh',
                'recipient_phone' => '0918654321',
                'address_line' => '210 Cách Mạng Tháng 8',
                'ward' => 'Phường 10',
                'district' => 'Quận 3',
                'city' => 'TP. Hồ Chí Minh',
                'is_default' => true,
            ]
        );
    }
}
