<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run()
    {
        $table = $this->db->table('mahasiswa');

        if ($table->countAllResults() > 0) {
            return;
        }

        $table->insertBatch([
            [
                'nim' => '2026001',
                'nama' => 'Jopan LOPE Arya CELALUUU',
                'email' => 'mahasiswa1@example.test',
                'prodi' => 'Teknik Informatika',
                'angkatan' => '2026',
                'ipk' => 3.75,
            ],
            [
                'nim' => '2026003',
                'nama' => 'Nulla nisi labore qu',
                'email' => 'mahasiswa2@example.test',
                'prodi' => 'Excepturi ipsum ea p',
                'angkatan' => '2026',
                'ipk' => 3.00,
            ],
            [
                'nim' => '2026004',
                'nama' => 'Nisi magni deleniti',
                'email' => 'mahasiswa3@example.test',
                'prodi' => 'Enim laboriosam dol',
                'angkatan' => '2026',
                'ipk' => 3.10,
            ],
            [
                'nim' => '2026005',
                'nama' => 'Unde laboriosam vel',
                'email' => 'mahasiswa4@example.test',
                'prodi' => 'Aut recusandae Enim',
                'angkatan' => '2026',
                'ipk' => 3.40,
            ],
            [
                'nim' => '2026006',
                'nama' => 'Sit natus omnis sed',
                'email' => 'mahasiswa5@example.test',
                'prodi' => 'Sit soluta nostrum',
                'angkatan' => '2026',
                'ipk' => 3.20,
            ],
            [
                'nim' => '0001',
                'nama' => 'Officia vero nostrud',
                'email' => 'mahasiswa6@example.test',
                'prodi' => 'Exercitationem ut mo',
                'angkatan' => '2026',
                'ipk' => 3.20,
            ],
            [
                'nim' => '001',
                'nama' => 'Officia aute tempora',
                'email' => 'mahasiswa7@example.test',
                'prodi' => 'Quia unde et illo te',
                'angkatan' => '2026',
                'ipk' => 3.40,
            ],
            [
                'nim' => '4523210002',
                'nama' => 'Et eos quaerat conse',
                'email' => 'mahasiswa8@example.test',
                'prodi' => 'Sint qui hic id non',
                'angkatan' => '2026',
                'ipk' => 3.10,
            ],
            [
                'nim' => '000013',
                'nama' => 'Enim officiis cupidi',
                'email' => 'mahasiswa9@example.test',
                'prodi' => 'Nisi ex vero consequ',
                'angkatan' => '2026',
                'ipk' => 4.00,
            ],
        ]);
    }
}