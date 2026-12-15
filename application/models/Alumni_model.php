<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni_model extends CI_Model {

    public function get_all($keyword = '')
    {
        if ($keyword != '') {
            $this->db->group_start();
            $this->db->like('nama', $keyword);
            $this->db->or_like('pekerjaan', $keyword);
            $this->db->group_end();
        }

        return $this->db->order_by('id', 'DESC')
                        ->get('alumni')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where(
            'alumni', array('id' => $id)
        )->row();
    }

    public function insert($data)
    {
        return $this->db->insert('alumni', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)
                        ->update('alumni', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('alumni', array('id' => $id));
    }

    public function total()
    {
        return $this->db->count_all('alumni');
    }
}