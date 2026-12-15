<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Alumni_model');
    }

    public function index()
    {
        $data['judul'] = 'Dashboard Alumni';
        $data['total'] = $this->Alumni_model->total();

        $this->load->view('alumni/dashboard', $data);
    }

    public function daftar()
    {
        $keyword = $this->input->get('keyword', TRUE);

        $data['judul'] = 'Data Alumni';
        $data['alumni'] = $this->Alumni_model->get_all($keyword);
        $data['keyword'] = $keyword;

        $this->load->view('alumni/daftar', $data);
    }

    public function tambah()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_rules(
            'nama', 'Nama Alumni', 'required|trim'
        );
        $this->form_validation->set_rules(
            'tahun_masuk', 'Tahun Masuk', 'required|integer'
        );
        $this->form_validation->set_rules(
            'tahun_lulus', 'Tahun Lulus', 'required|integer'
        );
        $this->form_validation->set_rules(
            'pekerjaan', 'Pekerjaan', 'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {
            $data['judul'] = 'Tambah Alumni';
            $this->load->view('alumni/tambah', $data);
        } else {
            $masuk = (int) $this->input->post('tahun_masuk');
            $lulus = (int) $this->input->post('tahun_lulus');

            if ($lulus < $masuk || $masuk < 1901 ||
                $lulus > 2155) {
                $this->session->set_flashdata(
                    'error', 'Periksa kembali tahun masuk dan lulus.'
                );
                redirect('alumni/tambah');
                return;
            }

            $data = array(
                'nama' => $this->input->post('nama', TRUE),
                'tahun_masuk' => $masuk,
                'tahun_lulus' => $lulus,
                'pekerjaan' => $this->input->post('pekerjaan', TRUE)
            );

            $this->Alumni_model->insert($data);

            $this->session->set_flashdata(
                'success', 'Data alumni berhasil ditambahkan.'
            );
            redirect('alumni/daftar');
        }
    }

    public function edit($id)
    {
        $alumni = $this->Alumni_model->get_by_id($id);

        if (!$alumni) {
            show_404();
            return;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules(
            'nama', 'Nama Alumni', 'required|trim'
        );
        $this->form_validation->set_rules(
            'tahun_masuk', 'Tahun Masuk', 'required|integer'
        );
        $this->form_validation->set_rules(
            'tahun_lulus', 'Tahun Lulus', 'required|integer'
        );
        $this->form_validation->set_rules(
            'pekerjaan', 'Pekerjaan', 'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {
            $data['judul'] = 'Edit Alumni';
            $data['alumni'] = $alumni;
            $this->load->view('alumni/edit', $data);
        } else {
            $masuk = (int) $this->input->post('tahun_masuk');
            $lulus = (int) $this->input->post('tahun_lulus');

            if ($lulus < $masuk || $masuk < 1901 ||
                $lulus > 2155) {
                $this->session->set_flashdata(
                    'error', 'Periksa kembali tahun masuk dan lulus.'
                );
                redirect('alumni/edit/' . $id);
                return;
            }

            $data = array(
                'nama' => $this->input->post('nama', TRUE),
                'tahun_masuk' => $masuk,
                'tahun_lulus' => $lulus,
                'pekerjaan' => $this->input->post('pekerjaan', TRUE)
            );

            $this->Alumni_model->update($id, $data);

            $this->session->set_flashdata(
                'success', 'Data alumni berhasil diperbarui.'
            );
            redirect('alumni/daftar');
        }
    }

    public function hapus($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
        show_404();
        return;
    }
        $alumni = $this->Alumni_model->get_by_id($id);

        if (!$alumni) {
            show_404();
            return;
        }

        $this->Alumni_model->delete($id);

        $this->session->set_flashdata(
            'success', 'Data alumni berhasil dihapus.'
        );

        redirect('alumni/daftar');
    }
}