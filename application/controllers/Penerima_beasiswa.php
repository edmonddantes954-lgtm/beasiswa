<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penerima_beasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('penerima_beasiswa_model');
    }

    public function index()
    {
        $data['title'] = 'Penerima Beasiswa';
        $data['penerima'] = $this->penerima_beasiswa_model->get_data()->result();
        $data['mahasiswa'] = $this->penerima_beasiswa_model->get_mahasiswa();
        $data['beasiswa'] = $this->penerima_beasiswa_model->get_beasiswa();
        $data['semester'] = $this->penerima_beasiswa_model->get_semester();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('penerima_beasiswa', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Penerima Beasiswa';
        $data['mahasiswa'] = $this->penerima_beasiswa_model->get_mahasiswa();
        $data['beasiswa'] = $this->penerima_beasiswa_model->get_beasiswa();
        $data['semester'] = $this->penerima_beasiswa_model->get_semester();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tambah_penerima_beasiswa', $data);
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
                'id_beasiswa' => $this->input->post('id_beasiswa'),
                'id_semester' => $this->input->post('id_semester')
            );

            $this->penerima_beasiswa_model->insert_data($data);

            $this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show">Data berhasil ditambahkan!</div>');
            redirect('penerima_beasiswa');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('nim', 'NIM Mahasiswa', 'required');
        $this->form_validation->set_rules('id_beasiswa', 'Beasiswa', 'required');
        $this->form_validation->set_rules('id_semester', 'Semester', 'required');

        if($this->form_validation->run() == FALSE) {
            $data['title'] = 'Penerima Beasiswa';
            $data['penerima'] = $this->penerima_beasiswa_model->get_data()->result();
            $data['mahasiswa'] = $this->penerima_beasiswa_model->get_mahasiswa();
            $data['beasiswa'] = $this->penerima_beasiswa_model->get_beasiswa();
            $data['semester'] = $this->penerima_beasiswa_model->get_semester();

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('penerima_beasiswa', $data);
            $this->load->view('templates/footer');
        } else {
            $data = array(
                'nim' => $this->input->post('nim'),
                'id_beasiswa' => $this->input->post('id_beasiswa'),
                'id_semester' => $this->input->post('id_semester')
            );

            $where = array('id_penerima' => $id);

            $this->penerima_beasiswa_model->update_data($where, $data);

            $this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show">Data berhasil diubah!</div>');
            redirect('penerima_beasiswa');
        }
    }

    public function delete($id)
    {
        $where = array('id_penerima' => $id);

        $this->penerima_beasiswa_model->delete($where);

        $this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show">Data berhasil dihapus!</div>');
        redirect('penerima_beasiswa');
    }

    public function _rules()
    {
        $this->form_validation->set_rules('nim', 'NIM Mahasiswa', 'required');
        $this->form_validation->set_rules('id_beasiswa', 'Beasiswa', 'required');
        $this->form_validation->set_rules('id_semester', 'Semester', 'required');
    }
}
