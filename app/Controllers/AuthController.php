<?php
require_once __DIR__ . '/../Helpers/Auth.php';
require_once __DIR__ . '/../Helpers/MailHelper.php';

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('UserModel');
    }

    // 1. Quên mật khẩu (Dùng dữ liệu mẫu, không gửi Gmail)
    public function forgotPassword() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');

            if ($email === '') {
                $error = 'Vui lòng nhập email tài khoản!';
            } elseif (!$this->userModel->findByEmail($email)) {
                $error = 'Không tìm thấy tài khoản với email này trong hệ thống!';
            } else {
                // Tạo mã OTP mẫu để test trên localhost
                $demoOtp = '123456';

                $_SESSION['demo_reset_email'] = $email;
                $_SESSION['demo_reset_otp']   = $demoOtp;
                $_SESSION['demo_reset_time']  = time();

                header('Location: /DOANBe1/auth/resetPassword?demo=1');
                exit;
            }
        }

        $this->view('auth/forgot_password', [
            'pageTitle' => 'Quên mật khẩu',
            'error'     => $error,
            'oldEmail'  => trim($_POST['email'] ?? '')
        ]);
    }

    // 2. Đặt lại mật khẩu bằng mã OTP mẫu
    public function resetPassword() {
        $error     = '';
        $demoEmail = $_SESSION['demo_reset_email'] ?? '';
        $demoOtp   = $_SESSION['demo_reset_otp'] ?? '123456';

        // Nếu chưa nhập email ở bước Quên mật khẩu thì quay lại bước 1
        if ($demoEmail === '' && empty($_POST)) {
            header('Location: /DOANBe1/auth/forgotPassword');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp             = trim($_POST['otp'] ?? '');
            $newPassword     = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if ($otp !== $demoOtp) {
                $error = 'Mã xác nhận không đúng! (Mã mẫu là: ' . $demoOtp . ')';
            } elseif (strlen($newPassword) < 6) {
                $error = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
            } elseif ($newPassword !== $confirmPassword) {
                $error = 'Mật khẩu xác nhận không khớp!';
            } else {
                $user = $this->userModel->findByEmail($demoEmail);
                if (!$user) {
                    $error = 'Không tìm thấy tài khoản với email: ' . $demoEmail;
                } elseif (password_verify($newPassword, $user['password'])) {
                    $error = 'Mật khẩu mới không được trùng với mật khẩu cũ!';
                } else {
                    // Truyền thẳng $newPassword (KHÔNG hash ở đây vì UserModel::updatePasswordByEmail đã tự hash)
                    $updated = $this->userModel->updatePasswordByEmail($demoEmail, $newPassword);

                    if ($updated) {
                        unset($_SESSION['demo_reset_email'], $_SESSION['demo_reset_otp'], $_SESSION['demo_reset_time']);
                        // Chuyển hướng (GET) về trang đăng nhập để tránh lỗi ERR_CACHE_MISS khi F5/Back
                        header('Location: /DOANBe1/auth/login?reset_success=1&email=' . urlencode($demoEmail));
                        exit;
                    } else {
                        $error = 'Cập nhật mật khẩu thất bại, vui lòng thử lại!';
                    }
                }
            }
        }

        $this->view('auth/reset_password', [
            'pageTitle' => 'Đặt lại mật khẩu',
            'error'     => $error,
            'success'   => '',
            'demoEmail' => $demoEmail,
            'demoOtp'   => $demoOtp
        ]);
    }

    // 3. Đăng nhập
    public function login() {
        if (Auth::check()) {
            header('Location: /DOANBe1/');
            exit;
        }

        $error    = '';
        $oldEmail = trim($_GET['email'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $oldEmail = $email;

            if ($email === '' || $password === '') {
                $error = 'Vui lòng nhập đầy đủ Email và mật khẩu!';
            } else {
                $user = $this->userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password'])) {
                    if ((int)($user['status'] ?? 1) === 0) {
                        $this->view('auth/login', [
                            'error'    => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên để được hỗ trợ!',
                            'oldEmail' => $email
                        ]);
                        return;
                    }

                    Auth::login($user);

                    if (Auth::isAdmin()) {
                        header('Location: /DOANBe1/admindashboard');
                    } else {
                        header('Location: /DOANBe1/');
                    }
                    exit;
                } else {
                    $error = 'Email hoặc mật khẩu không chính xác!';
                }
            }
        }

        $this->view('auth/login', [
            'error'    => $error,
            'oldEmail' => $oldEmail
        ]);
    }

    // 4. Đăng ký tài khoản
    public function register() {
        if (Auth::check()) {
            header('Location: /DOANBe1/');
            exit;
        }

        $error = '';
        $old   = [
            'name'  => '',
            'email' => '',
            'phone' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name            = trim($_POST['name'] ?? '');
            $email           = trim($_POST['email'] ?? '');
            $password        = trim($_POST['password'] ?? '');
            $confirmPassword = trim($_POST['confirm_password'] ?? '');
            $phone           = trim($_POST['phone'] ?? '');

            $old = [
                'name'  => $name,
                'email' => $email,
                'phone' => $phone
            ];

            if ($name === '' || $email === '' || $password === '') {
                $error = 'Vui lòng điền đầy đủ thông tin bắt buộc!';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Địa chỉ Email không đúng định dạng!';
            } elseif (strlen($password) < 6) {
                $error = 'Mật khẩu phải có ít nhất 6 ký tự!';
            } elseif (isset($_POST['confirm_password']) && $password !== $confirmPassword) {
                $error = 'Mật khẩu xác nhận không khớp!';
            } elseif ($this->userModel->findByEmail($email)) {
                $error = 'Email này đã được sử dụng!';
            } else {
                $success = $this->userModel->register([
                    'name'     => $name,
                    'email'    => $email,
                    'password' => $password,
                    'phone'    => $phone
                ]);

                if ($success) {
                    header('Location: /DOANBe1/auth/login?registered=1&email=' . urlencode($email));
                    exit;
                } else {
                    $error = 'Có lỗi xảy ra, vui lòng thử lại sau.';
                }
            }
        }

        $this->view('auth/register', [
            'error' => $error,
            'old'   => $old
        ]);
    }

    // 5. Đăng xuất
    public function logout() {
        Auth::logout();
        header('Location: /DOANBe1/');
        exit;
    }
}