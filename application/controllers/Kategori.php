<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Proteksi login (L4)
        if ( ! $this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model('KategoriModel');
    }

    public function index()
    {
        $data = array(
            'title'    => 'Daftar Kategori',
            'active'   => 'kategori',
            'kategori' => $this->KategoriModel->get_all_with_count(),
        );

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/index', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        if ($this->input->method() === 'post') {
            $this->_set_rules();

            if ($this->form_validation->run() === TRUE) {
                $this->KategoriModel->insert(array(
                    'kategori_name'       => $this->input->post('kategori_name', TRUE),
                    'kategori_keterangan' => $this->input->post('kategori_keterangan', TRUE),
                ));
                $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
                redirect('kategori');
            }
        }

        $data = array(
            'title'  => 'Tambah Kategori',
            'active' => 'kategori',
            'mode'   => 'create',
            'item'   => NULL,
        );

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/form', $data);
        $this->load->view('layout/footer');
    }

    public function edit($id = NULL)
    {
        $item = $this->KategoriModel->get_by_id($id);
        if ( ! $item) {
            show_404();
        }

        if ($this->input->method() === 'post') {
            $nama_baru = trim((string) $this->input->post('kategori_name', TRUE));
            $cek_unik  = ($nama_baru !== $item->kategori_name);
            $this->_set_rules($cek_unik);

            if ($this->form_validation->run() === TRUE) {
                $this->KategoriModel->update($id, array(
                    'kategori_name'       => $nama_baru,
                    'kategori_keterangan' => $this->input->post('kategori_keterangan', TRUE),
                ));
                $this->session->set_flashdata('success', 'Kategori berhasil diperbarui.');
                redirect('kategori');
            }
        }

        $data = array(
            'title'  => 'Ubah Kategori',
            'active' => 'kategori',
            'mode'   => 'edit',
            'item'   => $item,
        );

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/form', $data);
        $this->load->view('layout/footer');
    }

    public function delete($id = NULL)
    {
        // Wajib POST, akses GET langsung menghasilkan 404 (K5)
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $item = $this->KategoriModel->get_by_id($id);
        if ( ! $item) {
            show_404();
        }

        $jumlah = $this->KategoriModel->count_produk($id);
        if ($jumlah > 0) {
            $this->session->set_flashdata('error', "Kategori masih dipakai {$jumlah} produk.");
            redirect('kategori');
        }

        $this->KategoriModel->delete($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('kategori');
    }

    private function _set_rules($cek_unik = TRUE)
    {
        val_message_id();
        $rule_nama = 'required|trim|min_length[3]|max_length[50]';
        if ($cek_unik) {
            $rule_nama .= '|is_unique[kategori.kategori_name]';
        }
        $this->form_validation->set_rules('kategori_name', 'Nama Kategori', $rule_nama);
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'trim|max_length[255]');
    }
}