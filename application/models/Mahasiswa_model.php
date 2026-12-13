
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    private $table = 'mahasiswa';

    // Mengambil seluruh data mahasiswa
    public function get_all()
    {
        return $this->db
                    ->order_by('id', 'DESC')
                    ->get($this->table)
                    ->result();
    }

    // Menghitung seluruh mahasiswa
    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    // Menghitung mahasiswa berdasarkan status
    public function count_status($status)
    {
        return $this->db
                    ->where('status', $status)
                    ->count_all_results($this->table);
    }

    // Menambahkan mahasiswa
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }
}
