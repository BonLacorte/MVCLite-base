<?php
require_once __DIR__ . '/../models/UserModel.php'; 

class AuthController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        // If already logged in, redirect to dashboard
        if (isset($_SESSION['user'])) {
            header("Location: /home");
            exit;
        }

        $data = [
            'title' => 'Login Page'
        ];
        $this->view('login', $data);
    }

    public function loginPost()
    {
        $username = (string) ($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        $csrfToken = $_POST['csrf_token'] ?? '';

        //check token
        if (!Csrf::validate($csrfToken)) {
            echo "<script>
                    alert('Invalid CSRF token');
                    window.location.href = '/';
                </script>";
            exit;
        }
        Csrf::destroy();

        $user = $this->userModel->findByUsername($username);

        //// login failed
        if (!$user || !Crypto::passwordDecrypt($password, $user['password'])) {
            // login attempt counter, monitored in login page
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
            $_SESSION['last_attempt_time'] = time();

            $message = "Login failed: Invalid credentials";

            echo "<script>
                    alert('{$message}');
                    window.location.href = '/';
                </script>";
            exit;
        }

        if ($user['ncfrsreg'] == 'NO') {
            $message = "Login failed: User not authorized.";
            echo "<script>
                    alert('{$message}');
                    window.location.href = '/';
                  </script>";
            exit;
        }

        // After successful login
        session_regenerate_id(true); // important

        $_SESSION['user'] = [
            'userid'    => $user['userid'],
            'roleid'        => $user['roleid'], // check RoleMiddleware
            'permissions' => [], // optional for now
            'email'        => $user['email']
        ];

        // Reset attempts on successful login
        unset($_SESSION['login_attempts'], $_SESSION['last_attempt_time']);
        header("Location: /home");
        exit;
    }

    public function logout()
    {
        unset($_SESSION['user']);
        Csrf::destroy();
        session_destroy();
        header("Location: /");
        exit;
    }

    public function keepAlive()
    {
        session_start(); // This refreshes the session
        // Return nothing or a simple 200 status
    }
}


 // Dummy user DB
        // $users = [
        //     [
        //         'id' => 1,
        //         'username' => 'guest',
        //         'password' => Crypto::encrypt('guest123'), // encrypted
        //         'role' => 'GUEST',
        //         'scope' => 'GLOBAL',
        //         'region' => null,
        //         'permissions' => [],
        //         'name' => 'Guest User'
        //     ],
        //     [
        //         'id' => 2,
        //         'username' => 'encoder1',
        //         'password' => Crypto::encrypt('encoder123'),
        //         'role' => 'ENCODER',
        //         'scope' => 'GLOBAL',
        //         'region' => null,
        //         'permissions' => ['edit_post'],
        //         'name' => 'Encoder One'
        //     ]
        // ];

        // Find user
        // $user = null;
        // foreach ($users as $u) {
        //     if ($u['username'] === $username) {
        //         $user = $u;
        //         break;
        //     }
        // }

        // Set session
        // $_SESSION['user'] = $user;