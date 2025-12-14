<?php

use Restserver\Libraries\REST_Controller;
defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Barang extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model', 'barang');
        $this->methods['index_get']['limit'] = 2;
    }

    // GET
    public function index_get()
    {
        $id = $this->get('id');

        if ($id === null) {
            $barang = $this->barang->getBarang();
        } else {
            $barang = $this->barang->getBarang($id);
        }

        if ($barang) {
            $this->response([
                'status' => true,
                'data' => $barang
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'id barang tidak ditemukan'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }

    // DELETE
    public function index_delete()
    {
        $id = $this->delete('id');

        if ($id === null) {
            $this->response([
                'status' => false,
                'message' => 'masukkan id'
            ], REST_Controller::HTTP_BAD_REQUEST);
        } else {
            if ($this->barang->deleteBarang($id) > 0) {
                $this->response([
                    'status' => true,
                    'id' => $id,
                    'message' => 'data barang berhasil dihapus'
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'id barang tidak ditemukan'
                ], REST_Controller::HTTP_BAD_REQUEST);
            }
        }
    }

    // POST
    public function index_post()
    {
        $data = [
            'id' => $this->post('id', true),
            'nama' => $this->post('nama', true),
            'jenis' => $this->post('jenis', true),
            'harga' => $this->post('harga', true),
            'stok' => $this->post('stok', true)
        ];

        if ($this->barang->createBarang($data) > 0) {
            $this->response([
                'status' => true,
                'message' => 'barang baru berhasil ditambahkan'
            ], REST_Controller::HTTP_CREATED);
        } else {
            $this->response([
                'status' => false,
                'message' => 'gagal menambah data'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    // PUT
    public function index_put()
    {
        $id = $this->put('id', true);
        $data = [
            'nama' => $this->put('nama', true),
            'jenis' => $this->put('jenis', true),
            'harga' => $this->put('harga', true),
            'stok' => $this->put('stok', true)
        ];

        if ($this->barang->updateBarang($data, $id) > 0) {
            $this->response([
                'status' => true,
                'message' => 'data barang berhasil diperbarui'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'gagal update data'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }
}
