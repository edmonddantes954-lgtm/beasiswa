<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Penerima_beasiswa_model extends CI_Model {

    public function get_data()
    {
        $this->db->select('pb.id_penerima, pb.nim, m.nama, b.nama_beasiswa, s.nama_semester, pb.id_beasiswa, pb.id_semester');
        $this->db->from('penerima_beasiswa pb');
        $this->db->join('mahasiswa m', 'pb.nim = m.nim', 'left');
        $this->db->join('beasiswa b', 'pb.id_beasiswa = b.id_beasiswa', 'left');
        $this->db->join('semester s', 'pb.id_semester = s.id_semester', 'left');
        return $this->db->get();
    }

    public function insert_data($data)
    {
        $this->db->insert('penerima_beasiswa', $data);
    }

    public function update_data($where, $data)
    {
        $this->db->where($where);
        $this->db->update('penerima_beasiswa', $data);
    }

    public function delete($where)
    {
        $this->db->where($where);
        $this->db->delete('penerima_beasiswa');
    }

    public function get_mahasiswa()
    {
        return $this->db->get('mahasiswa')->result();
    }

    public function get_beasiswa()
    {
        return $this->db->get('beasiswa')->result();
    }

    public function get_semester()
    {
        return $this->db->get('semester')->result();
    }
}
