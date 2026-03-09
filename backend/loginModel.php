<?php
   session_start();
   include('connection.php');
   class Login {
       private $name;
       private $password;

    public function __construct($data = null){
        if($data) {
            $this->login($data);
        }
    }

    public function login($data){
        $name = isset($data['email']) ? trim($data['email']) : '';
        $password = isset($data['password']) ? trim($data['password']) : '';
 
        $db = new Database();
        
        // Check for database connection error
        if ($db->error) {
            exit(json_encode(['error' => $db->error]));
        }
        
        if(empty($name)){
             $errorr =  array('error' =>'This username or email is not exist ' );
            exit(json_encode($errorr));
        }
        if(empty($password)){
            $errorr =  array('error' =>'This password is not exist ' );
            exit(json_encode($errorr));
        } 
        
        $sql="SELECT * FROM view_staff_list WHERE email=? AND password=? AND status=1";
        $stmt = $db->mysqli->prepare($sql);
        
        if(!$stmt){
            $errorr =  array('error' =>'Database query error: ' . $db->mysqli->error);
            exit(json_encode($errorr));
        }
        
        $stmt->bind_param("ss", $name, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $row = $result->fetch_assoc();
        if($row==null){
            $errorr =  array('error' =>'This username or password is not exist ' );
            exit(json_encode($errorr));
        }
        
        $_SESSION['users'] =$row['name'];
        $_SESSION['role'] =$row['role'];
        $_SESSION['userid'] =$row['id'];
        $_SESSION['department'] =$row['depart_name'];
        $_SESSION['department_code'] =$row['code_name'];
        $_SESSION['email'] =$row['email'];
        $_SESSION['phone'] =$row['phone'];

        echo json_encode($row);
        exit;
    }
    public function Logout(){
        // Clear session data and destroy the session, also remove session cookie
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'], $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        $message =  array('message' =>'logout successful');
        echo json_encode($message);
    }
    
 }
