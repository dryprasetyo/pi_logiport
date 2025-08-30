<?php

namespace App\Controllers;

class Bengkel extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $ses = session();
        $uId = $ses->get("user_id");

        $db->table('GTE_Buff_LogPos')->delete([
            'lokasi' => 12, // Bengkel
            'idUser' => $uId
        ]);
        
        $sql = "SELECT * FROM GTE_LogHistory
                WHERE (idStatus IN ('12') 
                    AND format(tanggalLog, 'yyyy-MM-dd') > format(DATEADD(day,-7,GETDATE()), 'yyyy-MM-dd'))
                OR (id in (SELECT idAntrian FROM GTE_LogHistory 
                            WHERE idStatus in (14, 15, 16) and logStatus = 0 
                            AND format(tanggalLog, 'yyyy-MM-dd') <= format(DATEADD(day,-7,GETDATE()), 'yyyy-MM-dd')))
                ORDER BY id DESC";
        $q = $db->query($sql)->getResult();
        foreach ($q as $row) {
            $datang = date("d M Y  H:i:s", strtotime($row->tanggalLog));
            $idAntrian = $row->id;
            $idTujuan = 12; // Bengkel

            // cari jam check in, mulai, selesai, keluar
            $q = $db->table('GTE_LogHistory')
                ->where('idStatus', 14) // 14 = Bengkel Check In
                ->where('idAntrian', $idAntrian)
                ->get()->getRow();
            if ($q) {
                $jamCheckIn = date("d M Y  H:i:s", strtotime($q->tanggalLog));
                $idTujuan = 14;
            } else {
                $jamCheckIn = '';
            }

            $q = $db->table('GTE_LogHistory')
                ->where('idStatus', 15) // 15 = Bengkel Mulai
                ->where('idAntrian', $idAntrian)
                ->get()->getRow();
            if ($q) {
                $jamMulai = date("d M Y  H:i:s", strtotime($q->tanggalLog));
                $idTujuan = 15;
            } else {
                $jamMulai = '';
            }

            $q = $db->table('GTE_LogHistory')
                ->where('idStatus', 16) // 16 = Bengkel Selesai
                ->where('idAntrian', $idAntrian)
                ->get()->getRow();
            if ($q) {
                $jamSelesai = date("d M Y  H:i:s", strtotime($q->tanggalLog));
                $idTujuan = 16;
            } else {
                $jamSelesai = '';
            }

            $q = $db->table('GTE_LogHistory')
                ->whereIn('idStatus', [9, 10, 11])
                ->where('idAntrian', $idAntrian)
                ->get()->getRow(); 
            if ($q) {
                $jamKeluar = date("d M Y  H:i:s", strtotime($q->tanggalLog));
                $idTujuan = $q->idStatus;
            } else {
                $jamKeluar = '';
            }

            $data= array(
                'idUser' => $uId,
                'idKendaraan' => $row->idKendaraan,
                'datang' => $datang,
                'checkIn' => $jamCheckIn,
                'start' => $jamMulai,
                'finish' => $jamSelesai,
                'checkOut' => $jamKeluar,
                'idTujuan' => $idTujuan,
                'lokasi' => 12, // Bengkel
                'idAntrian' => $idAntrian,
            );
            $db->table('GTE_Buff_LogPos')->insert($data);

        }
        
        $data = $db->table('GTE_Buff_LogPos')
                ->where('idUser', $uId)
                ->where('lokasi', 12) // Bengkel
                ->orderBy('datang', 'DESC')
                ->get()->getResult();
        $data = [
            'dtaBengkel' => $data,
        ];
        return view('Bengkel/v_Bengkel', $data);
    }

    public function view_dashboard()
    {
        $db = \Config\Database::connect();
        $ses = session();
        $uId = $ses->get("user_id");

        $db->table('GTE_Buff_LogPos')->delete([
            'lokasi' => 12, // Bengkel
            'idUser' => $uId
        ]);
        
        $sql = "SELECT * FROM GTE_LogHistory
                WHERE (idStatus IN ('12') 
                    AND format(tanggalLog, 'yyyy-MM-dd') > format(DATEADD(day,-7,GETDATE()), 'yyyy-MM-dd'))
                OR (id in (SELECT idAntrian FROM GTE_LogHistory 
                            WHERE idStatus in (14, 15, 16) and logStatus = 0 
                            AND format(tanggalLog, 'yyyy-MM-dd') <= format(DATEADD(day,-7,GETDATE()), 'yyyy-MM-dd')))
                ORDER BY id DESC";
        $q = $db->query($sql)->getResult();
        foreach ($q as $row) {
            $datang = date("d M Y  H:i:s", strtotime($row->tanggalLog));
            $idAntrian = $row->id;
            $idTujuan = 12; // Bengkel

            // cari jam check in, mulai, selesai, keluar
            $q = $db->table('GTE_LogHistory')
                ->where('idStatus', 14) // 14 = Bengkel Check In
                ->where('idAntrian', $idAntrian)
                ->get()->getRow();
            if ($q) {
                $jamCheckIn = date("d M Y  H:i:s", strtotime($q->tanggalLog));
                $idTujuan = 14;
            } else {
                $jamCheckIn = '';
            }

            $q = $db->table('GTE_LogHistory')
                ->where('idStatus', 15) // 15 = Bengkel Mulai
                ->where('idAntrian', $idAntrian)
                ->get()->getRow();
            if ($q) {
                $jamMulai = date("d M Y  H:i:s", strtotime($q->tanggalLog));
                $idTujuan = 15;
            } else {
                $jamMulai = '';
            }

            $q = $db->table('GTE_LogHistory')
                ->where('idStatus', 16) // 16 = Bengkel Selesai
                ->where('idAntrian', $idAntrian)
                ->get()->getRow();
            if ($q) {
                $jamSelesai = date("d M Y  H:i:s", strtotime($q->tanggalLog));
                $idTujuan = 16;
            } else {
                $jamSelesai = '';
            }

            $q = $db->table('GTE_LogHistory')
                ->whereIn('idStatus', [9, 10, 11])
                ->where('idAntrian', $idAntrian)
                ->get()->getRow(); 
            if ($q) {
                $jamKeluar = date("d M Y  H:i:s", strtotime($q->tanggalLog));
                $idTujuan = $q->idStatus;
            } else {
                $jamKeluar = '';
            }

            $data= array(
                'idUser' => $uId,
                'idKendaraan' => $row->idKendaraan,
                'datang' => $datang,
                'checkIn' => $jamCheckIn,
                'start' => $jamMulai,
                'finish' => $jamSelesai,
                'checkOut' => $jamKeluar,
                'idTujuan' => $idTujuan,
                'lokasi' => 12, // Bengkel
                'idAntrian' => $idAntrian,
            );
            $db->table('GTE_Buff_LogPos')->insert($data);

        }
        
        $data = $db->table('GTE_Buff_LogPos')
                ->where('idUser', $uId)
                ->where('lokasi', 12) // Bengkel
                ->orderBy('datang', 'DESC')
                ->get()->getResult();
        $data = [
            'dtaBengkel' => $data,
        ];

        return view('Bengkel/v_dashBengkel', $data);
    }

    public function view_detail()
    {
        $db = \Config\Database::connect();
        $idAntrian = $this->request->getPost('idAntrian');
        
        $q = $db->table('GTE_LogPerbaikan')
                ->where('idAntrian', $idAntrian)
                ->where('logStatus', 0)
                ->get()->getRow();

        
        
        if ($q) {
            return json_encode($q);
        } else {
            return json_encode(['error' => 'Data not found']);
        }
    }

    public function v_checkin_bengkel()
    {
        $db = \Config\Database::connect();
        $idAntrian = $this->request->getPost('idAntrian');
        
        $q = $db->table('GTE_LogHistory')
                ->select('idKendaraan, noPolisi, keterangan')
                ->where('id', $idAntrian)
                ->get()->getRow();
        if ($q) {
            $z = $db->table('GTE_Vehicles')
                ->select('szType')
                ->where('szCarId', $q->idKendaraan)
                ->get()->getRow();
            $jenis = $z ? $z->szType : '-';
            $data = [
                'idKendaraan' => $q->idKendaraan,
                'noPolisi' => $q->noPolisi,
                'jenis' => $jenis,
                'idAntrian' => $idAntrian,
                'keterangan' => $q->keterangan,
            ];
            return view('Bengkel/v_CheckIn', $data);
        } else {
            return redirect()->back()->with('error', 'Data not found');
        }
        
    }

    public function v_mulai()
    {
        $db = \Config\Database::connect();
        $idAntrian = $this->request->getPost('idAntrian');
        
        $q = $db->table('GTE_LogHistory')
                ->select('idKendaraan, noPolisi, keterangan')
                ->where('id', $idAntrian)
                ->get()->getRow();
        if ($q) {
            $z = $db->table('GTE_Vehicles')
                ->select('szType')
                ->where('szCarId', $q->idKendaraan)
                ->get()->getRow();
            $jenis = $z ? $z->szType : '-';

            $p = $db->table('GTE_LogPerbaikan')
                ->select('perbaikan')
                ->where('idAntrian', $idAntrian)
                ->get()->getRow();
            $perbaikan = $p ? $p->perbaikan : '';

            $data = [
                'idKendaraan' => $q->idKendaraan,
                'noPolisi' => $q->noPolisi,
                'jenis' => $jenis,
                'perbaikan' => $perbaikan,
                'idAntrian' => $idAntrian,
                'keterangan' => $q->keterangan,
            ];
            return view('Bengkel/v_Mulai', $data);
        } else {
            return redirect()->back()->with('error', 'Data not found');
        }
        
    }

    public function v_selesai()
    {
        $db = \Config\Database::connect();
        $idAntrian = $this->request->getPost('idAntrian');
        
        $q = $db->table('GTE_LogHistory')
                ->select('idKendaraan, noPolisi, keterangan')
                ->where('id', $idAntrian)
                ->get()->getRow();
        if ($q) {
            $z = $db->table('GTE_Vehicles')
                ->select('szType')
                ->where('szCarId', $q->idKendaraan)
                ->get()->getRow();
            $jenis = $z ? $z->szType : '-';

            $p = $db->table('GTE_LogPerbaikan')
                ->select('perbaikan')
                ->where('idAntrian', $idAntrian)
                ->get()->getRow();
            $perbaikan = $p ? $p->perbaikan : '';

            $data = [
                'idKendaraan' => $q->idKendaraan,
                'noPolisi' => $q->noPolisi,
                'jenis' => $jenis,
                'perbaikan' => $perbaikan,
                'idAntrian' => $idAntrian,
                'keterangan' => $q->keterangan,
            ];
            return view('Bengkel/v_Selesai', $data);
        } else {
            return redirect()->back()->with('error', 'Data not found');
        }

    }

    public function v_update_bkb()
    {
        $db = \Config\Database::connect();
        $idAntrian = $this->request->getPost('idAntrian');
        
        $q = $db->table('GTE_LogHistory')
                ->select('idKendaraan, noPolisi')
                ->where('id', $idAntrian)
                ->get()->getRow();
        if ($q) {
            $z = $db->table('GTE_Vehicles')
                ->select('szType')
                ->where('szCarId', $q->idKendaraan)
                ->get()->getRow();
            $jenis = $z ? $z->szType : '-';

            $p = $db->table('GTE_LogPerbaikan')
                ->select('perbaikan')
                ->where('idAntrian', $idAntrian)
                ->get()->getRow();
            $perbaikan = $p ? $p->perbaikan : '';

            $sql = "SELECT * from ISBENGKEL.dbo.INV_StockOutDist
                    where szNopol = '$q->noPolisi' order by szDtTrnOut desc";
            $r = $db->query($sql);
            $dataBKB = $r ? $r->getResult() : [];

            $data = [
                'idKendaraan' => $q->idKendaraan,
                'noPolisi' => $q->noPolisi,
                'jenis' => $jenis,
                'idAntrian' => $idAntrian,
                'dataBKB' => $dataBKB,
                'perbaikan' => $perbaikan,
            ];
            return view('Bengkel/v_UpdateBKB', $data);
        } else {
            return redirect()->back()->with('error', 'Data not found');
        }
        
    }

    public function s_checkin_bengkel()
    {
        $db = \Config\Database::connect();
        date_default_timezone_set('Asia/Jakarta');

        $idAntrian = $this->request->getPost('idAntrian');
        $jenis = $this->request->getPost('perbaikan');
        $tempat = $this->request->getPost('tempatPerbaikan');
        $estHari = $this->request->getPost('estimasiHari');
        $estJam = $this->request->getPost('estimasiJam');
        $ket = $this->request->getPost('ket');
        
        
        if ($estHari > 0) {
            $estJam = ($estHari * 24) + $estJam; // convert days to hours
        } 
        
        $data = array(
            'idAntrian' => $idAntrian,
            'perbaikan' => $jenis,
            'tempatPerbaikan' => $tempat,
            'estimasi' => $estJam,
            
        );
        $db->table('GTE_LogPerbaikan')->insert($data);

        // Update log history for check-in
        $logData = [
            'idAntrian' => $idAntrian,
            'idKendaraan' => $this->request->getPost('idKendaraan'),
            'noPolisi' => $this->request->getPost('noPolisi'),
            'idStatus' => 14, // Bengkel Check In
            'tanggalLog' => date('Y-m-d H:i:s'),
            'tanggalInput' => date('Y-m-d H:i:s'),
            'userInput' => session()->get('user_id'),
            'logStatus' => 0, // 0 = belum selesai
            'idAntrian' => $idAntrian,
            'keterangan' => $ket,
        ];
        $db->table('GTE_LogHistory')->insert($logData);

        // Update the status of the vehicle
        $db->table('GTE_LogHistory')
            ->where('id', $idAntrian)
            ->update(['logStatus' => 1]); // Bengkel Check In
        
            
        return redirect()->to(base_url('bengkel'))->with('success', 'Check-in successful');
    }

    public function s_mulai()
    {
        $db = \Config\Database::connect();
        date_default_timezone_set('Asia/Jakarta');

        $idAntrian = $this->request->getPost('idAntrian');
        $jenis = $this->request->getPost('perbaikan');
        $ket = $this->request->getPost('ket');

        // Update log history for mulai
        $logData = [
            'idAntrian' => $idAntrian,
            'idKendaraan' => $this->request->getPost('idKendaraan'),
            'noPolisi' => $this->request->getPost('noPolisi'),
            'idStatus' => 15, // Bengkel Mulai
            'tanggalLog' => date('Y-m-d H:i:s'),
            'tanggalInput' => date('Y-m-d H:i:s'),
            'userInput' => session()->get('user_id'),
            'logStatus' => 0, // 0 = belum selesai
            'idAntrian' => $idAntrian,
            'keterangan' => $ket,
        ];
        $db->table('GTE_LogHistory')->insert($logData);

        // Update the status of the vehicle
        $db->table('GTE_LogHistory')
            ->where('idAntrian', $idAntrian)
            ->where('idStatus', 14) // Pastikan status sebelumnya adalah Check In
            ->update(['logStatus' => 1]); // Bengkel Check In
        
        $db->table('GTE_LogPerbaikan')
            ->where('idAntrian', $idAntrian)
            ->update(['perbaikan' => $jenis]);
            
        return redirect()->to(base_url('bengkel'))->with('success', 'Mulai perbaikan successful');
    }

    public function s_selesai()
    {
        $db = \Config\Database::connect();
        date_default_timezone_set('Asia/Jakarta');

        $idAntrian = $this->request->getPost('idAntrian');
        $jenis = $this->request->getPost('perbaikan');
        $ket = $this->request->getPost('ket');
        
        // Update log history for selesai
        $logData = [
            'idAntrian' => $idAntrian,
            'idKendaraan' => $this->request->getPost('idKendaraan'),
            'noPolisi' => $this->request->getPost('noPolisi'),
            'idStatus' => 16, // Bengkel Selesai
            'tanggalLog' => date('Y-m-d H:i:s'),
            'tanggalInput' => date('Y-m-d H:i:s'),
            'userInput' => session()->get('user_id'),
            'logStatus' => 1, // 1 = selesai
            'idAntrian' => $idAntrian,
            'keterangan' => $ket,
        ];
        $db->table('GTE_LogHistory')->insert($logData);

        // Update the status of the vehicle
        $db->table('GTE_LogHistory')
            ->where('idAntrian', $idAntrian)
            ->where('idStatus', 15) // Pastikan status sebelumnya adalah Mulai
            ->update(['logStatus' => 1]); // Bengkel Mulai
        
        $db->table('GTE_LogPerbaikan')
            ->where('idAntrian', $idAntrian)
            ->update(['perbaikan' => $jenis]);

        return redirect()->to(base_url('bengkel'))->with('success', 'Selesai perbaikan successful');
    }

    public function s_update_bkb()
    {
        $db = \Config\Database::connect();
        $idAntrian = $this->request->getPost('idAntrian');
        $noBKB = $this->request->getPost('noBKB');
        
        // Update log history for update BKB
        $db->table('GTE_LogPerbaikan')
            ->where('idAntrian', $idAntrian)
            ->update(['noBkb' => $noBKB]);

        
        return redirect()->to(base_url('bengkel'))->with('success', 'Update BKB successful');
    }
}