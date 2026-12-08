<?php
class Wisata {
    private PDO $db;
    public function __construct() { $this->db = Database::conn(); }

    public function all(string $q = '', string $kat = ''): array {
        $sql = "SELECT * FROM wisata WHERE (nama LIKE :q OR kecamatan LIKE :q)";
        $p = [':q' => "%$q%"];
        if ($kat !== '') { $sql .= " AND kategori = :k"; $p[':k'] = $kat; }
        $st = $this->db->prepare($sql . " ORDER BY nama");
        $st->execute($p);
        return $st->fetchAll();
    }
    public function find(int $id): ?array {
        $st = $this->db->prepare("SELECT * FROM wisata WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
    private function fields(array $d): array {
        return [$d['nama'], $d['kategori'], $d['kecamatan'], $d['deskripsi'], $d['tiket'], $d['jam_buka'], $d['maps_url'], $d['gambar']];
    }
    public function create(array $d): void {
        $this->db->prepare("INSERT INTO wisata (nama,kategori,kecamatan,deskripsi,tiket,jam_buka,maps_url,gambar) VALUES (?,?,?,?,?,?,?,?)")
            ->execute($this->fields($d));
    }
    public function update(int $id, array $d): void {
        $this->db->prepare("UPDATE wisata SET nama=?,kategori=?,kecamatan=?,deskripsi=?,tiket=?,jam_buka=?,maps_url=?,gambar=? WHERE id=?")
            ->execute([...$this->fields($d), $id]);
    }
    public function delete(int $id): void {
        $this->db->prepare("DELETE FROM wisata WHERE id = ?")->execute([$id]);
    }
}
