<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index() {
        return "Nothing to do here";
    }

    public function getUserAdmin() {
        $user = User::where('role', 'admin')->get();
        return $user;
    }

    public function getCntNotification() {
        $cnt = Notification::where('to', Auth::user()->id)->where('seen', 'false')->count();
        return response()->json($cnt);
    }

    public function getNotificationList() {
        $data = Notification::where('to', Auth::user()->id)->orderBy('seen')->orderBy('updated_at', 'desc')->get();
        $data2 = [];
        $ids = [];
        foreach ($data as $d) {
            if (!$d->seen) array_push($ids, $d->id);
            $param['from'] = $d->notifFrom->name;
            $param['to'] = $d->notifto->name;
            $param['data_group'] = ucfirst($d->data_group);
            $param['result'] = str_replace('_', ' ', $d->result);
            $row['id'] = $d->id;
            $row['data_group'] = $d->data_group;
            $row['validation'] = $d->validation_id;
            $row['validation_param'] = $d->validation->data_detail;
            $row['type'] = $d->type;
            $row['msg'] = $this->genMessage($d->type, $param);
            $row['timestamp'] = $d->created_at;
            $row['seen'] = $d->seen;
            array_push($data2, $row);
        }
        // dd($data2);
        return view('notification.list', [
            'page_title' => trans('Daftar Notifikasi'),
            'breadcrumb' => trans('Notifikasi').'|'.trans('Daftar Notifikasi'),
            'data' => $data2,
            'ids' => implode(',', $ids),
        ]);
    }

    public function showDetail($id) {
        $data = Notification::find($id);
        return view('notification.detail', [
            'page_title' => trans('Detail Notifikasi'),
            'breadcrumb' => trans('Notifikasi').'|'.trans('Detail Notifikasi'),
            'data' => $data,
        ]);
    }

    public function setSeen(Request $request) {
        // dd($request);
        $ids = explode(',', $request->ids);
        if (count($ids)) {
            foreach ($ids as $id) {
                $update_data = array('seen' => true, 'seen_at' => now(), 'modified_by' => Auth::user()->username);
                Notification::find($id)->update($update_data);
            }
            return true;
        }
    }

    public function genMessage($type, $param) {
        switch ($type) {
            case 'insert':
                if ($param['data_group'] == 'Inbox')
                    $msg = '<i class="fas fa-info-circle text-primary"></i> ' . trans('Ada sebuah pesan dari pengunjung');
                else $msg = $param['from'] . ' ' . trans('menambahkan data') . ' ' . trans($param['data_group']);
                break;
            case 'update': $msg = $param['from'] . ' ' . trans('mengubah data') . ' ' . trans($param['data_group']); break;
            case 'delete': $msg = $param['from'] . ' ' . trans('menghapus data') . ' ' . trans($param['data_group']); break;
            case 'validate-insert':
                $msg = trans('Admin telah memvalidasi data #DataGroup# yang Anda masukkan. Hasil: #TheResult#');
                $msg = str_replace('#DataGroup#', trans($param['data_group']), str_replace('#TheResult#', trans($param['result']), $msg));
                break;
            case 'validate-update':
                $msg = trans('Admin telah memvalidasi data #DataGroup# yang Anda ubah. Hasil: #TheResult#');
                $msg = str_replace('#DataGroup#', trans($param['data_group']), str_replace('#TheResult#', trans($param['result']), $msg));
                break;
            case 'validate-delete':
                $msg = trans('Admin telah memvalidasi data #DataGroup# yang Anda hapus. Hasil: #TheResult#');
                $msg = str_replace('#DataGroup#', trans($param['data_group']), str_replace('#TheResult#', trans($param['result']), $msg));
                break;
        }
        return $msg;
    }

    public function genNotification($data_group, $type, $validation_id, $to = 0, $result = '') {
        // dd($param);
        // $param_dec = json_decode($param);
        if (in_array($type, ['insert','update','delete']))
            $recipient = User::where('role', 'admin')->select('id')->get();
        else $recipient = User::where('id', $to)->select('id')->get();
        // dd($recipient);
        // $msg = $this->genMessage($type);
        // $msg = str_replace('#User#', Auth::user()->name, $msg);
        // $msg = str_replace('#DataGroup#', $data_group, $msg);
        // $msg = str_replace('#TheResult#', $result, $msg);
        $msg = '-';
        foreach ($recipient as $r) {
            // dd($r);
            if ($data_group == 'inbox') {
                $data['from'] = 9999;
                $data['created_by'] = 'system';
                $data['modified_by'] = 'system';
            } else {
                $data['from'] = Auth::user()->id;
                $data['created_by'] = Auth::user()->username;
                $data['modified_by'] = Auth::user()->username;
            }
            $data['to'] = $r->id;
            $data['data_group'] = $data_group;
            $data['type'] = $type;
            $data['validation_id'] = $validation_id;
            $data['result'] = (strlen($result) ? $result : '-');
            $data['message'] = $msg;
            Notification::create($data);
        }
    }
}
