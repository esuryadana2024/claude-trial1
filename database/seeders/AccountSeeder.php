<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // ===== ASET =====
            ['code' => '1000', 'name' => 'Aset Lancar', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_id' => null, 'description' => 'Kelompok aset lancar'],
            ['code' => '1100', 'name' => 'Kas', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Uang tunai di tangan'],
            ['code' => '1110', 'name' => 'Kas Kecil', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Dana kas kecil (petty cash)'],
            ['code' => '1200', 'name' => 'Bank', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Rekening bank perusahaan'],
            ['code' => '1210', 'name' => 'Bank BCA', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Rekening Bank BCA'],
            ['code' => '1220', 'name' => 'Bank Mandiri', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Rekening Bank Mandiri'],
            ['code' => '1300', 'name' => 'Piutang Usaha', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Tagihan kepada pelanggan'],
            ['code' => '1310', 'name' => 'Piutang Lain-lain', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Piutang di luar piutang usaha'],
            ['code' => '1400', 'name' => 'Persediaan', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Stok barang dagangan'],
            ['code' => '1500', 'name' => 'Biaya Dibayar Dimuka', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Pembayaran di muka untuk beban masa depan'],
            ['code' => '1600', 'name' => 'Pajak Dibayar Dimuka', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1000', 'description' => 'Uang muka pajak'],

            ['code' => '1700', 'name' => 'Aset Tidak Lancar', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_id' => null, 'description' => 'Kelompok aset tidak lancar'],
            ['code' => '1710', 'name' => 'Peralatan', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1700', 'description' => 'Peralatan operasional'],
            ['code' => '1720', 'name' => 'Akumulasi Penyusutan Peralatan', 'type' => 'asset', 'normal_balance' => 'credit', 'parent_code' => '1700', 'description' => 'Contra account - penyusutan peralatan'],
            ['code' => '1730', 'name' => 'Kendaraan', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1700', 'description' => 'Kendaraan operasional'],
            ['code' => '1740', 'name' => 'Akumulasi Penyusutan Kendaraan', 'type' => 'asset', 'normal_balance' => 'credit', 'parent_code' => '1700', 'description' => 'Contra account - penyusutan kendaraan'],
            ['code' => '1750', 'name' => 'Bangunan', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1700', 'description' => 'Bangunan milik perusahaan'],
            ['code' => '1760', 'name' => 'Tanah', 'type' => 'asset', 'normal_balance' => 'debit', 'parent_code' => '1700', 'description' => 'Tanah milik perusahaan'],

            // ===== KEWAJIBAN =====
            ['code' => '2000', 'name' => 'Kewajiban Lancar', 'type' => 'liability', 'normal_balance' => 'credit', 'parent_id' => null, 'description' => 'Kelompok kewajiban jangka pendek'],
            ['code' => '2100', 'name' => 'Hutang Usaha', 'type' => 'liability', 'normal_balance' => 'credit', 'parent_code' => '2000', 'description' => 'Tagihan dari pemasok'],
            ['code' => '2110', 'name' => 'Hutang Lain-lain', 'type' => 'liability', 'normal_balance' => 'credit', 'parent_code' => '2000', 'description' => 'Kewajiban di luar hutang usaha'],
            ['code' => '2120', 'name' => 'Hutang Gaji', 'type' => 'liability', 'normal_balance' => 'credit', 'parent_code' => '2000', 'description' => 'Gaji yang masih harus dibayar'],
            ['code' => '2130', 'name' => 'Hutang Pajak', 'type' => 'liability', 'normal_balance' => 'credit', 'parent_code' => '2000', 'description' => 'Kewajiban pajak yang belum dibayar'],
            ['code' => '2140', 'name' => 'Pendapatan Diterima Dimuka', 'type' => 'liability', 'normal_balance' => 'credit', 'parent_code' => '2000', 'description' => 'Pendapatan yang diterima sebelum jasa dilakukan'],

            ['code' => '2500', 'name' => 'Kewajiban Tidak Lancar', 'type' => 'liability', 'normal_balance' => 'credit', 'parent_id' => null, 'description' => 'Kelompok kewajiban jangka panjang'],
            ['code' => '2510', 'name' => 'Hutang Bank', 'type' => 'liability', 'normal_balance' => 'credit', 'parent_code' => '2500', 'description' => 'Pinjaman jangka panjang dari bank'],
            ['code' => '2520', 'name' => 'Hutang Leasing', 'type' => 'liability', 'normal_balance' => 'credit', 'parent_code' => '2500', 'description' => 'Kewajiban sewa guna usaha'],

            // ===== EKUITAS =====
            ['code' => '3000', 'name' => 'Ekuitas', 'type' => 'equity', 'normal_balance' => 'credit', 'parent_id' => null, 'description' => 'Kelompok ekuitas pemilik'],
            ['code' => '3100', 'name' => 'Modal', 'type' => 'equity', 'normal_balance' => 'credit', 'parent_code' => '3000', 'description' => 'Modal yang disetor pemilik'],
            ['code' => '3200', 'name' => 'Laba Ditahan', 'type' => 'equity', 'normal_balance' => 'credit', 'parent_code' => '3000', 'description' => 'Akumulasi laba yang tidak dibagikan'],
            ['code' => '3300', 'name' => 'Prive', 'type' => 'equity', 'normal_balance' => 'debit', 'parent_code' => '3000', 'description' => 'Pengambilan modal oleh pemilik'],
            ['code' => '3400', 'name' => 'Laba Tahun Berjalan', 'type' => 'equity', 'normal_balance' => 'credit', 'parent_code' => '3000', 'description' => 'Laba atau rugi periode berjalan'],

            // ===== PENDAPATAN =====
            ['code' => '4000', 'name' => 'Pendapatan', 'type' => 'revenue', 'normal_balance' => 'credit', 'parent_id' => null, 'description' => 'Kelompok pendapatan'],
            ['code' => '4100', 'name' => 'Pendapatan Usaha', 'type' => 'revenue', 'normal_balance' => 'credit', 'parent_code' => '4000', 'description' => 'Pendapatan dari kegiatan usaha utama'],
            ['code' => '4110', 'name' => 'Pendapatan Jasa', 'type' => 'revenue', 'normal_balance' => 'credit', 'parent_code' => '4000', 'description' => 'Pendapatan dari layanan jasa'],
            ['code' => '4120', 'name' => 'Pendapatan Penjualan', 'type' => 'revenue', 'normal_balance' => 'credit', 'parent_code' => '4000', 'description' => 'Pendapatan dari penjualan barang'],
            ['code' => '4200', 'name' => 'Pendapatan Lain-lain', 'type' => 'revenue', 'normal_balance' => 'credit', 'parent_code' => '4000', 'description' => 'Pendapatan di luar kegiatan usaha utama'],
            ['code' => '4210', 'name' => 'Pendapatan Bunga', 'type' => 'revenue', 'normal_balance' => 'credit', 'parent_code' => '4000', 'description' => 'Bunga dari simpanan bank'],
            ['code' => '4220', 'name' => 'Keuntungan Penjualan Aset', 'type' => 'revenue', 'normal_balance' => 'credit', 'parent_code' => '4000', 'description' => 'Keuntungan dari penjualan aset'],

            // ===== BEBAN =====
            ['code' => '5000', 'name' => 'Beban Usaha', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_id' => null, 'description' => 'Kelompok beban operasional'],
            ['code' => '5100', 'name' => 'Beban Gaji', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Gaji dan tunjangan karyawan'],
            ['code' => '5110', 'name' => 'Beban Tunjangan Karyawan', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'BPJS, asuransi, dan tunjangan lainnya'],
            ['code' => '5200', 'name' => 'Beban Sewa', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Biaya sewa gedung/tempat usaha'],
            ['code' => '5300', 'name' => 'Beban Utilitas', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Listrik, air, dan telepon'],
            ['code' => '5310', 'name' => 'Beban Listrik', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Tagihan listrik'],
            ['code' => '5320', 'name' => 'Beban Telepon & Internet', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Tagihan telepon dan internet'],
            ['code' => '5400', 'name' => 'Beban Penyusutan', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Penyusutan aset tetap'],
            ['code' => '5500', 'name' => 'Beban Pembelian', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Biaya pembelian barang/bahan'],
            ['code' => '5600', 'name' => 'Beban Pemasaran', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Biaya iklan dan promosi'],
            ['code' => '5700', 'name' => 'Beban Administrasi', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Biaya administrasi dan alat tulis'],
            ['code' => '5800', 'name' => 'Beban Perjalanan', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Biaya perjalanan dinas'],
            ['code' => '5900', 'name' => 'Beban Lain-lain', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Beban di luar kategori utama'],
            ['code' => '5910', 'name' => 'Beban Bunga', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Bunga pinjaman bank'],
            ['code' => '5920', 'name' => 'Beban Pajak', 'type' => 'expense', 'normal_balance' => 'debit', 'parent_code' => '5000', 'description' => 'Beban pajak penghasilan'],
        ];

        // Insert parent accounts first (those without parent_code)
        $createdAccounts = [];

        // First pass: create top-level accounts (no parent_code)
        foreach ($accounts as $data) {
            if (!isset($data['parent_code'])) {
                $account = Account::create([
                    'code'           => $data['code'],
                    'name'           => $data['name'],
                    'type'           => $data['type'],
                    'normal_balance' => $data['normal_balance'],
                    'parent_id'      => null,
                    'description'    => $data['description'],
                    'is_active'      => true,
                ]);
                $createdAccounts[$data['code']] = $account->id;
            }
        }

        // Second pass: create child accounts
        foreach ($accounts as $data) {
            if (isset($data['parent_code'])) {
                $parentId = $createdAccounts[$data['parent_code']] ?? null;
                $account = Account::create([
                    'code'           => $data['code'],
                    'name'           => $data['name'],
                    'type'           => $data['type'],
                    'normal_balance' => $data['normal_balance'],
                    'parent_id'      => $parentId,
                    'description'    => $data['description'],
                    'is_active'      => true,
                ]);
                $createdAccounts[$data['code']] = $account->id;
            }
        }

        $this->command->info('AccountSeeder: ' . count($createdAccounts) . ' akun berhasil dibuat.');
    }
}
