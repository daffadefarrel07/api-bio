<?php
namespace App\Controllers;
use App\Models\MBiodata;
use CodeIgniter\RESTful\ResourceController;
class BiodataController extends ResourceController
{
    protected $format = 'json';
    public function index()
    {
        $model = new MBiodata();
        $biodata = $model->findAll();
        return $this->respond($biodata);
    }

    public function create()
    {
        $data = [
            'nama' => $this->request->getVar('nama'),
            'nis' => $this->request->getVar('nis'),
            'tempat_lahir' => $this->request->getVar('tempat_lahir'),
            'alamat' => $this->request->getVar('alamat'),
            'nomer' => $this->request->getVar('nomer'),
        ];
        $model = new MBiodata();
        $model->insert($data);
        $biodata = $model->find($model->getInsertID());
        return $this->respondCreated($biodata);
    }

    public function list()
    {
        $model = new MBiodata();
        $biodata = $model->findAll();
        return $this->respond($biodata);
    }

    public function detail($id)
    {
        $model = new MBiodata();
        $biodata = $model->find($id);
        if ($biodata != null) {
            return $this->respond($biodata);
        } else {
            return $this->fail("Data Tidak Ditemukan");
        }
    }

    public function ubah($id)
    {
        $data = [
            'nama' => $this->request->getVar('nama'),
            'nis' => $this->request->getVar('nis'),
            'tempat_lahir' => $this->request->getVar('tempat_lahir'),
            'alamat' => $this->request->getVar('alamat'),
            'nomer' => $this->request->getVar('nomer'),
        ];
        $model = new MBiodata();
        $model->update($id, $data);
        $biodata = $model->find($id);
        return $this->respond($biodata);
    }
    public function hapus($id)
    {
        $model = new MBiodata();
        $biodata = $model->delete($id);
        return $this->respondDeleted($biodata);
    }
}