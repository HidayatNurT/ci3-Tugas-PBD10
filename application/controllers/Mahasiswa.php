
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_mysqli_driver $db
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property Mahasiswa_model $Mahasiswa_model
 */
class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Data Mahasiswa';

        $data['active_menu'] = 'mahasiswa';

        // Mengambil data mahasiswa
        $data['mahasiswa'] =
            $this->Mahasiswa_model->get_all();

        // Menampilkan halaman
        $this->load->view('mahasiswa/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Mahasiswa';
        $data['active_menu'] = 'tambah';

        $this->form_validation->set_rules('npm', 'NPM', 'required|trim|is_unique[mahasiswa.npm]');
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[Aktif,Nonaktif]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('mahasiswa/tambah', $data);
            return;
        }

        $data = array(
            'npm'    => $this->input->post('npm', TRUE),
            'nama'   => $this->input->post('nama', TRUE),
            'prodi'  => $this->input->post('prodi', TRUE),
            'status' => $this->input->post('status', TRUE)
        );

        if (! $this->Mahasiswa_model->insert($data)) {
            $this->session->set_flashdata('error', 'Data mahasiswa gagal ditambahkan.');
            redirect('mahasiswa/tambah');
        }

        $this->session->set_flashdata('success', 'Data mahasiswa berhasil ditambahkan.');
        redirect('mahasiswa');
    }
}
