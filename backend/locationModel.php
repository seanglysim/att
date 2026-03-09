<?php
   include('connection.php');
   
   class Location {
       private $id;
       private $name;
       private $description;
       private $ip_address;
       private $is_active;

    public function List($data = []){
        $db = new Database();
        $sql = "SELECT * FROM locations WHERE is_active=1 ORDER BY name ASC";
        $result = $db->mysqli->query($sql);
        $obj = [];
        while($row = $result->fetch_assoc()){
           array_push($obj, $row);
        }
        if(empty($obj)){
             $error = array('data' => 'No record!');
             exit(json_encode($error));
        }
        echo json_encode($obj);
    }

    public function Insert($data){
        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';
        $ip_address = $data['ip_address'] ?? '';
        
        if(empty($name) || empty($ip_address)){
            $error = array('error' => 'Name and IP address are required');
            exit(json_encode($error));
        }

        $db = new Database();
        // Check if IP already exists
        $checkIp = "SELECT * FROM locations WHERE ip_address='$ip_address'";
        $result = $db->mysqli->query($checkIp);
        if($result->num_rows > 0){
            $error = array('error' => 'This IP address is already registered');
            exit(json_encode($error));
        }
        
        $sql = "INSERT INTO locations (name, description, ip_address, is_active) VALUES ('$name', '$description', '$ip_address', 1)";
        $result = $db->mysqli->query($sql);
        echo json_encode(['success' => true]);
    }

    public function Edit($data){
        $db = new Database();
        $id = $data['id'] ?? 0;
        $sql = "SELECT * FROM locations WHERE id=$id";
        $result = $db->mysqli->query($sql);
        $row = $result->fetch_assoc();
        echo json_encode($row);
    }

    public function Update($data){
        $id = $data['id'] ?? 0;
        $name = $data['name'] ?? '';
        $description = $data['description'] ?? '';
        $ip_address = $data['ip_address'] ?? '';
        $is_active = $data['is_active'] ?? 1;
        
        if(empty($name) || empty($ip_address)){
            $error = array('error' => 'Name and IP address are required');
            exit(json_encode($error));
        }

        $db = new Database();
        $sql = "UPDATE locations SET name='$name', description='$description', ip_address='$ip_address', is_active=$is_active WHERE id=$id";
        $result = $db->mysqli->query($sql);
        echo json_encode(['success' => true]);
    }

    public function Delete($data){
        $id = $data['id'] ?? 0;
        if($id <= 0){
            $error = array('error' => 'Invalid ID');
            exit(json_encode($error));
        }

        $db = new Database();
        $sql = "DELETE FROM locations WHERE id=$id";
        $result = $db->mysqli->query($sql);
        echo json_encode(['success' => true]);
    }

    /**
     * Check if given IP is allowed (matches any active location IP)
     * Supports single IP and CIDR notation
     */
    public static function isIpAllowed($ip){
        // Direct database connection
        $db_host = 'localhost';
        $db_user = 'root';
        $db_pass = '';
        $db_name = 'staff_attendence';
        
        $conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);
        if ($conn->connect_error) {
            return ['allowed' => false, 'location_id' => null, 'location_name' => 'Database error'];
        }
        
        $sql = "SELECT * FROM locations WHERE is_active=1";
        $result = $conn->query($sql);
        
        if ($result) {
            while($row = $result->fetch_assoc()){
                if(self::ipInRange($ip, $row['ip_address'])){
                    $conn->close();
                    return ['allowed' => true, 'location_id' => $row['id'], 'location_name' => $row['name']];
                }
            }
        }
        
        $conn->close();
        return ['allowed' => false, 'location_id' => null, 'location_name' => null];
    }

    /**
     * Check if IP is in range (supports single IP or CIDR notation)
     */
    private static function ipInRange($ip, $range){
        // Single IP match
        if(strpos($range, '/') === false){
            return $ip === $range;
        }
        
        // CIDR notation
        list($subnet, $bits) = explode('/', $range);
        $ip = ip2long($ip);
        $subnet = ip2long($subnet);
        $mask = -1 << (32 - $bits);
        $subnet &= $mask;
        return ($ip & $mask) === $subnet;
    }
   }
?>
