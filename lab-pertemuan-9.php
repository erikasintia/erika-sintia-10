<?php
// LAB 10 — Dari class diagram ke kode (agregasi)
// Diagram: Kelas "1" ◇—— "0..*" Siswa
// Spesifikasi:
//  - Siswa(string $nis, string $nama), getNama(): string
//  - Kelas(string $nama): tambahSiswa(Siswa $s): void, jumlahSiswa(): int, daftarNama(): array
// Kirim juga tautan file diagram (.png/.drawio) kelompok di kolom tautan.

class Siswa
{
    private string $nis;
    private string $nama;

    public function __construct(string $nis, string $nama)
    {
        $this->nis = $nis;
        $this->nama = $nama;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

class Kelas
{
    private string $nama;
    private array $daftarSiswa = []; 

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    
    public function getNamaKelas(): string 
    {
        return $this->nama;
    }

    public function tambahSiswa(Siswa $s): void
    {
        $this->daftarSiswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }

    public function daftarNama(): array
    {
        $namaSiswa = [];
        foreach ($this->daftarSiswa as $siswa) {
            $namaSiswa[] = $siswa->getNama();
        }
        return $namaSiswa;
    }
}



$siswa1 = new Siswa("1001", "Andi");
$siswa2 = new Siswa("1002", "Budi");

$kelas10 = new Kelas("Kelas 10A");

$kelas10->tambahSiswa($siswa1);
$kelas10->tambahSiswa($siswa2);


echo "Jumlah siswa di " . $kelas10->getNamaKelas() . " : " . $kelas10->jumlahSiswa() . "\n";

print_r($kelas10->daftarNama());