<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Customer;
use PDF;

class TestController extends Controller
{

    public function index(){

        // die("hello");
        $data = [];


        $query = "SELECT * FROM mst_states WHERE is_deleted = 0";
        $data['state'] = DB::select($query);


        // echo '<pre>';
        //     print_r($data);
        //     echo '</pre>';
        //     die();
        return view('test')->with($data);
    }

    public function store(Request $request){



            $fname = $request->post('fname');
            $lname = $request->post('lname');
            $email = $request->post('email');
            $state = $request->post('state');
            $city = $request->post('city');

            // $details = new Customer()



            // Use the DB facade to execute a raw SQL insert statement with parameter binding
            $query = "INSERT INTO customer (first_name, last_name, email, state, city) VALUES (?, ?, ?, ?, ?)";
            $result = DB::insert($query, [$fname, $lname, $email, $state, $city]);


       if($result){
        return redirect('view')->with(['message' => 'Data saved successfully.']);
       }else{
        return redirect('view')->with(['message' => 'Something went wrong ']);
       }

    }

    public function get_city(Request $request)
    {
        $option_list = '<option value="" selected>--Select--</option>';
        if (request()->ajax()) {
            if ($request->get('state') != '') {
                $state = $request->get('state');


                $query = "SELECT a.district_id, a.district_name
                            FROM mst_districts AS a
                            WHERE a.is_deleted = 0
                            AND a.state_id = $state
                            ORDER BY a.district_name;
                            ";
                $state_list = DB::select($query);

                if (!empty($state_list)) {
                    foreach ($state_list as $state) {
                        $option_list .= '<option value="'. $state->district_id .'">'. $state->district_name.'</option>';
                    }
                }
            }
        }
        echo $option_list;
        exit;
    }

    public function view(Request $request){

        $data = [];

        $query ="SELECT b.district_name , COUNT(*) AS customer_count
                FROM customer AS a
                LEFT JOIN mst_districts AS b
                ON a.city = b.district_id
                GROUP BY b.district_name
                HAVING COUNT(*)>3
                ORDER BY customer_count DESC";
        $data['customer'] = DB::select($query);



        return view('view')->with($data);
    }

    public function export_pdf(){

        $data = [];

        $query ="SELECT b.district_name , COUNT(*) AS customer_count
                FROM customer AS a
                LEFT JOIN mst_districts AS b
                ON a.city = b.district_id
                GROUP BY b.district_name
                HAVING COUNT(*)>3
                ORDER BY customer_count DESC";
        $data['customer'] = DB::select($query);

        view()->share('data', $data);
        $pdf_doc = PDF::loadView('viewpdf', $data)->setPaper('a4', 'landscape');

        return $pdf_doc->download('viewpdf.pdf');
    }
}
