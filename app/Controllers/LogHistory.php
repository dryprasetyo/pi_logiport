<?php

namespace App\Controllers;
use App\Models\LogHistoryModel;


class LogHistory extends BaseController
{
    
    public function index()
    {
        $logM = new LogHistoryModel();
        try {
            $db = \Config\Database::connect();
            $ses = session();
            $role = $ses->get("role");

            if ($db->connect()) {
                if ($role == 'POS1') {
                    $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('1', '7') and logStatus = '0' and tanggalLog >= DATEADD(day,-2,GETDATE()) ORDER BY tanggalLog ";
                } else {
                    $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('2', '8', '12') and logStatus = '0' and tanggalLog >= DATEADD(day,-2,GETDATE()) ORDER BY tanggalLog ";
                }
                //$sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('1','2', '7') and logStatus = '0' and tanggalLog >= DATEADD(day,-2,GETDATE()) ORDER BY tanggalLog ";
                $logs = $db->query($sql);
                $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_VehicleAll]";
                $kendaraan = $db->query($sql);
                
                if ($role == 'POS1'){
                    $st = '1';
                    $route = 'pos1';
                }else{
                    $st = '2';
                    $route = 'pos2';
                }

            }else{
                $msg = "Gagal";
            }
            
            return view('LogHistory/v_antrian', [           
                'dataKendaraan'=> $kendaraan->getResult(),
                'data'=> $logs->getResult(),
                'route'=>$route,
                'st'=>$st
            ]);

        } catch (\Exception $e) {
            die('Koneksi database gagal: ' . $e->getMessage());
        }
        
    }

    public function view_dashboard()
    {
        $db = \Config\Database::connect();
        $ses = session();
		$user = $ses->get("user_id");
        
        $dp1 = array();
        $dp2 = array();
        
        if ($db->connect()) {

            //$sql = "SELECT [tipe], count(idKendaraan) as jml
            //        FROM [dbo].[GTE_V_Parkir]
            //        group by tipe";

            $sql = "SELECT keterangan,
	                (SELECT count(id) as jml from [dbo].[GTE_LogHistory] 
	                where idStatus = x.id and logStatus = '0' and tanggalLog >= DATEADD(day,-1,GETDATE())) as jumlah
                    FROM GTE_Status x where x.id in ('1','3', '5', '7')";
            $q = $db->query($sql);    
            foreach ($q->getResult() as $row){
                array_push($dp1,array('x'=>$row->keterangan, 'y'=>$row->jumlah));
            }

            $sql = "SELECT keterangan,
	                (SELECT count(id) as jml from [dbo].[GTE_LogHistory] 
	                where idStatus = x.id and logStatus = '0' and tanggalLog >= DATEADD(day,-1,GETDATE())) as jumlah
                    FROM GTE_Status x where x.id in ('2','4', '6', '8')";
            $q = $db->query($sql);    
            foreach ($q->getResult() as $row){
                array_push($dp2,array('x'=>$row->keterangan, 'y'=>$row->jumlah));
            }

            $db->query("DELETE FROM GTE_Buff_Dash1");

            $q = $db->query('SELECT distinct szType FROM [dbo].[GTE_Vehicles] ');
            foreach ($q->getResult() as $row){
                $jumlah = 0;
                $jAntri = 0;
                $jCheckIn = 0;
                $jLoad = 0;
                $jCheckOut = 0;
                $jMenit = 0;
                $avgAntri = 0;
                $avgCheckIn = 0;
                $avgLoad = 0;
                $avgCheckOut = 0;
                $avg = 0;

                $lokasi = 1;

                $datang = 0;
                $finish = 0;

                // cari jumlah kendaraan
                $sql = "SELECT * FROM [dbo].[GTE_LogHistory] 
                        where idStatus in (9, 10, 11) and format(tanggalLog, 'yyyy-MM-dd') = format(GETDATE(), 'yyyy-MM-dd') 
                        and idKendaraan in (select szCarId from dbo.GTE_Vehicles where szType = '$row->szType')";
                $r = $db->query($sql);
                foreach ($r->getResult() as $row1){
                    $keluar = strtotime($row1->tanggalLog);
                    
                    // cari jam datang
                    $sql = "SELECT idStatus, tanggalLog FROM [dbo].[GTE_LogHistory] 
                            where id = $row1->idAntrian ";
                    $q1 = $db->query($sql);
                    foreach ($q1->getResult() as $row2) {
                        $lokasi = $row2->idStatus;
                        $datang = strtotime($row2->tanggalLog);
                    }
                    
                    if ($lokasi != 13){

                        // cari jam check in
                        $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                                where idStatus in (3, 4) and idAntrian = '$row1->idAntrian'";
                        $q1 = $db->query($sql);
                        foreach ($q1->getResult() as $row2) {
                            $checkIn = strtotime($row2->tanggalLog);
                            $selisih = $checkIn - $datang;
                            $jAntri = $jAntri + $selisih;
                        }

                        // cari jam start load/unload
                        $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                                where idStatus in (5, 6) and idAntrian = '$row1->idAntrian'";
                        $q1 = $db->query($sql);
                        foreach ($q1->getResult() as $row2) {
                            $load = strtotime($row2->tanggalLog);
                            $selisih = $load - $checkIn;
                            $jCheckIn = $jCheckIn + $selisih;
                        }

                        // cari jam finish load/unload
                        $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                                where idStatus in (7, 8) and idAntrian = '$row1->idAntrian'";
                        $q1 = $db->query($sql);
                        foreach ($q1->getResult() as $row2) {
                            $finish = strtotime($row2->tanggalLog);
                            $selisih = $finish - $load;
                            $jLoad = $jLoad + $selisih;
                        }

                        $selisih = $keluar - $finish;
                        $jCheckOut = $jCheckOut + $selisih;
                    
                    }else{
                        $checkIn = '-';
                        $load = '-';
                        $finish = '-';

                    }
                    
                    $selisih = $keluar - $datang;
                    $jMenit = $jMenit + $selisih;
                    
                    $jumlah = $jumlah + 1;
                }

                $avgAntri = $jAntri > 0 ? $jAntri / $jumlah : 0;
                $avgCheckIn = $jCheckIn > 0 ? $jCheckIn / $jumlah : 0;
                $avgLoad = $jLoad > 0 ? $jLoad / $jumlah : 0;
                $avgCheckOut = $jCheckOut > 0 ? $jCheckOut / $jumlah : 0;
                $avg = $jumlah > 0 ? $jMenit / $jumlah : 0;

                $columns = array(
                    'tipe' => $row->szType,
                    'jumlah' => $jumlah,
                    'durasi' => $avg,
                    'durasiAntri' => $avgAntri,
                    'delayIn' => $avgCheckIn,
                    'durasiLoad' => $avgLoad,
                    'delayOut' => $avgCheckOut,
                    'lokasi' => $lokasi,
                );
                $db->table('GTE_Buff_Dash1')->insert($columns);
                
            }

            $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_Dashboard] @userId = '$user' ";
            $q = $db->query($sql);    
            
            $sql = "SELECT * FROM GTE_Buff_LogPos WHERE idUser = '$user' ORDER BY datang desc ";
            $logs = $db->query($sql);

            $sql = "SELECT * FROM GTE_Buff_Dash1 where jumlah > 0 ORDER BY jumlah desc ";
            $dash = $db->query($sql);
            
        }else{
            $msg = "Gagal";
        }
        
        return view('LogHistory/v_dashboard', [           
            'data'=> $logs->getResult(),
            'dp1' => $dp1,
            'dp2' => $dp2,
            'dash' => $dash->getResult(),
            
        ]);
    }

    public function show_all()
    {
        $db = \Config\Database::connect();
     
        $sql = "SELECT * FROM GTE_Buff_Dash1 where jumlah > 0 ORDER BY jumlah desc ";
        $dash = $db->query($sql);

        return view('LogHistory/v_t_showAll', [           
            'dash' => $dash->getResult(),
        ]);

    }

    public function view_detail_type($tipe)
    {
        $db = \Config\Database::connect();

        $db->query("DELETE FROM GTE_Buff_DetailType WHERE tipe = '$tipe'");

        $checkIn = '';
        $load = '';
        $finish = '';
        $datang = '';
        $keluar = '';

        $sql = "SELECT * FROM [dbo].[GTE_LogHistory] 
                where idStatus in (9, 10, 11) and format(tanggalLog, 'yyyy-MM-dd') = format(GETDATE(), 'yyyy-MM-dd') 
                and idKendaraan in (select szCarId from dbo.GTE_Vehicles where szType = '$tipe')";
        $r = $db->query($sql);
        foreach ($r->getResult() as $row1){
            $idKendaraan = $row1->idKendaraan;
            $keluar = $row1->tanggalLog;
            
            // cari jam datang
            $sql = "SELECT idStatus, tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where id = $row1->idAntrian ";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $lokasi = $row2->idStatus;
                $datang = $row2->tanggalLog;
            }
            
            // cari jam check in
            $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (3, 4) and idAntrian = '$row1->idAntrian'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $checkIn = $row2->tanggalLog;
            }

            // cari jam start load/unload
            $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (5, 6) and idAntrian = '$row1->idAntrian'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $load = $row2->tanggalLog;
            }

            // cari jam finish load/unload
            $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (7, 8) and idAntrian = '$row1->idAntrian'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $finish = $row2->tanggalLog;
            }

            $data = array(
                'idKendaraan' => $idKendaraan,
                'datang' => $datang,
                'checkIn' => $checkIn,
                'start' => $load,
                'finish' => $finish,
                'checkOut' => $keluar,
                'keterangan' => $row1->keterangan,
                'lokasi' => $lokasi,
                'tipe' => $tipe,
            );
            $db->table('GTE_Buff_DetailType')->insert($data);
        }
                
        $sql = "SELECT * FROM GTE_Buff_DetailType where tipe = '$tipe' ORDER BY datang ";
        $dash = $db->query($sql);
        return view('LogHistory/v_detailType', [           
            'dash' => $dash->getResult(),
            'tipe' => $tipe
        ]);
    }

    public function view_detail_proses($pos, $tipe)
    {
        $db = \Config\Database::connect();

        $db->query("DELETE FROM GTE_Buff_DetailType where tipe = '$tipe'");

        switch ($tipe) {
            case '1':
                if ($pos == 1) {
                    $st = '1';
                }else {
                    $st = '2';
                }
                $t = 'PARKIR ANTRI';
                break;
            case '2':
                if ($pos == 1) {
                    $st = '3';
                }else {
                    $st = '4';
                }
                $t = 'MASUK';
                break;
            case '3':
                if ($pos == 1) {
                    $st = '5';
                }else {
                    $st = '6';
                }
                $t = 'BONGKAR / MUAT';
                break;
            case '4':
                if ($pos == 1) {
                    $st = '7';
                }else {
                    $st = '8';
                }
                $t = 'SELESAI BONGKAR / MUAT';
                break;
            case '5':
                $st = '12';
                $t = 'BENGKEL';
                break;
            case '6':
                $st = '13';
                $t = 'PARKIR POS 3';
                break;
        }

        $sql = "SELECT * FROM [dbo].[GTE_LogHistory] 
                where idStatus = '$st' and logStatus = 0 and format(tanggalLog, 'yyyy-MM-dd') = format(GETDATE(), 'yyyy-MM-dd') ";
        $r = $db->query($sql);
        foreach ($r->getResult() as $row1){
            $idKendaraan = $row1->idKendaraan;
            if ($st == '1' || $st == '2' || $st == '12') {
                $xId = $row1->id;
            } else {
                $xId = $row1->idAntrian;
            }
            
            $datang = '';
            $checkIn = '';
            $load = '';
            $finish = '';

            // cari jam datang
            $sql = "SELECT idStatus, tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where id = $xId ";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $lokasi = $row2->idStatus;
                $datang = $row2->tanggalLog;
            }
            
            // cari jam check in
            $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (3, 4) and idAntrian = '$xId'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $checkIn = $row2->tanggalLog;
            }

            // cari jam start load/unload
            $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (5, 6) and idAntrian = '$xId'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $load = $row2->tanggalLog;
            }

            // cari jam finish load/unload
            $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (7, 8) and idAntrian = '$xId'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $finish = $row2->tanggalLog;
            }

            $data = array(
                'idKendaraan' => $idKendaraan,
                'datang' => $datang,
                'checkIn' => $checkIn,
                'start' => $load,
                'finish' => $finish,
                'checkOut' => '',
                'keterangan' => $row1->keterangan,
                'lokasi' => $lokasi,
                'tipe' => $tipe,
            );
            $db->table('GTE_Buff_DetailType')->insert($data);
        }
        $sql = "SELECT * FROM GTE_Buff_DetailType where tipe = '$tipe' ORDER BY datang ";
        $dash = $db->query($sql);
        return view('LogHistory/v_detailProses', [           
            'dash' => $dash->getResult(),
            'tipe' => $t
        ]);
    }

    public function view_pos1()
    {
        $db = \Config\Database::connect();

        if ($db->connect()) {
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('1', '7') and logStatus = '0' and tanggalLog >= DATEADD(day,-2,GETDATE()) ORDER BY tanggalLog ";
            $logs = $db->query($sql);
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('3', '5') and logStatus = '0' and tanggalLog >= DATEADD(day,-2,GETDATE()) ORDER BY tanggalLog ";
            $check = $db->query($sql);
            
        }else{
            $msg = "Gagal";
        }
        
        return view('LogHistory/v_pos1', [           
            'data'=> $logs->getResult(),
            'check'=>$check->getResult(),
            'pos' => '1'
        ]);
    }

    public function view_pos2()
    {
        $db = \Config\Database::connect();

        if ($db->connect()) {
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('2', '8') and logStatus = '0' and tanggalLog >= DATEADD(day,-1,GETDATE()) ORDER BY tanggalLog ";
            $logs = $db->query($sql);
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('4', '6') and logStatus = '0' and tanggalLog >= DATEADD(day,-1,GETDATE()) ORDER BY tanggalLog ";
            $check = $db->query($sql);
            
        }else{
            $msg = "Gagal";
        }
        
        return view('LogHistory/v_pos1', [           
            'data'=> $logs->getResult(),
            'check'=>$check->getResult(),
            'pos' => '2'
        ]);
    }

    public function view_pos3()
    {
        $db = \Config\Database::connect();

        if ($db->connect()) {
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('12', '13') and logStatus = '0' and tanggalLog >= DATEADD(day,-7,GETDATE()) ORDER BY tanggalLog ";
            $logs = $db->query($sql);
            
        }else{
            $msg = "Gagal";
        }
        
        return view('LogHistory/v_pos3', [           
            'data'=> $logs->getResult(),
            'pos' => '3'
        ]);
    }

    public function view_pos4()
    {
        $db = \Config\Database::connect();

        if ($db->connect()) {
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('13') and logStatus = '0' and tanggalLog >= DATEADD(day,-7,GETDATE()) ORDER BY tanggalLog ";
            $logs = $db->query($sql);
            $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_VehicleAll]";
            $kendaraan = $db->query($sql);
        }else{
            $msg = "Gagal";
        }
        
        return view('LogHistory/v_pos4', [           
            'data'=> $logs->getResult(),
            'dataKendaraan'=>$kendaraan->getResult(),
            'pos' => '4'
        ]);
    }

    public function view_checker1()
    {
        $db = \Config\Database::connect();

        if ($db->connect()) {
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('3') and logStatus = '0' and tanggalLog >= DATEADD(day,-3,GETDATE()) ORDER BY tanggalLog ";
            $logs = $db->query($sql);
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('5') and logStatus = '0' and tanggalLog >= DATEADD(day,-3,GETDATE()) ORDER BY tanggalLog ";
            $check = $db->query($sql);
            
        }else{
            $msg = "Gagal";
        }
        
        return view('LogHistory/v_checker', [           
            'data'=> $logs->getResult(),
            'check'=>$check->getResult(),
            'pos' => '1'
        ]);
    }

    public function view_checker2()
    {
        $db = \Config\Database::connect();

        if ($db->connect()) {
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('4') and logStatus = '0' and tanggalLog >= DATEADD(day,-3,GETDATE()) ORDER BY tanggalLog ";
            $logs = $db->query($sql);
            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE idStatus in ('6') and logStatus = '0' and tanggalLog >= DATEADD(day,-3,GETDATE()) ORDER BY tanggalLog ";
            $check = $db->query($sql);
            
        }else{
            $msg = "Gagal";
        }
        
        return view('LogHistory/v_checker', [           
            'data'=> $logs->getResult(),
            'check'=>$check->getResult(),
            'pos' => '2'
        ]);
    }

    public function view_log_pos()
    {
        $db = \Config\Database::connect();
        $ses = session();
		$user = $ses->get("user_id");
        $role = $ses->get("role");

        if ($db->connect()) {
            if ($role == 'POS1'){
                $st = '1';
                $route = 'pos1';
                $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_LogPos1] @userId = '$user' ";
                $q = $db->query($sql);    
            }else{
                $st = '2';
                $route = 'pos1';
                $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_LogPos2] @userId = '$user' ";
                $q = $db->query($sql);
            }
            $sql = "SELECT * FROM GTE_Buff_LogPos WHERE idUser = '$user' ORDER BY datang desc ";
            $logs = $db->query($sql);
            
        }else{
            $msg = "Gagal";
        }

        return view('LogHistory/v_logs', [           
            'data'=> $logs->getResult(),
            'route'=>$route,
            'pos'=>$st
        ]);
    }

    public function view_rekap()
    {
        $db = \Config\Database::connect();
        date_default_timezone_set('Asia/Jakarta');
		$tglAkhir = date("Y-m-d");
		$tglAwal = date('Y-m-d');

        if ($db->connect()) {
            $sql = "SELECT distinct [idKendaraan], [noPolisi] FROM [dbo].[GTE_LogHistory] where idStatus in (1,2) order by noPolisi ";
            $logs = $db->query($sql);
            
            $sql = "SELECT * FROM [dbo].[GTE_VehicleType] order by tipeKendaraan ";
            $tipe = $db->query($sql);
        }else{
            $msg = "Gagal";
        }
        
        return view('LogHistory/v_rekap', [           
            'dataKendaraan'=> $logs->getResult(),
            'dataTipe'=> $tipe->getResult(),
            'tanggal'=>$tglAwal
        ]);
    }

    public function get_nopol()
    {
        $db = \Config\Database::connect();
        $tipe = $_POST['tipe'];

        if ($db->connect()) {
            if ($tipe == '0') {
                $sql = "SELECT distinct [idKendaraan], [noPolisi] FROM [dbo].[GTE_LogHistory] where idStatus in (1,2) order by noPolisi ";
            } else {
                $sql = "SELECT distinct [idKendaraan], [noPolisi] FROM [dbo].[GTE_LogHistory] 
                        where idStatus in (1,2) and idKendaraan in (select szCarId from dbo.GTE_Vehicles where idType = '$tipe') order by noPolisi ";
            }
            $logs = $db->query($sql);
            $data = "<option value='0'>--ALL--</option>";
            foreach ($logs->getResult() as $row) {
                $data .= "<option value='$row->idKendaraan'>$row->noPolisi</option>";
            }
            return $data;
        }else{
            return "Gagal";
        }
    }

    public function get_tipe()
    {
        $db = \Config\Database::connect();
        $idKendaraan = $_POST['idKendaraan'];

        if ($db->connect()) {
            if ($idKendaraan == '0') {
                $sql = "SELECT tipeKendaraan as szType, id as idType FROM [dbo].[GTE_VehicleType] order by tipeKendaraan ";
                $data = "<option value='0'>--ALL--</option>";
            } else {
                $sql = "SELECT szType, idType FROM [dbo].[GTE_Vehicles] where szCarId = '$idKendaraan' order by szType ";
                $data = '';
            }
            $tipe = $db->query($sql);
            foreach ($tipe->getResult() as $row) {
                $data .= "<option value='$row->idType'>$row->szType</option>";
            }
            return $data;
        }else{
            return "Gagal";
        }
    }

    public function view_rekap_type()
    {
        $db = \Config\Database::connect();
        date_default_timezone_set('Asia/Jakarta');
        $tglAkhir = date("Y-m-d");
        $tglAwal = date('Y-m-d');

        if ($db->connect()) {
            $sql = "SELECT distinct szType FROM [dbo].[GTE_Vehicles] order by szType ";
            $tipe = $db->query($sql);
        }else{
            $msg = "Gagal";
        }
        return view('LogHistory/v_rekap_type', [           
            'dataTipe'=> $tipe->getResult(),
            'tanggal'=>$tglAwal
        ]);

    }

    public function proses_rekap()
    {
        $db = \Config\Database::connect();
        $ses = session();
		$user = $ses->get("user_id");

        $idKendaraan = $_POST['idKendaraan'];
        $tipe = $_POST['tipe'];
        $tglAwal = $_POST['tAwal'];
        $tglAkhir = $_POST['tAkhir'];
        
        $db->query("DELETE FROM GTE_Buff_Rekap WHERE idUser = '$user'");
        
        if ($idKendaraan == '0') {
            if ($tipe =='0'){
                $sql = "select * from GTE_LogHistory where idStatus in (1,2) and format(tanggalLog, 'yyyy-MM-dd') between '$tglAwal' and '$tglAkhir' order by tanggalLog";
            }else{
                $sql = "select * from GTE_LogHistory where idStatus in (1,2) and format(tanggalLog, 'yyyy-MM-dd') between '$tglAwal' and '$tglAkhir' 
                        and idKendaraan in (select szCarId from dbo.GTE_Vehicles where idType = '$tipe') order by tanggalLog";
            }
        }else{
            $sql = "select * from GTE_LogHistory where idStatus in (1,2) and format(tanggalLog, 'yyyy-MM-dd') between '$tglAwal' and '$tglAkhir' 
                    and idKendaraan = '$idKendaraan' order by tanggalLog";
        }
        
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $datang = $row->tanggalLog;
            $lokasi = $row->idStatus;

            $checkIn = '';
            $load = '';
            $finish = '';
            $keluar = '';
            $idTujuan = '0';
            $keterangan = '';

            // cari jam check in
            $sql = "SELECT tanggalLog, idStatus, keterangan FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (3, 4) and idAntrian = '$row->id'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $checkIn = $row2->tanggalLog;
                $idTujuan = $row2->idStatus;
                $keterangan = $row2->keterangan;
            }
            // cari jam start load/unload
            $sql = "SELECT tanggalLog, idStatus, keterangan FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (5, 6) and idAntrian = '$row->id'"; 
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $load = $row2->tanggalLog;
                $idTujuan = $row2->idStatus;
                $keterangan = $row2->keterangan;
            }
            // cari jam finish load/unload
            $sql = "SELECT tanggalLog, idStatus, keterangan FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (7, 8) and idAntrian = '$row->id'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $finish = $row2->tanggalLog;
                $idTujuan = $row2->idStatus;
                $keterangan = $row2->keterangan;
            }
            // cari jam keluar
            $sql = "SELECT tanggalLog, idStatus, keterangan FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (9, 10, 11) and idAntrian = '$row->id'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $keluar = $row2->tanggalLog;
                $idTujuan = $row2->idStatus;
                $keterangan = $row2->keterangan;
            }

            $data = array(
                'idKendaraan' => $row->idKendaraan,
                'datang' => $datang,
                'checkIn' => $checkIn,
                'start' => $load,
                'finish' => $finish,
                'checkOut' => $keluar,
                'keterangan' => $keterangan,
                'lokasi' => $lokasi,
                'idTujuan' => $idTujuan,
                'idUser' => $user
            );
            $db->table('GTE_Buff_Rekap')->insert($data);

        }


        $sql = "SELECT * FROM GTE_Buff_Rekap WHERE idUser = '$user' ORDER BY datang ";
        $logs = $db->query($sql);        

        return view('LogHistory/v_t_rekap', [           
            'data'=> $logs->getResult(),
            
        ]);

    }

    public function proses_rekap_type()
    {
        $db = \Config\Database::connect();
        $ses = session();
        $user = $ses->get("user_id");

        $tglAwal = $_POST['tAwal'];
        $tglAkhir = $_POST['tAkhir'];

        $db->query("DELETE FROM GTE_Buff_RekapType WHERE idUser = '$user'");

        $q = $db->query('SELECT distinct szType FROM [dbo].[GTE_Vehicles] ');
        foreach ($q->getResult() as $row){
            $jumlah = 0;
            $jAntri = 0;
            $jCheckIn = 0;
            $jLoad = 0;
            $jCheckOut = 0;
            $jMenit = 0;
            $avgAntri = 0;
            $avgCheckIn = 0;
            $avgLoad = 0;
            $avgCheckOut = 0;
            $avg = 0;

            $lokasi = 1;

            // cari jumlah kendaraan
            $sql = "SELECT * FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (9, 10, 11) and format(tanggalLog, 'yyyy-MM-dd') between '$tglAwal' and '$tglAkhir' 
                    and idKendaraan in (select szCarId from dbo.GTE_Vehicles where szType = '$row->szType')";
            $r = $db->query($sql);
            foreach ($r->getResult() as $row1){
                $keluar = strtotime($row1->tanggalLog);
                
                // cari jam datang
                $sql = "SELECT idStatus, tanggalLog FROM [dbo].[GTE_LogHistory] 
                        where id = $row1->idAntrian ";
                $q1 = $db->query($sql);
                foreach ($q1->getResult() as $row2) {
                    $lokasi = $row2->idStatus;
                    $datang = strtotime($row2->tanggalLog);
                }
                
                // cari jam check in
                $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                        where idStatus in (3, 4) and idAntrian = '$row1->idAntrian'";
                $q1 = $db->query($sql);
                foreach ($q1->getResult() as $row2) {
                    $checkIn = strtotime($row2->tanggalLog);
                    $selisih = $checkIn - $datang;
                    $jAntri = $jAntri + $selisih;
                }

                // cari jam start load/unload
                $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                        where idStatus in (5, 6) and idAntrian = '$row1->idAntrian'";
                $q1 = $db->query($sql);
                foreach ($q1->getResult() as $row2) {
                    $load = strtotime($row2->tanggalLog);
                    $selisih = $load - $checkIn;
                    $jCheckIn = $jCheckIn + $selisih;
                }

                // cari jam finish load/unload
                $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                        where idStatus in (7, 8) and idAntrian = '$row1->idAntrian'";
                $q1 = $db->query($sql);
                foreach ($q1->getResult() as $row2) {
                    $finish = strtotime($row2->tanggalLog);
                    $selisih = $finish - $load;
                    $jLoad = $jLoad + $selisih;
                }

                $selisih = $keluar - $finish;
                $jCheckOut = $jCheckOut + $selisih;
                
                $selisih = $keluar - $datang;
                $jMenit = $jMenit + $selisih;
                
                $jumlah = $jumlah + 1;
            }

            $avgAntri = $jAntri > 0 ? $jAntri / $jumlah : 0;
            $avgCheckIn = $jCheckIn > 0 ? $jCheckIn / $jumlah : 0;
            $avgLoad = $jLoad > 0 ? $jLoad / $jumlah : 0;
            $avgCheckOut = $jCheckOut > 0 ? $jCheckOut / $jumlah : 0;
            $avg = $jumlah > 0 ? $jMenit / $jumlah : 0;

            $columns = array(
                'idUser' => $user,
                'tipe' => $row->szType,
                'jumlah' => $jumlah,
                'durasi' => $avg,
                'durasiAntri' => $avgAntri,
                'delayIn' => $avgCheckIn,
                'durasiLoad' => $avgLoad,
                'delayOut' => $avgCheckOut,
                'lokasi' => $lokasi,
            );
            $db->table('GTE_Buff_RekapType')->insert($columns);
            
        }

        $logs = $db->query("SELECT * FROM GTE_Buff_RekapType WHERE idUser = '$user' and jumlah > 0 ORDER BY jumlah desc ");
        return view('LogHistory/v_t_rekap_type', [           
            'data'=> $logs->getResult(),
            'tAwal' => $tglAwal,
            'tAkhir' => $tglAkhir
        ]);

    }    

    public function proses_rekap_rit()
    {
        $db = \Config\Database::connect();
        $ses = session();
        $user = $ses->get("user_id");

        $tglAwal = $_POST['tAwal'];
        $tglAkhir = $_POST['tAkhir'];
        $idKendaraan = $_POST['idKendaraan'];
        $tipe = $_POST['tipe'];

        $db->query("DELETE FROM GTE_Buff_RekapRit WHERE idUser = '$user'");

        if ($idKendaraan == '0') {
            if($tipe == '0'){
                $sql = "INSERT into GTE_Buff_RekapRit 
                        SELECT idKendaraan, count(id) as jumlah, '$user' as idUser from GTE_LogHistory 
                        WHERE idStatus in (1, 2) and format(tanggalLog, 'yyyy-MM-dd') between '$tglAwal' and '$tglAkhir' 
                        group by idKendaraan";
            }else{
                $sql = "INSERT into GTE_Buff_RekapRit 
                        SELECT idKendaraan, count(id) as jumlah, '$user' as idUser from GTE_LogHistory 
                        WHERE idStatus in (1, 2) and format(tanggalLog, 'yyyy-MM-dd') between '$tglAwal' and '$tglAkhir' 
                        and idKendaraan in (select szCarId from dbo.GTE_Vehicles where idType = '$tipe') group by idKendaraan";
            }
        }else{
            $sql = "INSERT into GTE_Buff_RekapRit 
                    SELECT idKendaraan, count(id) as jumlah, '$user' as idUser from GTE_LogHistory 
                    WHERE idStatus in (1, 2) and format(tanggalLog, 'yyyy-MM-dd') between '$tglAwal' and '$tglAkhir' 
                    and idKendaraan = '$idKendaraan' group by idKendaraan";
        }
        $db->query($sql);
        
        $logs = $db->query("SELECT * FROM GTE_Buff_RekapRit WHERE idUser = '$user' ORDER BY jumlah desc ");
        return view('LogHistory/v_t_rekap_rit', [           
            'data'=> $logs->getResult(),
            'tAwal' => $tglAwal,
            'tAkhir' => $tglAkhir
        ]);
        
    }

    public function detail_type()
    {
        $db = \Config\Database::connect();
        
        $tipe = $_POST['tipe'];
        $tglAwal = $_POST['tAwal'];
        $tglAkhir = $_POST['tAkhir'];

        $db->query("DELETE FROM GTE_Buff_DetailType WHERE tipe = '$tipe'");

        $checkIn = '';
        $load = '';
        $finish = '';
        $datang = '';
        $keluar = '';

        $sql = "SELECT * FROM [dbo].[GTE_LogHistory] 
                where idStatus in (9, 10, 11) and format(tanggalLog, 'yyyy-MM-dd') between '$tglAwal' and '$tglAkhir' 
                and idKendaraan in (select szCarId from dbo.GTE_Vehicles where szType = '$tipe')";
        $r = $db->query($sql);
        foreach ($r->getResult() as $row1){
            $idKendaraan = $row1->idKendaraan;
            $keluar = $row1->tanggalLog;
            
            // cari jam datang
            $sql = "SELECT idStatus, tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where id = $row1->idAntrian ";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $lokasi = $row2->idStatus;
                $datang = $row2->tanggalLog;
            }
            
            // cari jam check in
            $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (3, 4) and idAntrian = '$row1->idAntrian'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $checkIn = $row2->tanggalLog;
            }

            // cari jam start load/unload
            $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (5, 6) and idAntrian = '$row1->idAntrian'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $load = $row2->tanggalLog;
            }

            // cari jam finish load/unload
            $sql = "SELECT tanggalLog FROM [dbo].[GTE_LogHistory] 
                    where idStatus in (7, 8) and idAntrian = '$row1->idAntrian'";
            $q1 = $db->query($sql);
            foreach ($q1->getResult() as $row2) {
                $finish = $row2->tanggalLog;
            }

            $data = array(
                'idKendaraan' => $idKendaraan,
                'datang' => $datang,
                'checkIn' => $checkIn,
                'start' => $load,
                'finish' => $finish,
                'checkOut' => $keluar,
                'keterangan' => $row1->keterangan,
                'lokasi' => $lokasi,
                'tipe' => $tipe,
            );
            $db->table('GTE_Buff_DetailType')->insert($data);
        }
                
        $sql = "SELECT * FROM GTE_Buff_DetailType where tipe = '$tipe' ORDER BY datang ";
        $dash = $db->query($sql);
        return view('LogHistory/v_t_detailType', [           
            'dash' => $dash->getResult(),
            'tipe' => $tipe
        ]);

    }

    public function proses_excel()
    {
        $db = \Config\Database::connect();
        $ses = session();
		$user = $ses->get("user_id");

        $idKendaraan = $_POST['idKendaraan'];
        $tglAwal = $_POST['tAwal'];
        $tglAkhir = $_POST['tAkhir'];

        $sql = "declare @return_value int exec	@return_value = [dbo].[GTE_View_Rekap] 
                @userId = '$user', @tglAwal = '$tglAwal', @tglAkhir = '$tglAkhir', @idKendaraan = '$idKendaraan' ";
        $q = $db->query($sql);   

        $sql = "SELECT * FROM GTE_Buff_Rekap WHERE idUser = '$user' ORDER BY datang ";
        $logs = $db->query($sql);        

        return view('LogHistory/v_t_excel', [           
            'data'=> $logs->getResult(),
            
        ]);
    }

    public function masuk_parkir()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $tanggal = date("Y-m-d H:i:s");
        $ses = session();
		$user = $ses->get("user_id");

        $idKendaraan = $this->request->getPost('id');

        //$sql = "SELECT * FROM dbo.INV_Vehicle WHERE szCarId = '$idKendaraan' ";
        $sql = "declare @return_value int exec @return_value = [dbo].[GTE_View_VehicleFind] @carId = '$idKendaraan' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $noPol = $row->szNopol;
        }
        $columns = array(
            'idKendaraan' => $idKendaraan,
            'noPolisi' => $noPol,
            'idStatus' => '13',
            'keterangan' => $this->request->getPost('ket'),
            'tanggalLog' => $tanggal,
            'tanggalInput' => $tanggal,
            'userInput' => $user,
            'logStatus' => '0',
            'idAntrian' => '0'
        );
        $sql = "SELECT id FROM dbo.GTE_LogHistory WHERE idKendaraan = '$idKendaraan' and idStatus = '13' and logStatus = '0' ";
        $q = $db->query($sql);
        if ($q->getNumRows() == 0) {
            $db->table('dbo.GTE_LogHistory')->insert($columns);
        }
        return redirect()->to(base_url('pos3'));
    }

    public function keluar_parkir()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $tanggal = date("Y-m-d H:i:s");
        $ses = session();
		$user = $ses->get("user_id");
        $role = $ses->get("role");
        $id = $this->request->getPost('id');        
        $ket = $this->request->getPost('ket');

        $tujuan = $this->request->getPost('tujuan');

        $db->table('dbo.GTE_LogHistory')->update(array('logStatus'=>'1'), array('id'=>$id));

        $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE id = '$id' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $idKendaraan = $row->idKendaraan;
            $noPol = $row->noPolisi;
        }
        $columns = array(
            'idKendaraan' => $idKendaraan,
            'noPolisi' => $noPol,
            'idStatus' => $tujuan,
            'keterangan' => $ket,
            'tanggalLog' => $tanggal,
            'tanggalInput' => $tanggal,
            'userInput' => $user,
            'logStatus' => '0',
            'idAntrian' => $id,
        );
        $q = $db->query("SELECT id FROM dbo.GTE_LogHistory WHERE idKendaraan = '$idKendaraan' and idStatus = '$tujuan' and logStatus = '0' and idAntrian = '$id' ");
        if ($q->getNumRows() == 0) {
            $db->table('dbo.GTE_LogHistory')->insert($columns);
        }
        return redirect()->to(base_url('pos3'));
    }

    public function simpan_antrian()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $tanggal = date("Y-m-d H:i:s");
        $ses = session();
		$user = $ses->get("user_id");

        $idKendaraan = $this->request->getPost('id');
        $tujuan = $this->request->getPost('tujuan');
        //$sql = "SELECT * FROM dbo.INV_Vehicle WHERE szCarId = '$idKendaraan' ";
        $sql = "declare @return_value int exec @return_value = [dbo].[GTE_View_VehicleFind] @carId = '$idKendaraan' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $noPol = $row->szNopol;
            $tipe = $row->szType;
        }
        $columns = array(
            'idKendaraan' => $idKendaraan,
            'noPolisi' => $noPol,
            'idStatus' => $tujuan,
            'keterangan' => $this->request->getPost('ket'),
            'tanggalLog' => $tanggal,
            'tanggalInput' => $tanggal,
            'userInput' => $user,
            'logStatus' => '0',
            'idAntrian' => '0'
        );
        $q = $db->query("SELECT id FROM dbo.GTE_LogHistory WHERE idKendaraan = '$idKendaraan' and idStatus = '$tujuan' and logStatus = '0' ");
        if ($q->getNumRows() == 0) {
            $db->table('dbo.GTE_LogHistory')->insert($columns);
            if ($tipe == 'PENUMPANG') {
                $sql = "SELECT id FROM dbo.GTE_LogHistory WHERE idKendaraan = '$idKendaraan' and idStatus = '$tujuan' and logStatus = '0' ";
                $q = $db->query($sql);
                foreach ($q->getResult() as $row) {
                    $id = $row->id;
                }

                $db->query("UPDATE dbo.GTE_LogHistory SET logStatus = '1' WHERE id = '$id' ");

                $columns = array(
                    'idKendaraan' => $idKendaraan,
                    'noPolisi' => $noPol,
                    'idStatus' => '3',
                    'keterangan' => $this->request->getPost('ket'),
                    'tanggalLog' => $tanggal,
                    'tanggalInput' => $tanggal,
                    'userInput' => $user,
                    'logStatus' => '0',
                    'idAntrian' => $id
                );
                $db->table('dbo.GTE_LogHistory')->insert($columns);
            }
        }
        return redirect()->to(base_url('posAntrian'));
    }

    public function hapus_antrian()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        
        $id = $this->request->getPost('id');
        
        $columns = array(
            'id' => $id,
        );
        $db->table('dbo.GTE_LogHistory')->delete($columns);
        return redirect()->to(base_url('posAntrian'));
    }

    public function simpan_ganti_status()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $ses = session();
		$user = $ses->get("user_id");
        $tanggal = date("Y-m-d H:i:s");
        $id = $this->request->getPost('id');        
        $idStatus = $this->request->getPost('tujuan');
        $ket = $this->request->getPost('ket');

        if ($idStatus == '3'){
            $db->table('dbo.GTE_LogHistory')->update(array('logStatus'=>'1'), array('id'=>$id));

            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE id = '$id' ";
            $q = $db->query($sql);
            foreach ($q->getResult() as $row) {
                $idKendaraan = $row->idKendaraan;
                $noPol = $row->noPolisi;
            }
            $columns = array(
                'idKendaraan' => $idKendaraan,
                'noPolisi' => $noPol,
                'idStatus' => '12',
                'keterangan' => $ket,
                'tanggalLog' => $tanggal,
                'tanggalInput' => $tanggal,
                'userInput' => $user,
                'logStatus' =>'0'
            );
            $db->table('dbo.GTE_LogHistory')->insert($columns);
        }elseif ($idStatus == '4'){
            $db->table('dbo.GTE_LogHistory')->update(array('logStatus'=>'1'), array('id'=>$id));

            $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE id = '$id' ";
            $q = $db->query($sql);
            foreach ($q->getResult() as $row) {
                $idKendaraan = $row->idKendaraan;
                $noPol = $row->noPolisi;
            }
            $columns = array(
                'idKendaraan' => $idKendaraan,
                'noPolisi' => $noPol,
                'idStatus' => '11',
                'keterangan' => $ket,
                'tanggalLog' => $tanggal,
                'tanggalInput' => $tanggal,
                'userInput' => $user,
                'logStatus' =>'0'
            );
            $db->table('dbo.GTE_LogHistory')->insert($columns);

        }else{
            $columns['idStatus'] = $idStatus;
            $columns['keterangan'] = $ket;
            $db->table('dbo.GTE_LogHistory')->update($columns, array('id'=>$id));
        }
        
        return redirect()->to(base_url('posAntrian'));
    }

    public function keluar_pos()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $tanggal = date("Y-m-d H:i:s");
        $ses = session();
		$user = $ses->get("user_id");
        $role = $ses->get("role");
        $id = $this->request->getPost('id');        
        $ket = $this->request->getPost('ket');

        $db->table('dbo.GTE_LogHistory')->update(array('logStatus'=>'1'), array('id'=>$id));

        if ($role == 'POS1'){
            $route = 'pos1';
        }else{
            $route = 'pos2';
        }

        $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE id = '$id' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $idKendaraan = $row->idKendaraan;
            $noPol = $row->noPolisi;
        }
        $columns = array(
            'idKendaraan' => $idKendaraan,
            'noPolisi' => $noPol,
            'idStatus' => '11',
            'keterangan' => $ket,
            'tanggalLog' => $tanggal,
            'tanggalInput' => $tanggal,
            'userInput' => $user,
            'logStatus' => '0',
            'idAntrian' => $id,
        );
        $q = $db->query("SELECT id FROM dbo.GTE_LogHistory WHERE idKendaraan = '$idKendaraan' and idStatus = '11' and logStatus = '0' and idAntrian = '$id' ");
        if ($q->getNumRows() == 0) {
            $db->table('dbo.GTE_LogHistory')->insert($columns);
        }
        return redirect()->to(base_url($route));
    }

    public function checkin_pos()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $tanggal = date("Y-m-d H:i:s");
        $ses = session();
		$user = $ses->get("user_id");
        $role = $ses->get("role");
        $id = $this->request->getPost('id');        
        $ket = $this->request->getPost('ket');

        $db->table('dbo.GTE_LogHistory')->update(array('logStatus'=>'1'), array('id'=>$id));

        if ($role == 'POS1'){
            $st = '3';
            $route = 'pos1';
        }else{
            $st = '4';
            $route = 'pos2';
        }

        $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE id = '$id' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $idKendaraan = $row->idKendaraan;
            $noPol = $row->noPolisi;
        }
        $columns = array(
            'idKendaraan' => $idKendaraan,
            'noPolisi' => $noPol,
            'idStatus' => $st,
            'keterangan' => $ket,
            'tanggalLog' => $tanggal,
            'tanggalInput' => $tanggal,
            'userInput' => $user,
            'logStatus' => '0',
            'idAntrian' => $id,
        );
        $q = $db->query("SELECT id FROM dbo.GTE_LogHistory WHERE idKendaraan = '$idKendaraan' and idStatus = '$st' and logStatus = '0' and idAntrian = '$id' ");
        if ($q->getNumRows() == 0) {
            $db->table('dbo.GTE_LogHistory')->insert($columns);
        }
        return redirect()->to(base_url($route));
    }

    public function checkout_pos()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $tanggal = date("Y-m-d H:i:s");
        $ses = session();
		$user = $ses->get("user_id");
        $role = $ses->get("role");
        $id = $this->request->getPost('id');        
        $idStatus = $this->request->getPost('tujuan');
        $ket = $this->request->getPost('ket');

        $db->table('dbo.GTE_LogHistory')->update(array('logStatus'=>'1'), array('id'=>$id));

        if ($role == 'POS1'){
            $route = 'pos1';
        }else{
            $route = 'pos2';
        }

        switch ($idStatus) {
            case '1':
                $st = '9';
                break;
            case '2':
                $st = '10';
                break;
            case '3':
                $st = '2';
                break;
            case '4':
                $st = '12';
                break;
            case '5':
                $st = '11';
                break;
        }

        $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE id = '$id' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $idKendaraan = $row->idKendaraan;
            $noPol = $row->noPolisi;
            if ($row->idAntrian == 0) {
                $idAntrian = $id; // jika tidak ada antrian, gunakan id log history sebagai idAntrian
            } else {
                $idAntrian = $row->idAntrian; // jika ada antrian, gunakan idAntrian dari log history
            }
        }
        $columns = array(
            'idKendaraan' => $idKendaraan,
            'noPolisi' => $noPol,
            'idStatus' => $st,
            'keterangan' => $ket,
            'tanggalLog' => $tanggal,
            'tanggalInput' => $tanggal,
            'userInput' => $user,
            'logStatus' => '0',
            'idAntrian' => $idAntrian,
        );
        $q = $db->query("SELECT id FROM dbo.GTE_LogHistory WHERE idKendaraan = '$idKendaraan' and idStatus = '$st' and logStatus = '0' and idAntrian = '$idAntrian' ");
        if ($q->getNumRows() == 0) {
            $db->table('dbo.GTE_LogHistory')->insert($columns);
        }
        
        return redirect()->to(base_url($route));
    }

    public function keluar_bengkel()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $tanggal = date("Y-m-d H:i:s");
        $ses = session();
		$user = $ses->get("user_id");
        $id = $this->request->getPost('id');        
        $idStatus = $this->request->getPost('tujuan');
        $ket = $this->request->getPost('ket');

        $db->table('dbo.GTE_LogHistory')->update(array('logStatus'=>'1'), array('id'=>$id));

        switch ($idStatus) {
            case '1':
                $st = '1';
                break;
            case '2':
                $st = '2';
                break;
            case '3':
                $st = '9';
                break;
            case '4':
                $st = '10';
                break;
            
        }

        $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE id = '$id' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $idKendaraan = $row->idKendaraan;
            $noPol = $row->noPolisi;
            if ($row->idAntrian == 0) {
                $idAntrian = $id; // jika tidak ada antrian, gunakan id log history sebagai idAntrian
            } else {
                $idAntrian = $row->idAntrian; // jika ada antrian, gunakan idAntrian dari log history
            }
        }
        $columns = array(
            'idKendaraan' => $idKendaraan,
            'noPolisi' => $noPol,
            'idStatus' => $st,
            'keterangan' => $ket,
            'tanggalLog' => $tanggal,
            'tanggalInput' => $tanggal,
            'userInput' => $user,
            'logStatus' => '0',
            'idAntrian' => $idAntrian,
        );
        $db->table('dbo.GTE_LogHistory')->insert($columns);
        return redirect()->to(base_url('pos3'));
    }

    public function start_check()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $tanggal = date("Y-m-d H:i:s");
        $ses = session();
		$user = $ses->get("user_id");
        $role = $ses->get("role");
        $id = $this->request->getPost('id');        
        $ket = $this->request->getPost('ket');

        $db->table('dbo.GTE_LogHistory')->update(array('logStatus'=>'1'), array('id'=>$id));

        if ($role == 'CHECKER1'){
            $st = '5';
            $route = 'check1';
        }else{
            $st = '6';
            $route = 'check2';
        }

        $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE id = '$id' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $idKendaraan = $row->idKendaraan;
            $noPol = $row->noPolisi;
            $idAntrian = $row->idAntrian;
        }
        $columns = array(
            'idKendaraan' => $idKendaraan,
            'noPolisi' => $noPol,
            'idStatus' => $st,
            'keterangan' => $ket,
            'tanggalLog' => $tanggal,
            'tanggalInput' => $tanggal,
            'userInput' => $user,
            'logStatus' => '0',
            'idAntrian' => $idAntrian,
        );
        $q = $db->query("SELECT id FROM dbo.GTE_LogHistory WHERE idKendaraan = '$idKendaraan' and idStatus = '$st' and logStatus = '0' and idAntrian = '$idAntrian' ");
        if ($q->getNumRows() == 0) {
            $db->table('dbo.GTE_LogHistory')->insert($columns);
        }
        return redirect()->to(base_url($route));

    }

    public function finish_check()
    {
        date_default_timezone_set('Asia/Jakarta');
        $db = \Config\Database::connect();
        $tanggal = date("Y-m-d H:i:s");
        $ses = session();
		$user = $ses->get("user_id");
        $role = $ses->get("role");
        $id = $this->request->getPost('id');        
        $ket = $this->request->getPost('ket');

        $db->table('dbo.GTE_LogHistory')->update(array('logStatus'=>'1'), array('id'=>$id));

        if ($role == 'CHECKER1'){
            $st = '7';
            $route = 'check1';
        }else{
            $st = '8';
            $route = 'check2';
        }

        $sql = "SELECT * FROM dbo.GTE_LogHistory WHERE id = '$id' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row) {
            $idKendaraan = $row->idKendaraan;
            $noPol = $row->noPolisi;
            $idAntrian = $row->idAntrian;
        }
        $columns = array(
            'idKendaraan' => $idKendaraan,
            'noPolisi' => $noPol,
            'idStatus' => $st,
            'keterangan' => $ket,
            'tanggalLog' => $tanggal,
            'tanggalInput' => $tanggal,
            'userInput' => $user,
            'logStatus' => '0',
            'idAntrian' => $idAntrian,
        );
        $q = $db->query("SELECT id FROM dbo.GTE_LogHistory WHERE idKendaraan = '$idKendaraan' and idStatus = '$st' and logStatus = '0' and idAntrian = '$idAntrian' ");
        if ($q->getNumRows() == 0) {
            $db->table('dbo.GTE_LogHistory')->insert($columns);
        }
        return redirect()->to(base_url($route));
    }

}
