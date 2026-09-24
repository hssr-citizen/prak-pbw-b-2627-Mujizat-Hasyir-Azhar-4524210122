<?php
interface identitas
{public function ringkasan(): string;
}

class mahasiswa implements identitas
{
    private string $nim;
    private string $nama;
    protected float $ipk;
    public function __construct(string $nim, string $nama, float $ipk)

    {
     $this->nim = $nim;
     $this->nama = $nama;
     $this->setIpk($ipk);
    }
    public function setIpk(float $ipk): void
    {if ($ipk < 0 || $ipk > 4){
        throw new InvalidArgumentException('ipk harus 0 sampai 4.');
    }
    $this ->ipk = $ipk;
    }
    public function getipk(): float
    {
        return $this->ipk;
    }
    public function ringkasan(): string
    {
        return $this->nim . '-' . $this->nama . ' - IPK: ' . $this->ipk;
    }

}
$mhs = new mahasiswa('4524210122', 'mujizat hasyir azhar', 3.99);
echo $mhs->ringkasan();