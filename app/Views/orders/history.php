<?php
/**
 * @var string $pageTitle
 * @var array $orders
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<h2><?= htmlspecialchars($pageTitle ?? 'Lịch sử mua hàng & Thuê thiết bị') ?></h2>

<style>
    table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    th, td { padding: 12px 15px; border-bottom: 1px solid #eee; text-align: left; }
    th { background: #34495e; color: white; }
    .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; color: white; font-weight: bold; }
    .bg-pending { background: #f39c12; }
    .bg-approved { background: #2980b9; }
    .bg-shipping { background: #8e44ad; }
    .bg-completed { background: #27ae60; }
    .bg-cancelled { background: #c0392b; }
    .btn-detail { padding: 6px 12px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; }
    /* Cho phép cuộn ngang nếu màn hình nhỏ, tránh vỡ layout */
.table-responsive {
    width: 100%;
    overflow-x: auto;
}

/* Chống xuống dòng cho toàn bộ tiêu đề và các cột ngắn */
table th,
table td:nth-child(1), /* Mã đơn */
table td:nth-child(2), /* Hình thức */
table td:nth-child(3), /* Tổng tiền */
table td:nth-child(5), /* Trạng thái đơn hàng */
table td:nth-child(6), /* Ngày đặt */
table td:nth-child(7)  /* Thao tác */ {
    white-space: nowrap;
}

/* Căn giữa nút và badge cho đẹp, không bị cắt chữ */
table th {
    padding: 14px 16px;
}
table td {
    padding: 12px 16px;
    vertical-align: middle;
}

/* Riêng nút Xem chi tiết */
table td:nth-child(7) a,
table td:nth-child(7) button,
.btn-detail {
    display: inline-block;
    white-space: nowrap;
    padding: 7px 14px;
    border-radius: 6px;
    text-align: center;
}

/* Cột Thanh toán (cột 4) có thể cho rộng hơn một chút */
table td:nth-child(4) {
    min-width: 240px;
}
</style>

<?php if (!empty($orders)): ?>
    <table>
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Hình thức</th>
                <th>Tổng tiền</th>
                <th>Thanh toán</th>
                <th>Trạng thái đơn hàng</th>
                <th>Ngày đặt</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><strong>#<?= $o['id'] ?></strong></td>
                    <td>
                        <?php if ($o['order_type'] === 'rent'): ?>
                            <span style="color: #e67e22; font-weight: bold;">Thuê thiết bị</span>
                        <?php else: ?>
                            <span style="color: #2980b9; font-weight: bold;">Mua hàng</span>
                        <?php endif; ?>
                    </td>
                    <td><strong style="color: #c0392b;"><?= number_format($o['total_price']) ?> VNĐ</strong></td>
                    <td><?= htmlspecialchars($o['payment_method']) ?></td>
                    <td>
                        <?php 
                            $statusMap = [
                                'pending'   => ['Chờ duyệt', 'bg-pending'],
                                'approved'  => ['Đã duyệt', 'bg-approved'],
                                'shipping'  => ['Đang giao / Cho thuê', 'bg-shipping'],
                                'completed' => ['Hoàn thành', 'bg-completed'],
                                'cancelled' => ['Đã hủy', 'bg-cancelled']
                            ];
                            $st = $statusMap[$o['status']] ?? [$o['status'], 'bg-pending'];
                        ?>
                        <span class="badge <?= $st[1] ?>"><?= $st[0] ?></span>
                    </td>
                    <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                    <td>
                        <a href="/DOANBe1/order/detail/<?= $o['id'] ?>" class="btn-detail">Xem chi tiết</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <div style="background: white; padding: 30px; text-align: center; border-radius: 8px; margin-top: 20px;">
        <p>Bạn chưa có đơn đặt mua hoặc thuê thiết bị nào.</p>
        <a href="/DOANBe1/product" style="color: #3498db; text-decoration: none; font-weight: bold; margin-top: 10px; display: inline-block;">Khám phá danh sách thiết bị →</a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>