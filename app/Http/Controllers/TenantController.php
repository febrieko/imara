<?php

namespace App\Http\Controllers;

use App\Models\DisplayConfig;
use App\Models\KategoriPenggunaan;
use App\Models\Masjid;
use App\Models\PosDana;
use App\Models\ProgramMasjid;
use App\Models\User;
use App\Support\CurrentMasjid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        $masjid = CurrentMasjid::get();

        $tenants = Masjid::withCount(['users', 'transaksis'])
            ->orderBy('id')
            ->get();

        return view('takmir.tenant', compact('masjid', 'tenants'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:150'],
            'kota' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:500'],
            'no_telp' => ['nullable', 'string', 'max:40'],
            'fitur_musafir_24j' => ['nullable', 'boolean'],
            'admin_name' => ['required', 'string', 'min:3', 'max:120'],
            'admin_email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'admin_password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        $newMasjid = DB::transaction(function () use ($validated, $request) {
            // Generate unique slug
            $baseSlug = Str::slug($validated['nama']);
            $slug = $baseSlug ?: 'masjid';
            $i = 2;
            while (Masjid::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $i++;
            }

            // Generate unique kode_masjid
            $nextNumber = (Masjid::max('id') ?? 0) + 1;
            $kode = 'IMR-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            while (Masjid::where('kode_masjid', $kode)->exists()) {
                $nextNumber++;
                $kode = 'IMR-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            }

            $masjid = Masjid::create([
                'kode_masjid' => $kode,
                'slug' => $slug,
                'nama' => trim($validated['nama']),
                'alamat' => trim($validated['alamat']),
                'kota' => trim($validated['kota']),
                'no_telp' => $validated['no_telp'] ?? null,
                'fitur_musafir_24j' => $request->boolean('fitur_musafir_24j'),
                'tema_warna' => ['primary' => '#0F5132', 'accent' => '#C8A24A'],
            ]);

            // 1. Otomatis buat 4 Pos Dana Syariat Terpisah (Fund Segregation)
            $posOp = PosDana::create([
                'masjid_id' => $masjid->id,
                'kategori_syariah' => 'operasional',
                'nama_pos' => 'Kas Operasional / Infaq Umum',
                'deskripsi_aturan' => 'Listrik, air, kebersihan, honor marbot & pemeliharaan fasilitas.',
                'saldo_saat_ini' => 0,
                'terkunci_asnaf' => false,
                'pokok_abadi' => false,
            ]);

            $posZkt = PosDana::create([
                'masjid_id' => $masjid->id,
                'kategori_syariah' => 'zakat',
                'nama_pos' => 'Dana Zakat (Maal & Fitrah)',
                'deskripsi_aturan' => 'Terkunci khusus untuk penyaluran kepada 8 asnaf terverifikasi takmir.',
                'saldo_saat_ini' => 0,
                'terkunci_asnaf' => true,
                'pokok_abadi' => false,
            ]);

            PosDana::create([
                'masjid_id' => $masjid->id,
                'kategori_syariah' => 'wakaf',
                'nama_pos' => 'Dana Wakaf Produktif',
                'deskripsi_aturan' => 'Pokok aset dijaga tetap utuh; hanya manfaat/hasil yang disalurkan.',
                'saldo_saat_ini' => 0,
                'terkunci_asnaf' => false,
                'pokok_abadi' => true,
            ]);

            $posSos = PosDana::create([
                'masjid_id' => $masjid->id,
                'kategori_syariah' => 'sosial',
                'nama_pos' => 'Dana Sosial & Santunan Yatim',
                'deskripsi_aturan' => 'Santunan anak yatim binaan, program qurban, dan tanggap darurat.',
                'saldo_saat_ini' => 0,
                'terkunci_asnaf' => false,
                'pokok_abadi' => false,
            ]);

            // 2. Kategori Pengeluaran dasar
            KategoriPenggunaan::create([
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $posOp->id,
                'jenis_pengeluaran' => 'Utilitas / Tagihan Rutin',
                'nama_kategori' => 'Listrik PLN',
                'field_schema_json' => [
                    ['key' => 'nomor_pelanggan', 'label' => 'ID Pelanggan Listrik', 'type' => 'text', 'source' => 'utilitas_listrik', 'required' => true],
                    ['key' => 'bulan_tagihan', 'label' => 'Bulan Tagihan', 'type' => 'month', 'required' => true],
                ],
                'is_active' => true,
            ]);
            KategoriPenggunaan::create([
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $posOp->id,
                'jenis_pengeluaran' => 'SDM & Honor',
                'nama_kategori' => 'Honor Marbot & Petugas',
                'field_schema_json' => [
                    ['key' => 'nama_petugas', 'label' => 'Nama Marbot / Petugas', 'type' => 'text', 'source' => 'master_marbot', 'required' => true],
                    ['key' => 'bulan_periode', 'label' => 'Bulan Periode', 'type' => 'month', 'required' => true],
                ],
                'is_active' => true,
            ]);
            KategoriPenggunaan::create([
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $posZkt->id,
                'jenis_pengeluaran' => 'Penyaluran Zakat 8 Asnaf',
                'nama_kategori' => 'Penyaluran Zakat Fakir & Miskin',
                'field_schema_json' => [],
                'is_active' => true,
            ]);
            KategoriPenggunaan::create([
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $posSos->id,
                'jenis_pengeluaran' => 'Santunan Yatim & Sosial',
                'nama_kategori' => 'Santunan Pendidikan Anak Yatim',
                'field_schema_json' => [],
                'is_active' => true,
            ]);

            // 3. Program Masjid awal
            ProgramMasjid::create([
                'masjid_id' => $masjid->id,
                'kode_program' => 'makan_siang_gratis',
                'nama_program' => 'Makan Siang Gratis',
                'deskripsi' => 'Penyediaan makan siang gratis untuk jamaah & musafir',
                'is_active' => true,
            ]);

            // 4. Konfigurasi Display TV awal
            DisplayConfig::create([
                'masjid_id' => $masjid->id,
                'koreksi_hijriah' => 0,
                'durasi_iqomah_json' => ['subuh' => 12, 'dzuhur' => 10, 'ashar' => 10, 'maghrib' => 7, 'isya' => 10],
                'durasi_khusyuk_menit' => 12,
                'running_text' => 'Selamat datang di ' . $masjid->nama . ' · Mohon menonaktifkan nada dering HP selama berada di dalam masjid.',
                'live_mode_aktif' => false,
                'version_hash' => hash('sha256', 'init-' . $masjid->id),
            ]);

            // 5. Akun Admin Takmir Pertama
            User::create([
                'masjid_id' => $masjid->id,
                'name' => trim($validated['admin_name']),
                'email' => strtolower(trim($validated['admin_email'])),
                'no_hp' => $validated['no_telp'] ?? null,
                'role' => 'takmir',
                'is_active' => true,
                'password' => Hash::make($validated['admin_password']),
            ]);

            return $masjid;
        });

        return back()->with('success', 'Masjid baru "' . $newMasjid->nama . '" (' . $newMasjid->kode_masjid . ') berhasil dibuat lengkap dengan 4 Pos Dana, Display TV & akun Admin Takmir!');
    }

    public function switchActive(int $id): RedirectResponse
    {
        $target = Masjid::findOrFail($id);
        session(['active_masjid_id' => $target->id]);

        return redirect()->route('takmir.dashboard')
            ->with('success', 'Beralih ke pengelolaan masjid: ' . $target->nama . ' (' . $target->kode_masjid . ').');
    }
}
