<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\Product;
use App\Models\ProductTarget;
use App\Models\ProductWeight;
use App\Models\Role;
use App\Models\Satker;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'kepala_cabang', 'display_name' => 'Kepala Cabang', 'permissions' => ['dashboard', 'potensi', 'monitoring', 'laporan']],
            ['name' => 'rm_sales', 'display_name' => 'RM / Sales', 'permissions' => ['dashboard', 'potensi', 'monitoring', 'aktivitas']],
            ['name' => 'teller_cs', 'display_name' => 'Teller / Customer Service', 'permissions' => ['potensi_add', 'aktivitas_assigned']],
            ['name' => 'administrator', 'display_name' => 'Administrator', 'permissions' => ['all', 'pengaturan']],
        ];
        foreach ($roles as $r) {
            Role::updateOrCreate(['name' => $r['name']], $r);
        }

        $kacabRole = Role::where('name', 'kepala_cabang')->first();
        $rmRole = Role::where('name', 'rm_sales')->first();
        $csRole = Role::where('name', 'teller_cs')->first();
        $adminRole = Role::where('name', 'administrator')->first();

        $users = [
            ['role_id' => $kacabRole->id, 'name' => 'Zaky Faishal', 'email' => 'kacab@mandiricilangkap.sim', 'nip' => 'SIM-001', 'jabatan' => 'Kepala Cabang', 'password' => Hash::make('Mandiri2026!')],
            ['role_id' => $rmRole->id, 'name' => 'Rizky Maulana', 'email' => 'rizky.rm@mandiricilangkap.sim', 'nip' => 'SIM-002', 'jabatan' => 'Relationship Manager', 'password' => Hash::make('Mandiri2026!')],
            ['role_id' => $rmRole->id, 'name' => 'Andi Nugroho', 'email' => 'andi.rm@mandiricilangkap.sim', 'nip' => 'SIM-003', 'jabatan' => 'Relationship Manager', 'password' => Hash::make('Mandiri2026!')],
            ['role_id' => $csRole->id, 'name' => 'Sari Rahmawati', 'email' => 'cs.cilangkap@mandiricilangkap.sim', 'nip' => 'SIM-004', 'jabatan' => 'Customer Service', 'password' => Hash::make('Mandiri2026!')],
            ['role_id' => $adminRole->id, 'name' => 'Admin CBM', 'email' => 'admin@mandiricilangkap.sim', 'nip' => 'SIM-005', 'jabatan' => 'Administrator', 'password' => Hash::make('Mandiri2026!')],
        ];
        foreach ($users as $u) {
            User::updateOrCreate(['email' => $u['email']], $u);
        }

        $insts = [
            ['code' => 'TNI_AL', 'name' => 'TNI AL', 'strategy_focus' => 'Retention & Cross-selling', 'strategy_description' => 'Penetrasi payroll sudah tinggi. Fokus menjaga retensi dan cross-selling KSM, KPR, KKB, Kartu Kredit.'],
            ['code' => 'TNI_AU', 'name' => 'TNI AU', 'strategy_focus' => 'Acquisition & Expansion', 'strategy_description' => 'Akuisisi payroll baru mencakup 2 satker. Fokus ekspansi ke satker belum terakuisisi.'],
            ['code' => 'MABES_TNI', 'name' => 'Mabes TNI', 'strategy_focus' => 'Expansion & Optimization', 'strategy_description' => 'Penetrasi payroll parsial. Fokus akuisisi payroll tambahan dan optimalisasi produk.'],
        ];
        foreach ($insts as $i) {
            Institution::updateOrCreate(['code' => $i['code']], $i);
        }

        // KC Cilangkap does NOT have KUR — exclude KUR from active products
        $products = [
            ['code' => 'DPK', 'name' => 'DPK', 'unit_type' => 'currency_miliar', 'is_credit_product' => false, 'target' => 250.0, 'actual' => 218.5, 'weight' => 25],
            ['code' => 'PAYROLL', 'name' => 'Payroll', 'unit_type' => 'count', 'is_credit_product' => false, 'target' => 20000, 'actual' => 18360, 'weight' => 25],
            ['code' => 'LIVIN', 'name' => "Second Account / Livin'", 'unit_type' => 'count', 'is_credit_product' => false, 'target' => 4200, 'actual' => 3000, 'weight' => 15],
            ['code' => 'KSM', 'name' => 'KSM', 'unit_type' => 'count', 'is_credit_product' => true, 'target' => 350, 'actual' => 230, 'weight' => 15],
            ['code' => 'KPR', 'name' => 'KPR', 'unit_type' => 'count', 'is_credit_product' => true, 'target' => 100, 'actual' => 70, 'weight' => 10],
            ['code' => 'KKB', 'name' => 'KKB', 'unit_type' => 'count', 'is_credit_product' => true, 'target' => 80, 'actual' => 55, 'weight' => 5],
            ['code' => 'CC', 'name' => 'Kartu Kredit', 'unit_type' => 'count', 'is_credit_product' => true, 'target' => 200, 'actual' => 150, 'weight' => 5],
        ];
        foreach ($products as $p) {
            $prod = Product::updateOrCreate(['code' => $p['code']], [
                'name' => $p['name'],
                'unit_type' => $p['unit_type'],
                'is_credit_product' => $p['is_credit_product'],
                'is_active' => true,
            ]);
            ProductTarget::updateOrCreate(['product_id' => $prod->id, 'periode' => '2026-11'], [
                'target_value' => $p['target'],
                'actual_value' => $p['actual'],
            ]);
            ProductWeight::updateOrCreate(['product_id' => $prod->id], [
                'weight_percent' => $p['weight'],
                'requires_internal_validation' => $p['is_credit_product'],
            ]);
        }
    }
}
