<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('mahasiswa_model');
    }

    public function index()
    {
        $data['title'] = 'Mahasiswa';
        $data['mahasiswa'] = $this->mahasiswa_model->get_data('mahasiswa')->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('mahasiswa', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Mahasiswa';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tambah_mahasiswa');
        $this->load->view('templates/footer');
    }

    public function tambah_aksi()
    {
        $this->_rules();

        if($this->form_validation->run() == FALSE) {
            $this->tambah();
        } else {
            $data = array(
                'nim' => $this->input->post('nim'),
                'nama' => $this->input->post('nama'),
                'prodi' => $this->input->post('prodi'),
                'angkatan' => $this->input->post('angkatan'),
                'status_mahasiswa' => $this->input->post('status_mahasiswa')
            );

            $this->mahasiswa_model->insert_data($data, 'mahasiswa');

            $this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show">Data berhasil ditambahkan!</div>');
            redirect('mahasiswa');
        }
    }

    public function edit($nim)
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required');
        $this->form_validation->set_rules('angkatan', 'Angkatan', 'required');
        $this->form_validation->set_rules('status_mahasiswa', 'Status Mahasiswa', 'required');

        if($this->form_validation->run() == FALSE) {
            $this->index();
        } else {
            $data = array(
                'nama' => $this->input->post('nama'),
                'prodi' => $this->input->post('prodi'),
                'angkatan' => $this->input->post('angkatan'),
                'status_mahasiswa' => $this->input->post('status_mahasiswa')
            );

            $where = array('nim' => $nim);

            $this->mahasiswa_model->update_data($where, $data, 'mahasiswa');

            $this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show">Data berhasil diubah!</div>');
            redirect('mahasiswa');
        }
    }

    public function delete($nim)
    {
        $where = array('nim' => $nim);

        $this->mahasiswa_model->delete($where, 'mahasiswa');

        $this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show">Data berhasil dihapus!</div>');
        redirect('mahasiswa');
    }

    public function _rules()
    {
        $this->form_validation->set_rules('nim', 'NIM', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required');
        $this->form_validation->set_rules('angkatan', 'Angkatan', 'required');
        $this->form_validation->set_rules('status_mahasiswa', 'Status Mahasiswa', 'required');
    }
}
