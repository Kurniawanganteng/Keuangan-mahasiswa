<?php
    class User extends Base{
        function __construct($pdo)
        {
            $this->pdo = $pdo;
        }   

        // Removes extra space and html code from input
        public function checkInput($var)
        {
            $var = htmlspecialchars($var);
            $var = trim($var);
            $var = stripslashes($var);
            return $var;
        }

        // Logs a user in
        public function login($email_or_username, $password) 
        {
            $stmt = $this->pdo->prepare("SELECT UserId, Password FROM user WHERE Username = :id1 OR Email = :id2");
            $stmt->bindParam(":id1", $email_or_username, PDO::PARAM_STR);
            $stmt->bindParam(":id2", $email_or_username, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_OBJ);
            
            if($user)
            {
                $stored_hash = $user->Password;
                $authenticated = false;
                $needs_rehash = false;

                // Check if it's the new password_hash format
                if (password_get_info($stored_hash)['algo'] !== 0) {
                    if (password_verify($password, $stored_hash)) {
                        $authenticated = true;
                        // Rehash if needed (standards change)
                        if (password_needs_rehash($stored_hash, PASSWORD_DEFAULT)) {
                            $needs_rehash = true;
                        }
                    }
                } else {
                    // Legacy md5 check
                    if ($stored_hash === md5($password)) {
                        $authenticated = true;
                        $needs_rehash = true; // Migrate to new hash format
                    }
                }

                if ($authenticated) {
                    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - User::login SUCCESS for: $email_or_username (ID: " . $user->UserId . ")\n", FILE_APPEND);
                    if ($needs_rehash) {
                        $new_hash = password_hash($password, PASSWORD_DEFAULT);
                        $update = $this->pdo->prepare("UPDATE user SET Password = :password WHERE UserId = :userId");
                        $update->bindParam(":password", $new_hash, PDO::PARAM_STR);
                        $update->bindParam(":userId", $user->UserId, PDO::PARAM_INT);
                        $update->execute();
                    }

                    $_SESSION['UserId'] = $user->UserId;
                    header("Location: " . BASE_URL . "templates/3-Dashboard.php");
                    exit();
                } else {
                    file_put_contents('debug.log', date('Y-m-d H:i:s') . " - User::login PASSWORD_VERIFY FAILED for: $email_or_username\n", FILE_APPEND);
                }
            } else {
                file_put_contents('debug.log', date('Y-m-d H:i:s') . " - User::login USER_NOT_FOUND for: $email_or_username\n", FILE_APPEND);
            }
            
            return false;
        }

        // Registers a new user
        public function register($first_name, $last_name, $email, $password)
        {
            $fullname = $first_name . " " . $last_name;
            $username = strtolower($first_name . $last_name . rand(10, 99)); // Generate simple username
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $photo = "static/images/userlogo.png"; // Default photo relative to root

            $stmt = $this->pdo->prepare("INSERT INTO user (Full_Name, Email, Username, Password, Photo, RegDate) VALUES (:fullname, :email, :username, :password, :photo, NOW())");
            
            $stmt->bindParam(":fullname", $fullname, PDO::PARAM_STR);
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->bindParam(":password", $hash, PDO::PARAM_STR);
            $stmt->bindParam(":photo", $photo, PDO::PARAM_STR);
            
                if($stmt->execute()){
                // Auto login after registration
                $user_id = $this->pdo->lastInsertId();
                file_put_contents('debug.log', date('Y-m-d H:i:s') . " - User::register SUCCESS for: $email (New ID: $user_id)\n", FILE_APPEND);
                $_SESSION['UserId'] = $user_id;
                return true;
            } else {
                file_put_contents('debug.log', date('Y-m-d H:i:s') . " - User::register EXECUTE FAILED for: $email\n", FILE_APPEND);
                return false;
            }
        }

        // Checks if email already exists
        public function checkEmail($email)
        {
            $stmt = $this->pdo->prepare("SELECT UserId FROM user WHERE Email = :email");
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_OBJ);
            $count = $stmt->rowCount();
            if($count>0)
            {
                return true;
            }
            else
            {
                return false;
            }
        }

        // Checks if username already exists
        public function checkUsername($username)
        {
            $stmt = $this->pdo->prepare("SELECT UserId FROM user WHERE Username = :username");
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_OBJ);
            $count = $stmt->rowCount();
            if($count>0)
            {
                return true;
            }
            else
            {
                return false;
            }
        }

        // Returns the path of profile picture from database by user id
        public function Photofetch($UserId) {
            $stmt = $this->pdo->prepare("SELECT Photo FROM user WHERE UserId = :UserId");
            $stmt->bindParam(":UserId", $UserId, PDO::PARAM_INT);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_OBJ);
            return $user->Photo;
        }

        
        // Logs a user out
        public function logout()
        {
            // Unset all session values
            $_SESSION = array();

            // destroy the session cookie if it exists
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }

            // Destroy the session
            session_destroy();
            
            // Redirect should be handled by the controller/view calling this method
            // to separate concerns (SRP)
        }

        // Checks if a user is logged in
        public function loggedIn() 
        {
            if (isset($_SESSION['UserId'])) {
              return true;
            } 
            return false;
        }

        // Returns a user's entire data
        public function userData($user_id) {
            $stmt = $this->pdo->prepare("SELECT * FROM user WHERE UserId = :user_id");
            $stmt->bindParam(":user_id", $user_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        }

        public function updateUserData($userId, $fullname, $username, $email, $photo = null) {
            $sql = "UPDATE user SET Full_Name = :fullname, Username = :username, Email = :email";
            
            if($photo != null) {
                $sql .= ", Photo = :photo";
            }
            
            $sql .= " WHERE UserId = :userId";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(":fullname", $fullname, PDO::PARAM_STR);
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
            
            if($photo != null) {
                $stmt->bindParam(":photo", $photo, PDO::PARAM_STR);
            }
            
            return $stmt->execute();
        }

    }