<?php

namespace App\Controllers;

class Kendaraan extends BaseController
{
    
    public function index()
    {
        $db = \Config\Database::connect();

        $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_KendaraanAll]";
        $kendaraan = $db->query($sql);

        return view('Kendaraan/v_all', [           
            'dataKendaraan'=> $kendaraan->getResult(),
        ]);

    }

    public function view_detail()
    {
        $db = \Config\Database::connect();
        
        $noPolisi = $_POST['noPolisi'];

        $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_KendaraanDetail] @noPolisi ='$noPolisi'  ";
        $kendaraan = $db->query($sql);
        
        return view('Kendaraan/v_detail', [           
            'dataKendaraan'=> $kendaraan->getResult(),
            'noPolisi'=>$noPolisi,
        ]);

    }

    public function view_tambah()
    {
        $db = \Config\Database::connect();

        $sql = "SELECT [szCarrierId], [szName]
                FROM [INV_Carrier] where szStatus = 'ACT'";
        $car = $db->query($sql);

        $sql = "SELECT *
                FROM [GTE_VehicleType] order by tipeKendaraan";
        $type = $db->query($sql);

        return view('Kendaraan/v_tambah', [           
            'dataCarrier'=> $car->getResult(),
            'dataType'=>$type->getResult(),
        ]);

    }

    public function simpan()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        
        $noPolisi = $_POST['noPolisi'];
        $tipe = $_POST['type'];
        $carrier = $_POST['carrier'];
        $supir = $_POST['supir'];
        
        $q = $db->table('GTE_Vehicles')
                ->where('szNopol', $noPolisi)
                ->get()->getRow();
        if ($q) {
            $session = session();
            $session->setFlashdata('msg', 'No Polisi Sudah Ada');
            $session->setFlashdata('alert', 'danger');
            return redirect()->to(base_url('posAntrian'));
        } else {
            $q = $db->table('GTE_VehicleType')
                    ->where('id', $tipe)
                    ->get()->getResult();
            foreach ($q as $row) {
                $tpe = $row->tipeKendaraan;
            }

            // autonumber
            $sql = "SELECT MAX(szCarId) as id FROM GTE_Vehicles";
            $q = $db->query($sql);
            $id = 1;
            foreach ($q->getResult() as $row) {
                $noB = intval(substr($row->id, 2));
                $noB++;
                $carId = 'T-' . str_pad($noB, 4, '0', STR_PAD_LEFT);
            }

            $data = [
                'szCarId' => $carId,
                'szNopol' => $noPolisi,
                'szType' => $tpe,
                'idType' => $tipe,
            ];
            $db->table('GTE_Vehicles')->insert($data);
            $session = session();
            $session->setFlashdata('msg', 'Data Kendaraan Berhasil Disimpan');
            $session->setFlashdata('alert', 'success');
            return redirect()->to(base_url('posAntrian'));
        }

    }

}