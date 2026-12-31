<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KategoriModel extends CI_Model
{
    private $table = 'kategori';

    public function get_all_with_count()
    {
        return $this->db
            ->select('k.*, COUNT(p.produk_id) AS jumlah_produk')
            ->from($this->table . ' k')
            ->join('produk p', 'p.kategori_id = k.kategori_id', 'left')
            ->group_by('k.kategori_id')
            ->order_by('k.kategori_id', 'ASC')
            ->get()
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->where('kategori_id', $id)
            ->get($this->table)
            ->row();
    }

    public function count_produk($id)
    {
        return $this->db
            ->where('kategori_id', $id)
            ->count_all_results('produk');
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('kategori_id', $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('kategori_id', $id)
            ->delete($this->table);
    }
}