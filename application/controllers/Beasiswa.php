<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('beasiswa_model');
    }

    public function index()
    {
        $data['title'] = 'Beasiswa';
        $data['beasiswa'] = $this->beasiswa_model->get_data('beasiswa')->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('beasiswa', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Beasiswa';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tambah_beasiswa');
        $this->load->view('templates/footer');
    }

    public function tambah_aksi()
    {
        $this->_rules();

        if($this->form_validation->run() == FALSE) {
            $this->tambah();
        } else {
            $data = array(
                'nama_beasiswa' => $this->input->post('nama_beasiswa'),
                'sumber_dana' => $this->input->post('sumber_dana'),
                'jenis_potongan' => $this->input->post('jenis_potongan')
            );

            $this->beasiswa_model->insert_data($data, 'beasiswa');

            $this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show">Data berhasil ditambahkan!</div>');
            redirect('beasiswa');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('nama_beasiswa', 'Nama Beasiswa', 'required');
        $this->form_validation->set_rules('jenis_potongan', 'Jenis Potongan', 'required');

        if($this->form_validation->run() == FALSE) {
            $this->index();
        } else {
            $data = array(
                'nama_beasiswa' => $this->input->post('nama_beasiswa'),
                'sumber_dana' => $this->input->post('sumber_dana'),
                'jenis_potongan' => $this->input->post('jenis_potongan')
            );

            $where = array('id_beasiswa' => $id);

            $this->beasiswa_model->update_data($where, $data, 'beasiswa');

            $this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show">Data berhasil diubah!</div>');
            redirect('beasiswa');
        }
    }

    public function delete($id)
    {
        $where = array('id_beasiswa' => $id);

        $this->beasiswa_model->delete($where, 'beasiswa');

        $this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show">Data berhasil dihapus!</div>');
        redirect('beasiswa');
    }

    public function _rules()
    {
        $this->form_validation->set_rules('nama_beasiswa', 'Nama Beasiswa', 'required');
        $this->form_validation->set_rules('jenis_potongan', 'Jenis Potongan', 'required');
    }
}
