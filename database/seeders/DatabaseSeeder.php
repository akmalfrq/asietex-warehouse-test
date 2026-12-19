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

    DB::table('inventory_items')->delete();
    DB::table('inventories')->delete();
    DB::table('partners')->delete();
    DB::table('products')->delete();
    DB::table('users')->delete();

    DB::statement('ALTER TABLE inventory_items AUTO_INCREMENT = 1');
    DB::statement('ALTER TABLE inventories AUTO_INCREMENT = 1');
    DB::statement('ALTER TABLE partners AUTO_INCREMENT = 1');
    DB::statement('ALTER TABLE products AUTO_INCREMENT = 1');
    DB::statement('ALTER TABLE users AUTO_INCREMENT = 1');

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
        'email' => 'petugas2@mail.com',
        'password' => $pwd,
      ],
      [
        'name' => 'Petugas 3',
        'email' => 'petugas3@mail.com',
        'password' => $pwd,
      ]
    ]);

    // Product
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

    //
    //Partner
    $partners = [
      // Customers
      [
        'name' => 'PT Maju Bersama',
        'type' => 'c',
        'contact' => '081234567801',
        'description' => 'Perusahaan jasa konstruksi',
        'created_at' => $now,
        'updated_at' => $now,
      ],
      [
        'name' => 'CV Sumber Rezeki',
        'type' => 'c',
        'contact' => '081234567802',
        'description' => 'Usaha perdagangan umum',
        'created_at' => $now,
        'updated_at' => $now,
      ],
      [
        'name' => 'PT Digital Nusantara',
        'type' => 'c',
        'contact' => '081234567803',
        'description' => 'Perusahaan teknologi informasi',
        'created_at' => $now,
        'updated_at' => $now,
      ],
      [
        'name' => 'CV Berkah Mandiri',
        'type' => 'c',
        'contact' => '081234567804',
        'description' => 'Perusahaan distribusi dan perdagangan',
        'created_at' => $now,
        'updated_at' => $now,
      ],
      [
        'name' => 'PT Cipta Karya Indonesia',
        'type' => 'c',
        'contact' => '081234567805',
        'description' => 'Perusahaan konsultan dan kontraktor',
        'created_at' => $now,
        'updated_at' => $now,
      ],
      [
        'name' => 'One Time Customer',
        'type' => 'c',
        'contact' => null,
        'description' => null,
        'created_at' => $now,
        'updated_at' => $now,
      ],

      // Suppliers
      [
        'name' => 'PT Sinar Stationery',
        'type' => 's',
        'contact' => '081234567806',
        'description' => 'Supplier alat tulis kantor',
        'created_at' => $now,
        'updated_at' => $now,
      ],
      [
        'name' => 'CV Mitra ATK',
        'type' => 's',
        'contact' => '081234567807',
        'description' => 'Distributor perlengkapan kantor',
        'created_at' => $now,
        'updated_at' => $now,
      ],
      [
        'name' => 'PT Kertas Indonesia',
        'type' => 's',
        'contact' => '081234567808',
        'description' => 'Supplier kertas dan produk percetakan',
        'created_at' => $now,
        'updated_at' => $now,
      ],
      [
        'name' => 'CV Aneka Perlengkapan',
        'type' => 's',
        'contact' => '081234567809',
        'description' => 'Supplier perlengkapan operasional kantor',
        'created_at' => $now,
        'updated_at' => $now,
      ],
      [
        'name' => 'PT Global Office Supply',
        'type' => 's',
        'contact' => '081234567810',
        'description' => 'Distributor kebutuhan kantor dan ATK',
        'created_at' => $now,
        'updated_at' => $now,
      ],
    ];
    DB::table('partners')->insert($partners);
  }
}
