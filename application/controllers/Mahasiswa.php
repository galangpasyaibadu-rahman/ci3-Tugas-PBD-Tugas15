<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $this->load->view('mahasiswa/index');
    }

    public function list_data()
    {
        $this->json_response(array(
            'data' => $this->Mahasiswa_model->get_all()
        ));
    }

    public function get_mahasiswa($id = NULL)
    {
        if (!ctype_digit((string) $id) || (int) $id < 1) {
            $this->json_response(array('error' => 'Data tidak ditemukan'), 404);
            return;
        }

        $mahasiswa = $this->Mahasiswa_model->get_by_id($id);
        if (!$mahasiswa) {
            $this->json_response(array('error' => 'Data tidak ditemukan'), 404);
            return;
        }

        $this->json_response($mahasiswa);
    }

    public function create()
    {
        $fields = $this->validated_fields();
        if ($fields === FALSE) {
            $this->json_response($this->error_response('Data tidak valid'));
            return;
        }

        $created = $this->Mahasiswa_model->create_data($fields);
        $this->json_response(array(
            'status' => (bool) $created,
            'pesan' => $created
                ? 'Data mahasiswa berhasil ditambahkan'
                : 'Data mahasiswa gagal ditambahkan',
            'csrfHash' => $this->security->get_csrf_hash()
        ));
    }

    public function update()
    {
        $id = $this->input->post('id');
        if (!is_string($id) || !ctype_digit(trim($id)) || (int) $id < 1) {
            $this->json_response($this->error_response('ID mahasiswa tidak valid'));
            return;
        }
        $id = trim($id);

        $fields = $this->validated_fields();
        if ($fields === FALSE) {
            $this->json_response($this->error_response('Data tidak valid'));
            return;
        }

        if (!$this->Mahasiswa_model->get_by_id($id)) {
            $this->json_response($this->error_response('Data mahasiswa tidak ditemukan'));
            return;
        }

        $updated = $this->Mahasiswa_model->update_data($id, $fields);
        $this->json_response(array(
            'status' => (bool) $updated,
            'pesan' => $updated
                ? 'Data mahasiswa berhasil diperbarui'
                : 'Data mahasiswa gagal diperbarui',
            'csrfHash' => $this->security->get_csrf_hash()
        ));
    }

    public function delete()
    {
        $id = $this->input->post('id');
        if (!is_string($id) || !ctype_digit(trim($id)) || (int) $id < 1) {
            $this->json_response($this->error_response('ID mahasiswa tidak valid'));
            return;
        }
        $id = trim($id);

        if (!$this->Mahasiswa_model->get_by_id($id)) {
            $this->json_response($this->error_response('Data mahasiswa tidak ditemukan'));
            return;
        }

        $deleted = $this->Mahasiswa_model->delete_data($id);
        $this->json_response(array(
            'status' => (bool) $deleted,
            'pesan' => $deleted
                ? 'Data mahasiswa berhasil dihapus'
                : 'Data mahasiswa gagal dihapus',
            'csrfHash' => $this->security->get_csrf_hash()
        ));
    }

    private function validated_fields()
    {
        $nim = $this->input->post('nim');
        $nama = $this->input->post('nama');
        $email = $this->input->post('email');

        if (!is_string($nim) || !is_string($nama) || !is_string($email)) {
            return FALSE;
        }

        $fields = array(
            'nim' => trim($nim),
            'nama' => trim($nama),
            'email' => trim($email)
        );
        $nimLength = function_exists('mb_strlen')
            ? mb_strlen($fields['nim'], 'UTF-8')
            : strlen($fields['nim']);
        $namaLength = function_exists('mb_strlen')
            ? mb_strlen($fields['nama'], 'UTF-8')
            : strlen($fields['nama']);
        $emailLength = function_exists('mb_strlen')
            ? mb_strlen($fields['email'], 'UTF-8')
            : strlen($fields['email']);

        if (
            $fields['nim'] === '' ||
            $nimLength > 20 ||
            $fields['nama'] === '' ||
            $namaLength > 100 ||
            $fields['email'] === '' ||
            $emailLength > 100 ||
            !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)
        ) {
            return FALSE;
        }

        return $fields;
    }

    private function error_response($message)
    {
        return array(
            'status' => FALSE,
            'pesan' => $message,
            'csrfHash' => $this->security->get_csrf_hash()
        );
    }

    private function json_response($data, $status_code = 200)
    {
        $this->output
            ->set_status_header($status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }
}
