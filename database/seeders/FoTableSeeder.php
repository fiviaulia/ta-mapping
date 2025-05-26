<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoTableSeeder extends Seeder
{
    public function run()
    {
        $this->disableForeignKeys();
        $this->truncateAll();
        $this->enableForeignKeys();

        $lokasis    = $this->seedLokasis();
        $odcs       = $this->seedOdcs($lokasis);
        $kabelOdcs  = $this->seedKabelOdcs($odcs);
        $odps       = $this->seedOdps($lokasis, $kabelOdcs);
        $kabelOdps  = $this->seedKabelOdps($odps);
        $this->seedClients($lokasis, $kabelOdps);

        $this->command->info('FoTableSeeder completed successfully.');
    }

    protected function disableForeignKeys()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    }

    protected function enableForeignKeys()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    protected function truncateAll()
    {
        foreach (
            [
                'fo_client_ftths',
                'fo_kabel_odps',
                'fo_odps',
                'fo_kabel_odcs',
                'fo_odcs',
                'fo_lokasis',
            ] as $table
        ) {
            DB::table($table)->truncate();
        }
    }

    protected function seedLokasis(): array
    {
        $rows = [];
        for ($i = 1; $i <= 3; $i++) {
            $rows[] = [
                'id'          => $i,
                'nama_lokasi' => "Lokasi {$i}",
                'deskripsi'   => "Deskripsi lokasi {$i}",
                'latitude'    => -6.2 + $i * 0.01,
                'longitude'   => 106.8 + $i * 0.01,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }
        DB::table('fo_lokasis')->insert($rows);
        return $rows;
    }

    protected function seedOdcs(array $lokasis): array
    {
        $rows = [];
        foreach ($lokasis as $lokasi) {
            for ($i = 1; $i <= 2; $i++) {
                $rows[] = [
                    'id'            => (($lokasi['id'] - 1) * 2) + $i,
                    'lokasi_id'     => $lokasi['id'],
                    'nama_odc'      => "ODC {$lokasi['id']}-{$i}",
                    'tipe_splitter' => collect(['1:8', '1:16', '1:32'])->random(),
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];
            }
        }
        DB::table('fo_odcs')->insert($rows);
        return $rows;
    }

    protected function seedKabelOdcs(array $odcs): array
    {
        $rows = [];
        foreach ($odcs as $odc) {
            for ($i = 1; $i <= 2; $i++) {
                $rows[] = [
                    'id'               => (($odc['id'] - 1) * 2) + $i,
                    'odc_id'           => $odc['id'],
                    'nama_kabel_odc'   => "KabelODC {$odc['id']}-{$i}",
                    'tipe_kabel'       => collect(['singlecore', 'multicore'])->random(),
                    'panjang_kabel'    => rand(100, 500),
                    'jumlah_tube'      => rand(1, 12),
                    'jumlah_core'      => rand(2, 24),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
            }
        }
        DB::table('fo_kabel_odcs')->insert($rows);
        return $rows;
    }

    protected function seedOdps(array $lokasis, array $kabelOdcs): array
    {
        $rows = [];
        foreach ($lokasis as $lokasi) {
            foreach ($kabelOdcs as $kabelOdc) {
                if ($kabelOdc['odc_id'] % $lokasi['id'] === 0) {
                    for ($i = 1; $i <= 2; $i++) {
                        $rows[] = [
                            'id'            => count($rows) + 1,
                            'lokasi_id'     => $lokasi['id'],
                            'kabel_odc_id'  => $kabelOdc['id'],
                            'nama_odp'      => "ODP {$lokasi['id']}-{$kabelOdc['id']}-{$i}",
                            'tipe_splitter' => collect(['1:8', '1:16', '1:32'])->random(),
                            'created_at'    => now(),
                            'updated_at'    => now(),
                        ];
                    }
                }
            }
        }
        DB::table('fo_odps')->insert($rows);
        return $rows;
    }

    protected function seedKabelOdps(array $odps): array
    {
        $rows = [];
        foreach ($odps as $odp) {
            for ($i = 1; $i <= 2; $i++) {
                $rows[] = [
                    'id'               => count($rows) + 1,
                    'odp_id'           => $odp['id'],
                    'nama_kabel_odp'   => "KabelODP {$odp['id']}-{$i}",
                    'tipe_kabel'       => collect(['singlecore', 'multicore'])->random(),
                    'panjang_kabel'    => rand(50, 200),
                    'jumlah_core'      => rand(2, 12),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
            }
        }
        DB::table('fo_kabel_odps')->insert($rows);
        return $rows;
    }

    protected function seedClients(array $lokasis, array $kabelOdps): void
    {
        $rows = [];
        foreach ($lokasis as $lokasi) {
            foreach ($kabelOdps as $kabelOdp) {
                if ($kabelOdp['id'] % $lokasi['id'] === 0) {
                    $rows[] = [
                        'lokasi_id'     => $lokasi['id'],
                        'kabel_odp_id'  => $kabelOdp['id'],
                        'nama_client'   => "Client {$lokasi['id']}-{$kabelOdp['id']}",
                        'alamat'        => "Jl. Dummy {$lokasi['id']}-{$kabelOdp['id']}",
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ];
                }
            }
        }
        DB::table('fo_client_ftths')->insert($rows);
    }
}
