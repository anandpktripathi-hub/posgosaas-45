<?php

namespace App\Http\Controllers;

use App\Models\Utility;
use Illuminate\Http\Request;

class ImportController extends Controller
{

    public function getTableWiseFields($table)
    {
        $error = '';
        switch ($table) {

            case 'vendors':
                $extraFields = ['id', 'is_active', 'created_by', 'created_at', 'updated_at'];
                // $tableFields = Utility::getTableFields(AttendanceEmployee::class, $extraFields);
                $tableFields = Utility::getTableFields($table, $extraFields);
                if ($tableFields['status']) {
                    // if (($key = array_search('employee_id', $tableFields['data'])) !== false) {
                    //     $tableFields['data'][$key] = 'employee_email';
                    // }
                    $route = "vendors.import.data";
                }
                break;
            case 'customers':
                $extraFields = ['id', 'is_active', 'created_by', 'created_at', 'updated_at'];
                // $tableFields = Utility::getTableFields(AttendanceEmployee::class, $extraFields);
                $tableFields = Utility::getTableFields($table, $extraFields);
                if ($tableFields['status']) {
                    // if (($key = array_search('employee_id', $tableFields['data'])) !== false) {
                    //     $tableFields['data'][$key] = 'employee_email';
                    // }
                    $route = "customer.import.data";
                }
                break;
            default :
                $error = 'Something went wrong!';
                $tableFields['status'] = false;
                break;
        }


        if ($tableFields['status']) {
            $fields = $tableFields['data'];
        } else {
            $error = $tableFields['message'];
        }
        return [
            'route' => $route,
            'fields' => $fields,
            'error' => $error,
        ];
    }

    public function fileImport(Request $request)
    {

        session_start();

        $error = '';

        $html = '';

        $fields = [];
        $route = '';

        if ($request->file->getClientOriginalName() != '') {
            $file_array = explode(".", $request->file->getClientOriginalName());

            $extension = end($file_array);
            if ($extension == 'csv') {
                $file_data = fopen($request->file->getRealPath(), 'r');
                $file_header = fgetcsv($file_data);

                $tableFields = $this->getTableWiseFields($request->table);
                if ($tableFields['error'] != '') {
                    $error = $tableFields['error'];
                } else {
                    $fields = $tableFields['fields'];
                }

                $limit = 0;
                while (($row = fgetcsv($file_data)) !== false) {
                    $limit++;
                    $html .= '<tr>';
                    for ($count = 0; $count < count($row); $count++) {
                        $html .= '<td>' . $row[$count] . '</td>';
                    }
                    $html .= '</tr>';
                    $temp_data[] = $row;
                }

                $_SESSION['file_data'] = $temp_data;
            } else {
                $error = 'Only <b>.csv</b> file allowed';
            }
        } else {

            $error = 'Please Select CSV File';
        }
        $output = array(
            'error' => $error,
            'output' => $html,
            'fields' => $fields,
        );

        return json_encode($output);


    }

    public function fileImportModal(Request $request)
    {
        $fields = [];
        $route  = '';
        $tableFields = $this->getTableWiseFields($request->table);
        if ($tableFields['error'] != '') {
            $error = $tableFields['error'];
        } else {
            $fields = json_encode($tableFields['fields']);
            $route = $tableFields['route'];
        }
        return view('import.import_modal', compact('fields', 'route'));
    }

}
