<?php
echo "Versi OOP";

class Buku
{
     // Properti
    private string $judul;
    private string $penulis;
    private int $tahun;

    // Constructor menerima 3 parameter
    public function __construct(
        string $judul,
        string $penulis,
        int $tahun
    ) {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    // Method info()
    public function info(): string
    {
        return "Judul  : " . $this->judul . "\n" .
               "Penulis: " . $this->penulis . "\n" .
               "Tahun terbit: " . $this->tahun;
    }
}
// Membuat 3 objek Buku
$buku1 = new Buku(
    "Laskar Pelangi",
    "Andrea Hirata",
    2005
);

$buku2 = new Buku(
    "Bumi",
    "Tere Liye",
    2014
);

$buku3 = new Buku(
    "Negeri 5 Menara",
    "Ahmad Fuadi",
    2009
);

// Menampilkan informasi setiap buku
echo $buku1->info() . "\n";
echo "-----------------------------\n";

echo $buku2->info() . "\n";
echo "-----------------------------\n";

echo $buku3->info() . "\n";
echo "-----------------------------\n";


// ==========================================
// 1. VERSI PROSEDURAL
// ==========================================

echo "===== PROGRAM DATA BUKU (PROSEDURAL) =====\n\n";

// Data 3 buku
$buku = [
    [
        'judul' => 'Laskar Pelangi',
        'penulis' => 'Andrea Hirata',
        'tahun' => 2005
    ],
    [
        'judul' => 'Bumi',
        'penulis' => 'Tere Liye',
        'tahun' => 2014
    ],
    [
        'judul' => 'Negeri 5 Menara',
        'penulis' => 'Ahmad Fuadi',
        'tahun' => 2009
    ]
];

// Menampilkan data buku
foreach ($buku as $b) {
    echo "Judul  : " . $b['judul'] . "\n";
    echo "Penulis: " . $b['penulis'] . "\n";
    echo "Tahun  : " . $b['tahun'] . "\n";
    echo "-----------------------------\n";
}
?>
