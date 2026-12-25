<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class SupportController extends Controller {
    private $supportModel;

    public function __construct() {
        $this->supportModel = $this->model('SupportModel');
    }

    // Trang gửi yêu cầu hỗ trợ & xem phản hồi: GET/POST /support
    public function index() {
        $user   = $_SESSION['user'] ?? null;
        $userId = $user['id'] ?? null;
        $error  = '';
        $success = '';

        // 1. Xử lý khi khách hàng bấm nút "Gửi yêu cầu hỗ trợ" (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = trim($_POST['customer_name'] ?? $_POST['name'] ?? '');
            $email   = trim($_POST['customer_email'] ?? $_POST['email'] ?? '');
            $phone   = trim($_POST['customer_phone'] ?? $_POST['phone'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if ($name === '' || $email === '' || $subject === '' || $message === '') {
                $error = 'Vui lòng điền đầy đủ các thông tin bắt buộc (*)!';
            } else {
                $created = $this->supportModel->createTicket([
                    'user_id'        => $userId,
                    'customer_name'  => $name,
                    'customer_email' => $email,
                    'customer_phone' => $phone,
                    'subject'        => $subject,
                    'message'        => $message
                ]);

                if ($created) {
                    // Chuyển hướng (GET) về trang 1 để tránh gửi lại form khi F5
                    header('Location: /DOANBe1/support?sent=1');
                    exit;
                } else {
                    $error = 'Gửi yêu cầu thất bại, vui lòng thử lại!';
                }
            }
        }

        if (isset($_GET['sent'])) {
            $success = 'Gửi yêu cầu hỗ trợ thành công! Chúng tôi sẽ phản hồi sớm nhất.';
        }

        // 2. Lấy lịch sử yêu cầu hỗ trợ có phân trang (5 yêu cầu / trang)
        $limit        = 5;
        $page         = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $totalRecords = 0;
        $totalPages   = 1;
        $myTickets    = [];

        if ($userId) {
            $totalRecords = $this->supportModel->countTicketsByUser($userId);
            $totalPages   = max(1, (int)ceil($totalRecords / $limit));

            if ($page > $totalPages) {
                $page = $totalPages;
            }

            $offset    = ($page - 1) * $limit;
            $myTickets = $this->supportModel->getTicketsByUser($userId, $limit, $offset);
        }

        $this->view('support/index', [
            'pageTitle'    => 'Trung tâm Hỗ trợ khách hàng & Kỹ thuật',
            'user'         => $user,
            'myTickets'    => $myTickets,
            'successMsg'   => $success,
            'errorMsg'     => $error,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'totalRecords' => $totalRecords
        ]);
    }
}