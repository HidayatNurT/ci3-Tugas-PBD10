<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB $db
 */
class Testdb extends CI_Controller {

    public function index()
    {
        $this->load->database();

        if ($this->db->conn_id) {
            echo "KONEKSI DATABASE BERHASIL!";

            $query = $this->db->get('mahasiswa');

            echo "<br>";
            echo "Jumlah data mahasiswa: ";
            echo $query->num_rows();
        } else {
            echo "KONEKSI DATABASE GAGAL!";
        }
    }
}
