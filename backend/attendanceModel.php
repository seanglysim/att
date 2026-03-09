<?php
   include('connection.php');
   include('getIPaddress.php');
   include('getLocation.php');
   require_once('systemInfo.php');
   require_once('locationModel.php');
   class Attendance  {
       private $date;
       private $user_id;
       private $location;
       private $device_name;
       private $date_clock_in;
       private $date_clock_out;
       private $work_time;
       private $note;
    public function List($data){
        try {
            $db = new Database();
            if ($db->error) {
                exit(json_encode(array('error' => 'Database connection error: ' . $db->error)));
            }
            
            $from = isset($data['from']) ? $data['from'] : '';
            $to = isset($data['to']) ? $data['to'] : '';
            $department = isset($data['department']) ? $data['department'] : '';
            
            $from = $db->mysqli->real_escape_string($from);
            $to = $db->mysqli->real_escape_string($to);
            $department = $db->mysqli->real_escape_string($department);
            
            if($department =='all'){
                $sql="SELECT * FROM  view_attendances_list  Where date  between '$from' and DATE_ADD('$to',INTERVAL 1 DAY)  ORDER BY date DESC";
            }else{
                $sql="SELECT * FROM  view_attendances_list  Where date  between '$from' and DATE_ADD('$to',INTERVAL 1 DAY) and depart_id='$department' ORDER BY date DESC";
            }
            $result = $db->mysqli->query($sql);
            if (!$result) {
                exit(json_encode(array('error' => 'Query failed: ' . $db->mysqli->error)));
            }
            
            $obj =[];
            while( $row = $result->fetch_assoc()){
               array_push($obj,$row);
            }
            if(empty($obj)){
                 exit(json_encode(array('data' =>'No record!' )));
            }
            
            $total_record = sizeof($obj);
            $per_page = isset($data['per_page']) ? $data['per_page'] : 15;
            $page_number= isset($data['page_number']) ? $data['page_number'] : 1;
            $initial_page = ($page_number-1) * $per_page; 
            $page = ceil($total_record/$per_page);
            if($department =='all'){
                $getStaffSql = "SELECT * FROM  view_attendances_list Where date  between '$from' and DATE_ADD('$to',INTERVAL 1 DAY)   ORDER BY date DESC LIMIT ".$initial_page.','.$per_page;
            }else{
                $getStaffSql = "SELECT * FROM  view_attendances_list Where date  between '$from' and DATE_ADD('$to',INTERVAL 1 DAY)  and depart_id='$department' ORDER BY date DESC LIMIT ".$initial_page.','.$per_page;
            }
            $result1 = $db->mysqli->query($getStaffSql);
            if (!$result1) {
                exit(json_encode(array('error' => 'Query failed: ' . $db->mysqli->error)));
            }
            
            $obj1 =[];
            while( $row1 = $result1->fetch_assoc()){
                array_push($obj1,$row1);
            }
            $dataPagination = [
                'page' =>$page,
                'page_number'=>$page_number,
                'per_page'=>$per_page
            ];
            $dataPage = array('data'=>$obj1 , 'paginate'=>$dataPagination);
            exit(json_encode($dataPage));
        } catch (Exception $e) {
            exit(json_encode(array('error' => 'Exception: ' . $e->getMessage())));
        }
    }
    public function ListToday(){
        $db = new Database();
        if ($db->error) {
            exit(json_encode(array('error' => 'Database connection error: ' . $db->error)));
        }
        $sql="SELECT * FROM  view_attendances_list  WHERE DATE(date)=CURDATE()  ORDER BY date DESC";
        $result = $db->mysqli->query($sql);
        if (!$result) {
            exit(json_encode(array('error' => 'Query failed: ' . $db->mysqli->error)));
        }
        $obj =[];
        while( $row = $result->fetch_assoc()){
           array_push($obj,$row);
        }
        if(empty($obj)){
             exit(json_encode(array('data' =>'No record!' )));
        }
        exit(json_encode($obj));
    }
    public function ClockIn($data){
        try {
            $id =  isset($data['user']) ? trim($data['user']) : '';
            $date =  isset($data['date']) ? trim($data['date']) : '';
            $location =  isset($data['location']) ? trim($data['location']) : '';
            $note =  isset($data['note']) ? trim($data['note']) : '';
            
            // Validate required fields
            if(empty($id)){
                 exit(json_encode(array('error' => 'User ID is required')));
            }
            if(empty($date)){
                 exit(json_encode(array('error' => 'Date is required')));
            }
            if(empty($location)){
                 exit(json_encode(array('error' => 'Location is required')));
            }
            
            // Remove checkmark if present (from QR scan)
            $location = trim(str_replace('✅', '', $location));
            
            // Simple device name
            $device_name = 'Web Browser';
            if(!empty($_SERVER['HTTP_USER_AGENT'])) {
                if(preg_match('/mobile/i', $_SERVER['HTTP_USER_AGENT'])) {
                    $device_name = 'Mobile Browser';
                }
            }

            $db = new Database();
            
            // Check database connection
            if ($db->error) {
                exit(json_encode(array('error' => 'Database connection error: ' . $db->error)));
            }
            
            if (!$db->mysqli || $db->mysqli->connect_error) {
                exit(json_encode(array('error' => 'MySQL connection failed')));
            }
            
            // Escape strings to prevent SQL injection
            $id = $db->mysqli->real_escape_string($id);
            $location = $db->mysqli->real_escape_string($location);
            $device_name = $db->mysqli->real_escape_string($device_name);
            $note = $db->mysqli->real_escape_string($note);
            $date = $db->mysqli->real_escape_string($date);
            
            $sql="INSERT INTO attendances (user_id, location, device_name, note, date, date_clock_in, date_clock_out, work_time) 
                  VALUES ('$id', '$location', '$device_name', '$note', '$date', '$date', NULL, NULL)";
            
            $result = $db->mysqli->query($sql);
            
            if($result){
                exit(json_encode(array('success' => true, 'message' => 'Clock in successful')));
            } else {
                exit(json_encode(array('error' => 'Database error: ' . $db->mysqli->error)));
            }
        } catch (Exception $e) {
            exit(json_encode(array('error' => 'Exception: ' . $e->getMessage())));
        }
    }
    public function ClockOut($data){
        try {
            $txn_id = isset($data['txn_id']) ? trim($data['txn_id']) : '';
            $id =  isset($data['user']) ? trim($data['user']) : '';
            $date =  isset($data['date']) ? trim($data['date']) : '';
            $date_clock_in =  isset($data['date']) ? trim($data['date']) : '';
            $location =  isset($data['location']) ? trim($data['location']) : '';
            $note =  isset($data['note']) ? trim($data['note']) : '';
            $date_clock_out = isset($data['date']) ? trim($data['date']) : '';
            $work_time = isset($data['work_time']) ? trim($data['work_time']) : '';
            
            $db = new Database();
            
            if ($db->error) {
                exit(json_encode(array('error' => 'Database connection error: ' . $db->error)));
            }
            
            if(!$txn_id){
                 exit(json_encode(array('error' =>'Transaction ID is required')));
            }
            if(!$date_clock_in){
                 exit(json_encode(array('error' =>'Date is required')));
            }
            if(!$id){
                 exit(json_encode(array('error' =>'User ID is required')));
            }
            if(!$date){
                 exit(json_encode(array('error' =>'Date is required')));
            }
            
            // Escape strings
            $txn_id = $db->mysqli->real_escape_string($txn_id);
            $location = $db->mysqli->real_escape_string($location);
            $note = $db->mysqli->real_escape_string($note);
            $work_time = $db->mysqli->real_escape_string($work_time);
            $date_clock_out = $db->mysqli->real_escape_string($date_clock_out);
            
            $sql=" UPDATE attendances SET location='$location',note ='$note',date_clock_out='$date_clock_out', work_time='$work_time' WHERE id =$txn_id";
            
            $result = $db->mysqli->query($sql);
            if($result){
                exit(json_encode(array('success' => true, 'message' => 'Clock out successful')));
            } else {
                exit(json_encode(array('error' => 'Database error: ' . $db->mysqli->error)));
            }
        } catch (Exception $e) {
            exit(json_encode(array('error' => 'Exception: ' . $e->getMessage())));
        }
    }
    public function Filter($data){
        try {
            $db = new Database();
            if ($db->error) {
                exit(json_encode(array('error' => 'Database connection error: ' . $db->error)));
            }
            
            $search = isset($data['search']) ? $data['search'] : '';
            $from = isset($data['from']) ? $data['from'] : '';
            $to = isset($data['to']) ? $data['to'] : '';
            $department = isset($data['department']) ? $data['department'] : '';
            
            $search = $db->mysqli->real_escape_string($search);
            $from = $db->mysqli->real_escape_string($from);
            $to = $db->mysqli->real_escape_string($to);
            $department = $db->mysqli->real_escape_string($department);

            if($department =='all'){
                $sql="SELECT * FROM  view_attendances_list   WHERE   date >= '$from' and date <='$to' AND name LIKE '%$search%' ";
            }else{
                $sql="SELECT * FROM  view_attendances_list   WHERE   date >= '$from' and date <='$to' AND name LIKE '%$search%' and depart_id='$department' ";
            }
            $result = $db->mysqli->query($sql);
            if (!$result) {
                exit(json_encode(array('error' => 'Query failed: ' . $db->mysqli->error)));
            }
            
            $obj =[];
            while( $row = $result->fetch_assoc()){
               array_push($obj,$row);
            }
            if(empty($obj)){
                 exit(json_encode(array('data' =>'No record!' )));
            }
            
            $total_record = sizeof($obj);
            $per_page = isset($data['per_page']) ? $data['per_page'] : 15;
            $page_number= isset($data['page_number']) ? $data['page_number'] : 1;
            $initial_page = ($page_number-1) * $per_page; 
            $page = ceil($total_record/$per_page);
            if($department =='all'){
               $getStaffSql = "SELECT * FROM  view_attendances_list WHERE   date >= '$from' and date <='$to' AND name LIKE '%$search%' ORDER BY date DESC LIMIT ".$initial_page.','.$per_page;
            }else{
                $getStaffSql = "SELECT * FROM  view_attendances_list WHERE   date >= '$from' and date <='$to' AND name LIKE '%$search%' and depart_id='$department'  ORDER BY date DESC LIMIT ".$initial_page.','.$per_page;
            }
            $result1 = $db->mysqli->query($getStaffSql);
            if (!$result1) {
                exit(json_encode(array('error' => 'Query failed: ' . $db->mysqli->error)));
            }
            
            $obj1 =[];
            while( $row1 = $result1->fetch_assoc()){
                array_push($obj1,$row1);
            }
            $dataPagination = [
                'page' =>$page,
                'page_number'=>$page_number,
                'per_page'=>$per_page
            ];
            $dataPage = array('data'=>$obj1 , 'paginate'=>$dataPagination);
            exit(json_encode($dataPage));
        } catch (Exception $e) {
            exit(json_encode(array('error' => 'Exception: ' . $e->getMessage())));
        }
    }
 }