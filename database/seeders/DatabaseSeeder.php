<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    // User::factory(10)->create();

    $pwd = Hash::make(env('USER_PASSWORD', 'password'));
    User::factory()->createMany([
      [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => $pwd,
      ],
      [
        'name' => 'Petugas 1',
        'email' => 'petugas1@mail.com',
        'password' => $pwd,
      ],
      [
        'name' => 'Petugas 2',
        'email' => 'petugas1@mail.com',
        'password' => $pwd,
      ],
      [
        'name' => 'Petugas 3',
        'email' => 'petugas1@mail.com',
        'password' => $pwd,
      ]
    ]);

    $now = now();
    $products = [
      ['name' => 'Kertas HVS A4 70gsm', 'min_stock' => 20, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Kertas HVS F4 70gsm', 'min_stock' => 15, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Pulpen Hitam', 'min_stock' => 20, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Pulpen Biru', 'min_stock' => 20, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Pensil 2B', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Penghapus', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Penggaris 30cm', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Spidol Whiteboard Hitam', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Spidol Permanen', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Stabilo Kuning', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Sticky Notes', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Buku Tulis', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Map Plastik', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Ordner', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Amplop Cokelat', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Isi Staples', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Stapler', 'min_stock' => 3, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Gunting', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Lem Kertas', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Lakban Bening', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Lakban Cokelat', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Correction Tape', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Cutter', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Isi Cutter', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Binder Clip', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Paper Clip', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Tinta Printer Hitam', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Tinta Printer Warna', 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Baterai AA', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
      ['name' => 'Baterai AAA', 'min_stock' => 10, 'created_at' => $now, 'updated_at' => $now],
    ];

    DB::table('products')->insert($products);
  }
}
