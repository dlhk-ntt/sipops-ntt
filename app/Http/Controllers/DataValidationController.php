<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Article;
use App\Models\Commodity;
use Illuminate\Http\Request;
use App\Models\DataValidation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NotificationController;
use App\Models\Gallery;

class DataValidationController extends Controller
{
    public function genDataValidation($data_group, $type, $param) {
        $notif = new NotificationController();
        $data['data_group'] = $data_group;
        $data['type'] = $type;
        $data['data_detail'] = $param;
        $data['user_input'] = Auth::user()->id;
        $data['inputted_at'] = now();
        $data['status'] = 'new';
        $data['created_by'] = Auth::user()->username;
        $data['modified_by'] = Auth::user()->username;
        $id_validation = DataValidation::create($data)->id;
        $notif->genNotification($data_group, $type, $id_validation);
    }

    public function index() {
        return view('admin.validation.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Validasi Data'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'validation',
            'data' => DataValidation::orderByRaw("CASE status WHEN 'new' THEN 1 WHEN 'approved' THEN 2 WHEN 'unapproved' THEN 3 END ASC")->orderBy('inputted_at', 'DESC')->paginate(10),
        ]);
    }

    public function detail($id) {
        $data = DataValidation::find($id);
        return view('admin.validation.detail', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Detail Validasi Data'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'validation',
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id) {
        $notif = new NotificationController();
        // dd($request);
        try{
            $processed_data = DataValidation::find($id);
            $vdata['status'] = $request->submit_type;
            $vdata['validator'] = Auth::user()->id;
            $vdata['validated_at'] = now();
            $vdata['modified_by'] = Auth::user()->username;
            $data = json_decode($processed_data->data_detail);
            switch($processed_data->data_group) {
                case 'tabular': $model = DB::table($data->table); break;
                case 'artikel': $model = new Article(); break;
                case 'komoditas': $model = new Commodity(); break;
                case 'galeri': $model = new Gallery(); break;
            }
            if ($request->submit_type == 'approved') {
                switch($processed_data->type) {
                    case 'insert':
                        // $data_insert = (array) $data->detail;
                        // $data_insert['status'] = 'published';
                        // $data_insert['published_at'] = now();
                        // if ($processed_data->data_group == 'tabular')
                        //     $model->insert($data_insert);
                        // else $model->create($data_insert);
                        $data_id = $data->id;
                        // $data_update = (array) $data->detail;
                        $data_update['status'] = 'published';
                        $data_update['published_at'] = now();
                        $data_update['modified_by'] = Auth::user()->username;
                        $data_update['modified_date'] = now();
                        // unset($data_update['created_by']);
                        // unset($data_update['created_date']);
                        if ($processed_data->data_group == 'tabular')
                            $model->where('id', $data_id)->update($data_update);
                        else $model->find($data_id)->update($data_update);
                        break;
                    case 'update':
                        $data_id = $data->id;
                        $data_update = (array) $data->detail;
                        if ($processed_data->data_group == 'tabular')
                            $model->where('id', $data_id)->update($data_update);
                        else $model->find($data_id)->update($data_update);
                        break;
                    case 'delete':
                        $data_id = $data->id;
                        if ($processed_data->data_group == 'tabular')
                            $model->delete($data_id);
                        else $model->destroy($data_id);
                        break;
                }
            }
            DataValidation::find($id)->update($vdata);
            $notif->genNotification($processed_data->data_group, 'validate-' . $processed_data->type, $id, $processed_data->user_input, ($request->submit_type == 'approved' ? 'Disetujui' : 'Tidak_Disetujui'));
            return redirect('/admin/validation')->with('successMsg', trans('Berhasil mengubah status validasi data'));
        } catch (Exception $e) {
            dd($e);
        }
    }
}
