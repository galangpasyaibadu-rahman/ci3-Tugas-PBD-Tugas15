<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->select('id, nim, nama, email')
            ->order_by('id', 'DESC')
            ->get('mahasiswa')
            ->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('mahasiswa')
            ->row();
    }

    public function create_data($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    public function update_data($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('mahasiswa', $data);
    }

    public function delete_data($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete('mahasiswa');
    }
}
