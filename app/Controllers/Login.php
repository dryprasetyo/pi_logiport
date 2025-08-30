<?php namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\LoginModel;

class Login extends Controller
{
    public function index()
    {
        return view('v_login');
    } 

    public function auth()
    {   
        $db = \Config\Database::connect();
        $session = session();
        $model = new LoginModel();
        $uId = $this->request->getPost('uId');
        $password = $this->request->getVar('pwd');
        $data = $model->where('szUserId', $uId)->first();
        if($data){
            $pass = $data['Password'];
            if($pass == $password){
                $usID = $data['szUserId'];
                $usName = $data['szUsName'];
                $ses_data = [
                    'user_id' => $usID,
                    'user_name' => $usName,
                    'role' => $data['TypeUs'],
                    'logged_in' => TRUE
                ];
                // cek apakah user sudah ada di log
                $sql = "SELECT LogId FROM INV_UserLog WHERE szUserId = '$usID' and szProjectName = 'GATE SYSTEM' and format([Log-Out],'yyyy-MM-dd') = '1900-01-01' ";
                $q = $db->query($sql);
                foreach ($q->getResult() as $row){
                    $ID = $row->LogId;
                    $db->table('INV_UserLog')
                        ->where('LogId', $ID)
                        ->update(['Log-Out' => date('Y-m-d H:i:s')]);
                }

                $sql = "INSERT INTO INV_UserLog 
                        SELECT '$usID', '$usName', 'GATE SYSTEM', GETDATE(), '' ";
                $db->query($sql);
                $session->set($ses_data);
                switch (strtoupper($data['TypeUs'])){
                    case "POS1":
                        return redirect()->to(base_url('posAntrian'));
                        break;
                    case "POS2":
                        return redirect()->to(base_url('posAntrian'));
                        break;
                    case "POS3":
                        return redirect()->to(base_url('pos3'));
                        break;
                    case "POS4":
                        return redirect()->to(base_url('pos4'));
                        break;
                    case "CHECKER1":
                        return redirect()->to(base_url('check1'));
                        break;
                    case "CHECKER2":
                        return redirect()->to(base_url('check2'));
                        break;
                    case "BENGKEL":
                        return redirect()->to(base_url('bengkel'));
                        break;
                    default:
                        return redirect()->to(base_url('dashboard'));
                        break;
                }
            }else{
                $session->setFlashdata('msg', 'Wrong Password');
                return redirect()->to('/');
            }
        }else{
            $session->setFlashdata('msg', 'User Id not Found');
            return redirect()->to('/');
        }
    }

    public function logout()
    {   
        $db = \Config\Database::connect();
        $session = session();
        $usID = $session->get("user_id");

        $sql = "SELECT max(LogId) as id FROM INV_UserLog WHERE szUserId = '$usID' and szProjectName = 'GATE SYSTEM' ";
        $q = $db->query($sql);
        foreach ($q->getResult() as $row){
            $logId = $row->id;
            $sql = "UPDATE INV_UserLog SET [Log-Out] = GETDATE() WHERE LogId = '$logId' ";
            $db->query($sql);
        }
        $session->destroy();
        return redirect()->to('/');
    }
} 