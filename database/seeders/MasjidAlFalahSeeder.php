<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\DisplayConfig;
use App\Models\DonasiNatura;
use App\Models\KategoriPenggunaan;
use App\Models\Masjid;
use App\Models\MasterUtilitas;
use App\Models\MusafirKunjungan;
use App\Models\MusafirProfile;
use App\Models\Mustahik;
use App\Models\PengurusMasjid;
use App\Models\PosDana;
use App\Models\ProgramMasjid;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasjidAlFalahSeeder extends Seeder
{
    public function run(): void
    {
        $masjid = Masjid::firstOrCreate(
            ['kode_masjid' => 'AFG-MLG-01'],
            [
                'slug' => 'al-falah-gadang',
                'nama' => 'Masjid Al Falah Gadang',
                'alamat' => 'Jl. Kolonel Sugiono, Gadang, Kec. Sukun, Kota Malang',
                'kota' => 'Kota Malang',
                'latitude' => -8.0112500,
                'longitude' => 112.6317200,
                'tema_warna' => ['primary' => '#064E3B', 'accent' => '#C9A227'],
                'fitur_musafir_24j' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'superadmin@imara.id'],
            [
                'masjid_id' => $masjid->id,
                'name' => 'Superadmin IMARA',
                'no_hp' => '081200000000',
                'role' => 'superadmin',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        $takmir = User::firstOrCreate(
            ['email' => 'takmir@masjidalfalahgadang.com'],
            [
                'masjid_id' => $masjid->id,
                'name' => 'H. Abdullah Syukur',
                'no_hp' => '081234567890',
                'role' => 'takmir',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'marbot@masjidalfalahgadang.com'],
            [
                'masjid_id' => $masjid->id,
                'name' => 'Pak Ahmad (Petugas 24 Jam)',
                'no_hp' => '081234567891',
                'role' => 'marbot',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'khatib@masjidalfalahgadang.com'],
            [
                'masjid_id' => $masjid->id,
                'name' => 'Ust. Dr. H. Ahmad Fauzi, M.Ag',
                'no_hp' => '081234567892',
                'role' => 'khatib',
                'is_active' => true,
                'password' => Hash::make('password123'),
            ]
        );

        // 4 Pos Dana Terpisah (Fund Segregation Syariah)
        $posOperasional = PosDana::firstOrCreate(
            ['masjid_id' => $masjid->id, 'kategori_syariah' => 'operasional', 'nama_pos' => 'Kas Operasional / Infaq Umum'],
            [
                'deskripsi_aturan' => 'Listrik, air, kebersihan, honor marbot & pemeliharaan fasilitas.',
                'saldo_saat_ini' => 42850000,
                'terkunci_asnaf' => false,
                'pokok_abadi' => false,
            ]
        );

        $posZakat = PosDana::firstOrCreate(
            ['masjid_id' => $masjid->id, 'kategori_syariah' => 'zakat', 'nama_pos' => 'Dana Zakat (Maal & Fitrah)'],
            [
                'deskripsi_aturan' => 'Terkunci khusus untuk penyaluran kepada 8 asnaf terverifikasi takmir.',
                'saldo_saat_ini' => 18400000,
                'terkunci_asnaf' => true,
                'pokok_abadi' => false,
            ]
        );

        $posWakaf = PosDana::firstOrCreate(
            ['masjid_id' => $masjid->id, 'kategori_syariah' => 'wakaf', 'nama_pos' => 'Dana Wakaf Produktif'],
            [
                'deskripsi_aturan' => 'Pokok aset dijaga tetap utuh; hanya manfaat/hasil yang disalurkan.',
                'saldo_saat_ini' => 125000000,
                'terkunci_asnaf' => false,
                'pokok_abadi' => true,
            ]
        );

        $posSosial = PosDana::firstOrCreate(
            ['masjid_id' => $masjid->id, 'kategori_syariah' => 'sosial', 'nama_pos' => 'Dana Sosial & Santunan Yatim'],
            [
                'deskripsi_aturan' => 'Santunan anak yatim binaan, program qurban, dan tanggap darurat.',
                'saldo_saat_ini' => 11200000,
                'terkunci_asnaf' => false,
                'pokok_abadi' => false,
            ]
        );

        // Master Utilitas (ID Pelanggan tetap: PLN, PDAM, Internet)
        $utilitasSeed = [
            ['jenis' => 'listrik', 'nama_label' => 'Meteran Utama Masjid', 'nomor_pelanggan' => '512340098821', 'provider_info' => 'PLN Pascabayar 13.200 VA'],
            ['jenis' => 'listrik', 'nama_label' => 'Meteran Area Musafir 24 Jam', 'nomor_pelanggan' => '512340098899', 'provider_info' => 'PLN 3.500 VA'],
            ['jenis' => 'pdam', 'nama_label' => 'PDAM Tempat Wudhu & Utama', 'nomor_pelanggan' => '0412008812', 'provider_info' => 'Perumda Tugu Tirta Malang'],
            ['jenis' => 'internet', 'nama_label' => 'WiFi Masjid & Live Kajian', 'nomor_pelanggan' => 'BIZ-MLG-88412', 'provider_info' => 'Biznet 100 Mbps'],
        ];
        foreach ($utilitasSeed as $u) {
            MasterUtilitas::firstOrCreate(
                ['masjid_id' => $masjid->id, 'nomor_pelanggan' => $u['nomor_pelanggan']],
                [...$u, 'is_active' => true]
            );
        }

        // Master Pengurus Takmir, Marbot & Khatib
        $pengurusSeed = [
            ['nama' => 'H. Abdullah Syukur', 'peran' => 'takmir', 'jabatan' => 'Ketua Takmir', 'no_hp' => '081234567890', 'honor_standar' => 0],
            ['nama' => 'H. Slamet Raharjo', 'peran' => 'takmir', 'jabatan' => 'Bendahara Masjid', 'no_hp' => '081234567893', 'honor_standar' => 0],
            ['nama' => 'Pak Ahmad', 'peran' => 'marbot', 'jabatan' => 'Marbot Shift Pagi', 'no_hp' => '081234567891', 'honor_standar' => 1800000],
            ['nama' => 'Pak Hasan', 'peran' => 'marbot', 'jabatan' => 'Marbot & Jaga Musafir 24 Jam', 'no_hp' => '081234567894', 'honor_standar' => 2000000],
            ['nama' => 'Ust. Dr. H. Ahmad Fauzi, M.Ag', 'peran' => 'khatib', 'jabatan' => 'Khatib Jumat & Kajian', 'no_hp' => '081234567892', 'honor_standar' => 500000],
            ['nama' => 'Ust. Muhammad Ridwan', 'peran' => 'imam', 'jabatan' => 'Imam Rawatib & Kajian Maghrib', 'no_hp' => '081234567895', 'honor_standar' => 350000],
        ];
        foreach ($pengurusSeed as $p) {
            PengurusMasjid::firstOrCreate(
                ['masjid_id' => $masjid->id, 'nama' => $p['nama'], 'peran' => $p['peran']],
                [...$p, 'is_active' => true]
            );
        }

        // Master Aset & Inventaris Barang Masjid
        $asetSeed = [
            ['kode_aset' => 'AST-001', 'nama_barang' => 'AC Standing Floor 5 PK', 'kategori' => 'Pendingin / AC', 'lokasi' => 'Ruang Sholat Utama', 'jumlah' => 4, 'kondisi' => 'baik', 'nilai_perolehan' => 48000000],
            ['kode_aset' => 'AST-002', 'nama_barang' => 'Sound System & Mixer Digital 16Ch', 'kategori' => 'Audio / Sound', 'lokasi' => 'Ruang Sholat Utama', 'jumlah' => 1, 'kondisi' => 'baik', 'nilai_perolehan' => 26000000],
            ['kode_aset' => 'AST-003', 'nama_barang' => 'Smart TV Display 55 Inch', 'kategori' => 'Elektronik', 'lokasi' => 'Serambi & Lantai 2', 'jumlah' => 2, 'kondisi' => 'baik', 'nilai_perolehan' => 14000000],
            ['kode_aset' => 'AST-004', 'nama_barang' => 'Matras & Loker Istirahat Musafir 24J', 'kategori' => 'Fasilitas Musafir', 'lokasi' => 'Ruang Musafir', 'jumlah' => 10, 'kondisi' => 'baik', 'nilai_perolehan' => 12500000],
        ];
        foreach ($asetSeed as $a) {
            Aset::firstOrCreate(
                ['masjid_id' => $masjid->id, 'kode_aset' => $a['kode_aset']],
                $a
            );
        }

        // Master Kategori & Jenis Pengeluaran Dinamis beserta Skema Field Detail (Terhubung ke Data Master!)
        $defaultKategoris = [
            $posOperasional->id => [
                [
                    'jenis' => 'Utilitas / Tagihan Rutin',
                    'nama' => 'Listrik PLN',
                    'fields' => [
                        ['key' => 'nomor_pelanggan', 'label' => 'ID Pelanggan Listrik (Master)', 'type' => 'text', 'source' => 'utilitas_listrik', 'required' => true],
                        ['key' => 'bulan_tagihan', 'label' => 'Bulan Tagihan', 'type' => 'month', 'required' => true],
                    ],
                ],
                [
                    'jenis' => 'Utilitas / Tagihan Rutin',
                    'nama' => 'Air PDAM',
                    'fields' => [
                        ['key' => 'nomor_pelanggan', 'label' => 'No. Sambungan PDAM (Master)', 'type' => 'text', 'source' => 'utilitas_pdam', 'required' => true],
                        ['key' => 'bulan_tagihan', 'label' => 'Bulan Tagihan', 'type' => 'month', 'required' => true],
                    ],
                ],
                [
                    'jenis' => 'Utilitas / Tagihan Rutin',
                    'nama' => 'Internet / WiFi Masjid',
                    'fields' => [
                        ['key' => 'id_pelanggan', 'label' => 'ID Pelanggan Internet (Master)', 'type' => 'text', 'source' => 'utilitas_internet', 'required' => true],
                        ['key' => 'bulan_tagihan', 'label' => 'Bulan Tagihan', 'type' => 'month', 'required' => true],
                    ],
                ],
                [
                    'jenis' => 'SDM & Honor',
                    'nama' => 'Honor Marbot & Petugas 24 Jam',
                    'fields' => [
                        ['key' => 'nama_petugas', 'label' => 'Pilih Marbot / Petugas (Master)', 'type' => 'text', 'source' => 'master_marbot', 'required' => true],
                        ['key' => 'bulan_periode', 'label' => 'Bulan Periode', 'type' => 'month', 'required' => true],
                    ],
                ],
                [
                    'jenis' => 'SDM & Honor',
                    'nama' => 'Ujroh Khatib, Imam & Pemateri Kajian',
                    'fields' => [
                        ['key' => 'nama_ustadz', 'label' => 'Pilih Khatib / Imam (Master)', 'type' => 'text', 'source' => 'master_khatib', 'required' => true],
                        ['key' => 'tanggal_jadwal', 'label' => 'Tanggal Tugas', 'type' => 'date', 'required' => true],
                    ],
                ],
                [
                    'jenis' => 'Aset & Pemeliharaan',
                    'nama' => 'Pemeliharaan & Perbaikan Aset',
                    'fields' => [
                        ['key' => 'nama_aset', 'label' => 'Pilih Aset Masjid (Master)', 'type' => 'text', 'source' => 'master_aset', 'required' => true],
                        ['key' => 'no_nota', 'label' => 'No. Nota / Teknisi', 'type' => 'text', 'required' => false],
                    ],
                ],
                [
                    'jenis' => 'Layanan Jamaah & Musafir',
                    'nama' => 'Konsumsi & Layanan Musafir 24 Jam',
                    'fields' => [
                        ['key' => 'item_kebutuhan', 'label' => 'Item (Air/Kopi/Beras/dll)', 'type' => 'text', 'required' => true],
                        ['key' => 'tanggal_beli', 'label' => 'Tanggal Pembelian', 'type' => 'date', 'required' => false],
                    ],
                ],
            ],
            $posZakat->id => [
                ['jenis' => 'Penyaluran Zakat 8 Asnaf', 'nama' => 'Penyaluran Zakat Fakir & Miskin', 'fields' => [['key' => 'periode', 'label' => 'Bulan Penyaluran', 'type' => 'month', 'required' => true]]],
                ['jenis' => 'Penyaluran Zakat 8 Asnaf', 'nama' => 'Bantuan Gharimin (Terlilit Hutang)', 'fields' => []],
                ['jenis' => 'Penyaluran Zakat 8 Asnaf', 'nama' => 'Bantuan Ibnu Sabil (Musafir Terlantar)', 'fields' => [['key' => 'tujuan', 'label' => 'Kota Tujuan Musafir', 'type' => 'text', 'required' => false]]],
                ['jenis' => 'Penyaluran Zakat 8 Asnaf', 'nama' => 'Bantuan Mualaf & Fisabilillah', 'fields' => []],
                ['jenis' => 'Penyaluran Zakat 8 Asnaf', 'nama' => 'Hak Amil Zakat', 'fields' => [['key' => 'periode', 'label' => 'Bulan Periode', 'type' => 'month', 'required' => true]]],
            ],
            $posSosial->id => [
                ['jenis' => 'Santunan Yatim & Sosial', 'nama' => 'Santunan Pendidikan Anak Yatim', 'fields' => [['key' => 'periode', 'label' => 'Bulan / Tahap Santunan', 'type' => 'month', 'required' => true]]],
                ['jenis' => 'Santunan Yatim & Sosial', 'nama' => 'Paket Sembako Dhuafa', 'fields' => [['key' => 'jumlah_paket', 'label' => 'Jumlah Paket Sembako', 'type' => 'number', 'required' => true]]],
                ['jenis' => 'Santunan Yatim & Sosial', 'nama' => 'Bantuan Kesehatan / Medis Warga', 'fields' => []],
                ['jenis' => 'Santunan Yatim & Sosial', 'nama' => 'Tanggap Bencana & Darurat', 'fields' => [['key' => 'lokasi', 'label' => 'Lokasi Bencana', 'type' => 'text', 'required' => false]]],
            ],
        ];

        foreach ($defaultKategoris as $posId => $items) {
            foreach ($items as $item) {
                KategoriPenggunaan::updateOrCreate(
                    [
                        'masjid_id' => $masjid->id,
                        'pos_dana_id' => $posId,
                        'nama_kategori' => $item['nama'],
                    ],
                    [
                        'jenis_pengeluaran' => $item['jenis'],
                        'field_schema_json' => $item['fields'],
                        'is_active' => true,
                    ]
                );
            }
        }

        // Sample Mutasi Transaksi
        if (Transaksi::where('masjid_id', $masjid->id)->count() === 0) {
            Transaksi::create([
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $posOperasional->id,
                'user_id' => $takmir->id,
                'tipe' => 'masuk',
                'akad' => 'Infaq Operasional Masjid',
                'nominal_pokok' => 4650000,
                'biaya_admin' => 0,
                'penanggung_admin' => 'tidak_ada',
                'metode_bayar' => 'qris',
                'status' => 'terverifikasi',
                'keterangan' => 'QRIS Kotak Jumat Pekan IV (Auto)',
                'tanggal_transaksi' => now()->subHours(5),
            ]);

            Transaksi::create([
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $posZakat->id,
                'user_id' => $takmir->id,
                'tipe' => 'keluar',
                'akad' => 'Penyaluran Zakat 8 Asnaf',
                'nominal_pokok' => 7500000,
                'biaya_admin' => 0,
                'penanggung_admin' => 'tidak_ada',
                'metode_bayar' => 'tunai',
                'status' => 'terverifikasi',
                'keterangan' => 'Penyaluran 25 KK Wilayah RW 03 (Agregat)',
                'tanggal_transaksi' => now()->subDay(),
            ]);

            Transaksi::create([
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $posWakaf->id,
                'user_id' => $takmir->id,
                'tipe' => 'masuk',
                'akad' => 'Wakaf Tunai Produktif',
                'nominal_pokok' => 5000000,
                'biaya_admin' => 0,
                'penanggung_admin' => 'tidak_ada',
                'metode_bayar' => 'transfer',
                'status' => 'terverifikasi',
                'keterangan' => 'Wakaf Pengembangan Area Istirahat Musafir',
                'tanggal_transaksi' => now()->subDays(2),
            ]);

            Transaksi::create([
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $posOperasional->id,
                'user_id' => $takmir->id,
                'tipe' => 'keluar',
                'akad' => 'Biaya Operasional Listrik & Air',
                'nominal_pokok' => 1820000,
                'biaya_admin' => 0,
                'penanggung_admin' => 'tidak_ada',
                'metode_bayar' => 'transfer',
                'status' => 'terverifikasi',
                'keterangan' => 'Pembayaran Listrik PLN & PDAM Desember',
                'tanggal_transaksi' => now()->subDays(2),
            ]);

            Transaksi::create([
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $posSosial->id,
                'user_id' => $takmir->id,
                'tipe' => 'masuk',
                'akad' => 'Santunan Anak Yatim',
                'nominal_pokok' => 2000000,
                'biaya_admin' => 14000,
                'penanggung_admin' => 'donatur',
                'metode_bayar' => 'qris',
                'status' => 'terverifikasi',
                'keterangan' => 'Donasi Santunan Yatim (Hamba Allah)',
                'tanggal_transaksi' => now()->subDays(3),
            ]);
        }

        // Sample Mustahik (Terenkripsi)
        if (Mustahik::where('masjid_id', $masjid->id)->count() === 0) {
            foreach (['menunggu', 'menunggu', 'menunggu', 'disetujui'] as $idx => $status) {
                $nik = '357301120580000' . ($idx + 1);
                Mustahik::create([
                    'masjid_id' => $masjid->id,
                    'nik_encrypted' => $nik,
                    'nik_hash' => hash_hmac('sha256', $nik, config('app.key')),
                    'nama_encrypted' => 'Warga Binaan #' . ($idx + 1),
                    'alamat_encrypted' => 'Jl. Gadang Gang ' . ($idx + 2) . ', Kota Malang',
                    'wilayah_agregat' => 'RW 03 Gadang',
                    'kategori_asnaf' => $idx % 2 === 0 ? 'fakir' : 'miskin',
                    'status_verifikasi' => $status,
                    'diverifikasi_oleh' => $status === 'disetujui' ? $takmir->id : null,
                ]);
            }
        }

        // Sample Musafir 24 Jam (Terenkripsi)
        if (MusafirProfile::where('masjid_id', $masjid->id)->count() === 0) {
            $m1Nik = '3578041405920004';
            $m1 = MusafirProfile::create([
                'masjid_id' => $masjid->id,
                'nik_encrypted' => $m1Nik,
                'nik_hash' => hash_hmac('sha256', $m1Nik, config('app.key')),
                'nama_encrypted' => 'Budi Santoso',
                'ttl_encrypted' => 'Surabaya, 14-05-1992',
                'jenis_kelamin' => 'Laki-laki',
                'kota_asal' => 'Kota Surabaya',
                'alamat_encrypted' => 'Jl. Gubeng Kertajaya, Surabaya',
            ]);

            MusafirKunjungan::create([
                'masjid_id' => $masjid->id,
                'musafir_profile_id' => $m1->id,
                'petugas_id' => $takmir->id,
                'keperluan' => 'menginap',
                'tujuan_perjalanan' => 'Lumajang',
                'check_in_at' => now()->subHours(6),
                'status' => 'aktif',
            ]);

            $m2Nik = '3404062208880012';
            $m2 = MusafirProfile::create([
                'masjid_id' => $masjid->id,
                'nik_encrypted' => $m2Nik,
                'nik_hash' => hash_hmac('sha256', $m2Nik, config('app.key')),
                'nama_encrypted' => 'Fajar Nugroho',
                'ttl_encrypted' => 'Sleman, 22-08-1988',
                'jenis_kelamin' => 'Laki-laki',
                'kota_asal' => 'Kab. Sleman, DIY',
                'alamat_encrypted' => 'Jl. Kaliurang KM 8, Sleman',
            ]);

            MusafirKunjungan::create([
                'masjid_id' => $masjid->id,
                'musafir_profile_id' => $m2->id,
                'petugas_id' => $takmir->id,
                'keperluan' => 'istirahat_singkat',
                'tujuan_perjalanan' => 'Banyuwangi',
                'check_in_at' => now()->subHours(2),
                'status' => 'aktif',
            ]);
        }

        // Master Program Masjid Dinamis
        $programSeed = [
            ['kode_program' => 'makan_siang_gratis', 'nama_program' => 'Makan Siang Gratis', 'deskripsi' => 'Penyediaan makan siang gratis untuk jamaah & musafir'],
            ['kode_program' => 'buka_bersama', 'nama_program' => 'Buka Bersama Gratis', 'deskripsi' => 'Takjil & buka puasa sunnah/Ramadhan bersama'],
            ['kode_program' => 'musafir_24j', 'nama_program' => 'Layanan Musafir 24 Jam', 'deskripsi' => 'Konsumsi & kebutuhan pantry musafir singgah 24 jam'],
            ['kode_program' => 'sembako_dhuafa', 'nama_program' => 'Sembako & Sosial', 'deskripsi' => 'Paket sembako rutin untuk warga dhuafa & yatim'],
        ];
        $programMap = [];
        foreach ($programSeed as $ps) {
            $pm = ProgramMasjid::firstOrCreate(
                ['masjid_id' => $masjid->id, 'kode_program' => $ps['kode_program']],
                [...$ps, 'is_active' => true]
            );
            $programMap[$ps['kode_program']] = $pm->id;
        }

        // Hubungkan donasi_naturas lama yang belum memiliki program_masjid_id
        DonasiNatura::where('masjid_id', $masjid->id)
            ->whereNull('program_masjid_id')
            ->get()
            ->each(function (DonasiNatura $dn) use ($programMap) {
                if (isset($programMap[$dn->program])) {
                    $dn->update(['program_masjid_id' => $programMap[$dn->program]]);
                }
            });

        // Sample Donasi Natura (Makan Siang Gratis & Buka Bersama)
        if (DonasiNatura::where('masjid_id', $masjid->id)->count() === 0) {
            $naturaSeed = [
                [
                    'program' => 'makan_siang_gratis',
                    'kategori_barang' => 'makanan_jadi',
                    'nama_item' => 'Nasi Kotak Ayam Bakar & Lalapan',
                    'jumlah' => 80,
                    'satuan' => 'Porsi',
                    'nama_donatur' => 'Hamba Allah (Warga Gadang)',
                    'estimasi_nilai' => 1600000,
                    'status' => 'disalurkan',
                    'catatan_penyaluran' => 'Disajikan untuk jamaah & musafir ba\'da Dzuhur',
                    'diterima_pada' => now()->subHours(5),
                    'disalurkan_pada' => now()->subHours(3),
                ],
                [
                    'program' => 'makan_siang_gratis',
                    'kategori_barang' => 'bahan_masakan',
                    'nama_item' => 'Sayur Bayam, Wortel, Tahu & Tempe Segar',
                    'jumlah' => 15,
                    'satuan' => 'Kg',
                    'nama_donatur' => 'Ibu Hj. Siti Aminah',
                    'estimasi_nilai' => 280000,
                    'status' => 'diolah',
                    'catatan_penyaluran' => 'Sedang dimasak tim dapur untuk makan siang besok',
                    'diterima_pada' => now()->subHours(2),
                    'disalurkan_pada' => null,
                ],
                [
                    'program' => 'buka_bersama',
                    'kategori_barang' => 'makanan_jadi',
                    'nama_item' => 'Paket Takjil Kurma & Kolak Pisang',
                    'jumlah' => 60,
                    'satuan' => 'Box',
                    'nama_donatur' => 'Keluarga Besar Bpk. Hendra',
                    'estimasi_nilai' => 600000,
                    'status' => 'diterima',
                    'catatan_penyaluran' => 'Untuk buka puasa sunnah Senin/Kamis bersama',
                    'diterima_pada' => now()->subHour(),
                    'disalurkan_pada' => null,
                ],
                [
                    'program' => 'musafir_24j',
                    'kategori_barang' => 'minuman',
                    'nama_item' => 'Air Mineral Gelas & Kopi/Teh Sachet',
                    'jumlah' => 12,
                    'satuan' => 'Dus',
                    'nama_donatur' => 'Hamba Allah',
                    'estimasi_nilai' => 300000,
                    'status' => 'disalurkan',
                    'catatan_penyaluran' => 'Stok pantry layanan musafir 24 jam',
                    'diterima_pada' => now()->subDay(),
                    'disalurkan_pada' => now()->subHours(18),
                ],
            ];

            foreach ($naturaSeed as $ns) {
                DonasiNatura::create([
                    'masjid_id' => $masjid->id,
                    'petugas_id' => $takmir->id,
                    ...$ns,
                ]);
            }
        }

        // Display TV Config
        DisplayConfig::firstOrCreate(
            ['masjid_id' => $masjid->id],
            [
                'koreksi_hijriah' => 0,
                'durasi_iqomah_json' => ['subuh' => 12, 'dzuhur' => 10, 'ashar' => 10, 'maghrib' => 7, 'isya' => 10],
                'durasi_khusyuk_menit' => 12,
                'running_text' => 'Masjid Al Falah Gadang terbuka 24 jam bagi musafir untuk beribadah, beristirahat, dan menginap.',
                'live_mode_aktif' => false,
                'version_hash' => hash('sha256', 'init-' . $masjid->id),
            ]
        );
    }
}

