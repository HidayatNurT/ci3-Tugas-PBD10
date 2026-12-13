<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_mysqli_driver $db
 * @property CI_Loader $load
 * @property Mahasiswa_model $Mahasiswa_model
 */
class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $data['title'] = 'Dashboard';

        $data['active_menu'] = 'dashboard';

        // Mengambil statistik mahasiswa
        $data['total'] = $this->Mahasiswa_model->count_all();

        $data['aktif'] = $this->Mahasiswa_model
                              ->count_status('Aktif');

        $data['nonaktif'] = $this->Mahasiswa_model
                                  ->count_status('Nonaktif');

        // Memanggil halaman dashboard
        $this->load->view('dashboard/index', $data);
    }
}
