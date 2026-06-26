<?php

namespace Database\Seeders;

use App\Models\Indikator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IndikatorSeeder extends Seeder
{
    public function run()
    {
        $indikator = [
            // P1 = Dana Resiko Pinjaman / Kelalaian Pinjaman > 12 bln
            [
                'kode' => 'P1',
                'tujuan' => 'Dana perlindungan untuk mengukur kemampuan CU menyediakan dana cadangan untuk piutang lalai > 12 bulan',
                'deskripsi' => [
                    'pembilang' => 'Dana Resiko Pinjaman',
                    'penyebut' => 'Kelalaian Pinjaman > 12 Bulan',
                ],
                'formula' => [
                    'pembilang' => ['akun' => '521'], // Dana Cadangan Koperasi (contoh akun dana resiko)
                    'penyebut' => ['akun' => 'data_bulanan_2'],
                ],
                'target' => '100%',
            ],

            // P2 = Dana Resiko Pinjaman - Kelalaian Pinjaman > 12 bln / Kelalaian pinjaman < 12 bln
            [
                'kode' => 'P2',
                'tujuan' => 'Dana perlindungan untuk mengukur kemampuan CU menyediakan dana cadangan untuk piutang lalai 1 - 12 bulan',
                'deskripsi' => [
                    'pembilang' => 'Dana Resiko Pinjaman - Kelalaian Pinjaman > 12 Bulan',
                    'penyebut' => 'Kelalaian Pinjaman < 12 Bulan',
                ],
                'formula' => [
                    'pembilang' => [
                        'operator' => '-',
                        'nilai' => [
                            ['akun' => '521'], // Dana Cadangan Koperasi
                            ['akun' => 'data_bulanan_2'],
                        ],
                    ],
                    'penyebut' => ['akun' => 'data_bulanan_1'],
                ],
                'target' => '35%',
            ],

            // E1 = Saldo Pinjaman Beredar Bersih (Pinjaman Anggota - Kelalaian > 12 bln - Kelalaian < 12 bln) / Total aset
            [
                'kode' => 'E1',
                'tujuan' => 'Mengukur persentase total aset yang diinvestasikan dalam piutang (piutang bersih)',
                'deskripsi' => [
                    'pembilang' => 'Saldo Pinjaman Beredar Bersih',
                    'penyebut' => 'Total Aset',
                ],
                'formula' => [
                    'pembilang' => [
                        'operator' => '-',
                        'nilai' => [
                            ['akun' => '150'], // Pinjaman Anggota
                            ['akun' => 'data_bulanan_2'],
                            ['akun' => 'data_bulanan_1'],
                        ],
                    ],
                    'penyebut' => ['akun' => 'total_aset'],
                ],
                'target' => '70% - 80%',
            ],

            // E2 = Saldo Pinjaman Beredar / Total aset
            [
                'kode' => 'E2',
                'tujuan' => 'Mengukur persentase total aset yang diinvestasikan dalam piutang',
                'deskripsi' => [
                    'pembilang' => 'Saldo Pinjaman Beredar',
                    'penyebut' => 'Total Aset',
                ],
                'formula' => [
                    'pembilang' => ['akun' => '150'], // Pinjaman
                    'penyebut' => ['akun' => 'total_aset'],
                ],
                'target' => '70% - 80%',
            ],

            // E5 = Simpanan Non Saham (Simphari/ Tabungan Anggota + Jumlah Kewajiban Jangka Panjang) / Total aset
            [
                'kode' => 'E5',
                'tujuan' => 'Mengukur persentase total aset yang didanai dari simpanan non pokok dan wajib',
                'deskripsi' => [
                    'pembilang' => 'Simpanan Non Saham',
                    'penyebut' => 'Total Aset',
                ],
                'formula' => [
                    'pembilang' => [
                        'operator' => '+',
                        'nilai' => [
                            ['akun' => '400'], // Simphari / Tabungan Anggota
                            ['akun' => '410'], // Kewajiban Jangka Panjang
                        ],
                    ],
                    'penyebut' => ['akun' => 'total_aset'],
                ],
                'target' => '70% - 80%',
            ],

            // E6 = Pinjaman dari pihak luar / Total aset
            [
                'kode' => 'E6',
                'tujuan' => 'Mengukur persentase total aset yang didanai dari pihak ke-3',
                'deskripsi' => [
                    'pembilang' => 'Pinjaman dari Pihak Luar',
                    'penyebut' => 'Total Aset',
                ],
                'formula' => [
                    'pembilang' => ['akun' => '405'],
                    'penyebut' => ['akun' => 'total_aset'],
                ],
                'target' => '0% - 5%',
            ],

            // E7 = Total Simpanan Saham (Simpanan Pokok + Simpanan Wajib) / Total Aset
            [
                'kode' => 'E7',
                'tujuan' => 'Mengukur persentase total aset yang didanai dari simpanan pokok dan simpanan wajib',
                'deskripsi' => [
                    'pembilang' => 'Total Simpanan Saham',
                    'penyebut' => 'Total Aset',
                ],
                'formula' => [
                    'pembilang' => [
                        'operator' => '+',
                        'nilai' => [
                            ['akun' => '501'],
                            ['akun' => '502'],
                        ],
                    ],
                    'penyebut' => ['akun' => 'total_aset'],
                ],
                'target' => '<= 20%',
            ],

            // E9 = Modal Bersih Lembaga (Total Ekuitas - [Saham + Kelalaian >12 bln + 35% x Kelalaian <12 bln]) / Total Aset
            [
                'kode' => 'E9',
                'tujuan' => 'Mengukur ketersediaan dana dari modal lembaga setelah dikurangi total piutang lalai dan aset - aset bermasalah',
                'deskripsi' => [
                    'pembilang' => 'Modal Bersih Lembaga',
                    'penyebut' => 'Total Aset',
                ],
                'formula' => [
                    'pembilang' => [
                        'operator' => '-',
                        'nilai' => [
                            ['akun' => 'total_ekuitas'],
                            [
                                'operator' => '+',
                                'nilai' => [
                                    ['akun' => '530_66'],
                                    ['akun' => 'data_bulanan_2'],
                                    [
                                        'operator' => '*',
                                        'nilai' => [
                                            ['persen' => 0.35],
                                            ['akun' => 'data_bulanan_1'],
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'penyebut' => ['akun' => 'total_aset'],
                ],
                'target' => '>= 10%',
            ],

            // A1
            [
                'kode' => 'A1',
                'tujuan' => 'Mengukur persentase total kelalaian piutang terhadap total piutang',
                'deskripsi' => [
                    'pembilang' => "Total Kelalaian Pinjaman",
                    'penyebut' => 'Total Pinjaman Beredar',
                ],
                'formula' => [
                    "pembilang" => [
                        "operator" => "+",
                        "nilai" => [
                            ["akun" => "data_bulanan_2"],
                            ["akun" => "data_bulanan_1"]
                        ],
                    ],
                    "penyebut" => ["akun" => "150"]
                ],
                'target' => '<= 5%',
            ],

            // A2
            [
                'kode' => 'A2',
                'tujuan' => 'Mengukur persentase total aset tidak menghasilkan terhadap total aset',
                'deskripsi' => [
                    'pembilang' => "Total Aset Tidak Menghasilkan",
                    'penyebut' => 'Total Aset',
                ],
                'formula' => [
                    'pembilang' => [
                        'operator' => '-',
                        'nilai' => [
                            [
                                'operator' => '+',
                                'nilai' => [
                                    ['akun' => 'total_aset_tetap'],
                                    ['akun' => '200'],
                                    ['akun' => '100_1'],
                                ]
                            ],
                            ['akun' => 'data_bulanan_6'],
                        ]
                    ],
                    'penyebut' => [
                        'akun' => 'total_aset'
                    ],
                ],
                'target' => '<= 5%',
            ],

            // A3
            [
                'kode' => 'A3',
                'tujuan' => 'Mengukur persentase total aset tidak menghasilkan terhadap cadangan dan hutang tak berbiaya',
                'deskripsi' => [
                    'pembilang' => "Total Cadangan + Hutang Tak Berbiaya",
                    'penyebut' => 'Total Aset Tidak Menghasilkan',
                ],
                'formula' => [
                    'pembilang' => [
                        'operator' => '+',
                        'nilai' => [
                            ['akun' => '402'],
                            ['akun' => '401'],
                            ['akun' => '501'],
                            ['akun' => '530_66'],
                            ['akun' => '403'],
                            ['akun' => '510'],
                            ['akun' => '404_53'],
                            ['akun' => 'data_bulanan_7'],
                        ],
                    ],
                    'penyebut' => [
                        'operator' => '-',
                        'nilai' => [
                            [
                                'operator' => '+',
                                'nilai' => [
                                    ['akun' => 'total_aset_tetap'],
                                    ['akun' => '200'],
                                    ['akun' => '100_1'],
                                ],
                            ],
                            ['akun' => 'data_bulanan_6'],
                        ],
                    ],
                ],
                'target' => '>= 100%',
            ],

            // R5
            [
                'kode' => 'R5',
                'tujuan' => 'Mengukur persentase biaya bunga simpanan non saham terhadap saham non saham rata - rata',
                'deskripsi' => [
                    'pembilang' => 'Biaya Bunga Simpanan Non Saham',
                    'penyebut' => 'Saham Non Saham Rata - Rata',
                ],
                'formula' => [
                    'pembilang' => [
                        'akun' => 'data_bulanan_4',
                    ],
                    'penyebut' => [
                        'operator' => '/',
                        'nilai' => [
                            [
                                'operator' => '+',
                                'nilai' => [
                                    ['akun' => '410_56'],
                                    ['akun' => '404_55'],
                                    ['akun' => '510_62'],
                                    ['akun' => '404_53'],
                                    ['akun' => '403_51'],
                                    ['akun' => 'data_bulanan_8'],
                                    ['akun' => '410_56_lalu'],
                                    ['akun' => '404_55_lalu'],
                                    ['akun' => '510_62_lalu'],
                                    ['akun' => '404_53_lalu'],
                                    ['akun' => '403_51_lalu'],
                                    ['akun' => 'data_bulanan_8_lalu'],
                                ],
                            ],
                            ['persen' => 2],
                        ],
                    ],
                ],
                'target' => '> Inflasi',
            ],

            // R7
            [
                'kode' => 'R7',
                'tujuan' => 'Mengukur persentase pengembalian biaya atas simpanan pokok dan wajib',
                'deskripsi' => [
                    'pembilang' => 'Total BJS Simpanan Saham Anggota',
                    'penyebut' => 'Saham rata rata anggota',
                ],
                'formula' => [
                    "pembilang" => [
                        "operator" => "*",
                        "nilai" => [
                            ["akun" => "530_66"],
                            ["persen" => 0.15]
                        ]
                    ],
                    "penyebut" => [
                        "operator" => "/",
                        "nilai" => [
                            [
                                "operator" => "+",
                                "nilai" => [
                                    [
                                        "operator" => "+",
                                        "nilai" => [
                                            ["akun" => "501"],
                                            ["akun" => "502"]
                                        ]
                                    ],
                                    [
                                        "operator" => "+",
                                        "nilai" => [
                                            ["akun" => "501_lalu"],
                                            ["akun" => "502_lalu"]
                                        ]
                                    ]
                                ]
                            ],
                            ["persen" => 2]
                        ]
                    ]
                ],
                'target' => '> Harga pasar',
            ],

            // R9
            [
                'kode' => 'R9',
                'tujuan' => 'Mengukur persentase biaya operasional terhadap rata - rata total aset',
                'deskripsi' => [
                    'pembilang' => 'Total Biaya Operasional',
                    'penyebut' => 'Total Rata - Rata Aset',
                ],
                'formula' => [
                    "pembilang" => ["akun" => "data_bulanan_5"],
                    "penyebut" => [
                        "operator" => "/",
                        "nilai" => [
                            [
                                "operator" => "+",
                                "nilai" => [
                                    ["akun" => "total_aset"],
                                    ["akun" => "total_aset_lalu"]
                                ]
                            ],
                            ["persen" => 2]
                        ]
                    ]
                ],
                'target' => '<= 5%',
            ],

            // L1
            [
                'kode' => 'L1',
                'tujuan' => 'Mengukur persentase dana likuid untuk memenuhi permintaan penarikan tabungan anggota setelah membayar semua kewajiban < 30 hari',
                'deskripsi' => [
                    'pembilang' => 'Investasi Jangka Pendek + Aset Likuid - Kewajiban Jangka Pendek',
                    'penyebut' => 'Total Simpanan Non Saham',
                ],
                'formula' => [
                    "pembilang" => [
                        "operator" => "-",
                        "nilai" => [
                            ["akun" => "total_aset_lancar"],
                            ["akun" => "total_kewajiban_jangka_pendek"]
                        ]
                    ],
                    "penyebut" => [
                        "operator" => "+",
                        "nilai" => [
                            ["akun" => "400_37"],
                            ["akun" => "total_kewajiban_jangka_panjang"]
                        ]
                    ]
                ],
                'target' => '15% - 20%',
            ],

            // L3
            [
                'kode' => 'L3',
                'tujuan' => 'Mengukur persentase aset likuid tidak menghasilkan terhadap total aset',
                'deskripsi' => [
                    'pembilang' => 'Total Aset Likuid Tidak Menghasilkan',
                    'penyebut' => 'Total Aset',
                ],
                'formula' => [
                    "pembilang" => ["akun" => "100_1"],
                    "penyebut" => ["akun" => "total_aset"]
                ],
                'target' => '< 1%',
            ],

            // S10
            [
                'kode' => 'S10',
                'tujuan' => 'Mengukur persentase pertumbuhan anggota dari tahun ke tahun',
                'deskripsi' => [
                    'pembilang' => 'Anggota Tahun Ini - Anggota Tahun Lalu',
                    'penyebut' => 'Anggota Tahun Lalu',
                ],
                'formula' => [
                    "pembilang" => [
                        "operator" => "-",
                        "nilai" => [
                            ["akun" => "data_bulanan_3"],
                            ["akun" => "data_bulanan_3_lalu"]
                        ]
                    ],
                    "penyebut" => ["akun" => "data_bulanan_3_lalu"]
                ],
                'target' => '>= 35%',
            ],

            // S11
            [
                'kode' => 'S11',
                'tujuan' => 'Mengukur persentase pertumbuhan aset dari tahun ke tahun',
                'deskripsi' => [
                    'pembilang' => 'Aset Tahun Ini - Aset Tahun Lalu',
                    'penyebut' => 'Aset Tahun Lalu',
                ],
                'formula' => [
                    "pembilang" => [
                        "operator" => "-",
                        "nilai" => [
                            ["akun" => "total_aset"],
                            ["akun" => "total_aset_lalu"]
                        ]
                    ],
                    "penyebut" => ["akun" => "total_aset_lalu"]
                ],
                'target' => '> Inflasi  + 10%',
            ],
        ];

        foreach ($indikator as $item) {
            Indikator::updateOrCreate(
                ['kode' => $item['kode']],
                [
                    'tujuan'    => $item['tujuan'],
                    'deskripsi' => $item['deskripsi'],
                    'formula' => $item['formula'],
                    'target'  => $item['target']
                ]
            );
        }
    }
}
