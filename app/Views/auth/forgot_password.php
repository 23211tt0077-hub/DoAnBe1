<?php
/**
 * @var string $error
 * @var string $oldEmail
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu — ChoThueThietBi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 48%, #e0f2fe 100%);
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .auth-wrapper {
            width: 100%;
            max-width: 960px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.02fr 1.18fr;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.12), 0 4px 16px rgba(15, 23, 42, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.9);
        }
        .brand-panel {
            position: relative;
            background: linear-gradient(155deg, #0f172a 0%, #1e3a5f 55%, #1d4ed8 100%);
            color: #ffffff;
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        .brand-panel::before,
        .brand-panel::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        .brand-panel::before {
            width: 280px;
            height: 280px;
            top: -90px;
            right: -90px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, rgba(56, 189, 248, 0) 70%);
        }
        .brand-panel::after {
            width: 240px;
            height: 240px;
            bottom: -80px;
            left: -70px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.22) 0%, rgba(249, 115, 22, 0) 70%);
        }
        .brand-top { position: relative; z-index: 1; }
        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            font-weight: 800;
            font-size: 20px;
            letter-spacing: 0.3px;
            margin-bottom: 34px;
        }
        .brand-logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }
        .brand-panel h1 {
            font-size: 27px;
            line-height: 1.3;
            font-weight: 700;
            margin-bottom: 14px;
        }
        .brand-panel p.lead {
            font-size: 14.5px;
            line-height: 1.65;
            color: #cbd5e1;
            margin-bottom: 28px;
        }
        .feature-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .feature-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13.5px;
            line-height: 1.5;
            color: #e2e8f0;
        }
        .feature-icon {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .brand-bottom {
            position: relative;
            z-index: 1;
            margin-top: 32px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }
        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #bae6fd;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: color 0.2s, transform 0.2s;
        }
        .back-home:hover { color: #ffffff; transform: translateX(-2px); }

        .form-panel {
            padding: 44px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-header { margin-bottom: 26px; }
        .form-badge {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #d97706;
            background: #fffbeb;
            padding: 5px 11px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .form-header h2 {
            font-size: 25px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .form-header p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.55;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 20px;
        }
        .alert svg { flex-shrink: 0; margin-top: 1px; }
        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .form-group { margin-bottom: 18px; }
        label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }
        .req { color: #ef4444; }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-icon {
            position: absolute;
            left: 13px;
            color: #94a3b8;
            display: inline-flex;
            pointer-events: none;
        }
        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14.5px;
            color: #0f172a;
            background: #f8fafc;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .input-wrap input:focus {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        }
        .input-wrap input::placeholder { color: #94a3b8; }

        .btn-primary {
            width: 100%;
            padding: 13px 18px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25);
            transition: transform 0.15s, box-shadow 0.2s, opacity 0.2s;
            margin-top: 4px;
            text-decoration: none;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 22px rgba(37, 99, 235, 0.32);
        }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

        .hint-note {
            margin-top: 14px;
            padding: 12px 14px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            font-size: 12.8px;
            color: #475569;
            line-height: 1.55;
        }

        .auth-footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }
        .auth-footer a {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-footer a:hover { text-decoration: underline; }

        @media (max-width: 820px) {
            .auth-wrapper { grid-template-columns: 1fr; max-width: 480px; }
            .brand-panel { padding: 30px 26px; }
            .feature-list { display: none; }
            .brand-bottom { margin-top: 16px; padding-top: 14px; }
            .form-panel { padding: 30px 24px; }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <!-- Cột trái: Thương hiệu -->
        <aside class="brand-panel">
            <div class="brand-top">
                <a href="/DOANBe1/" class="brand-logo">
                    <span class="brand-logo-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </span>
                    <span>ChoThueThietBi</span>
                </a>
                <h1>Khôi phục quyền truy cập nhanh chóng</h1>
                <p class="lead">Nhập đúng email tài khoản đã đăng ký. Ở chế độ kiểm thử (localhost), hệ thống sẽ cấp mã xác nhận mẫu để bạn đặt lại mật khẩu ngay lập tức.</p>

                <ul class="feature-list">
                    <li>
                        <span class="feature-icon">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        <span>Không cần cấu hình gửi Gmail thật khi chạy thử nghiệm</span>
                    </li>
                    <li>
                        <span class="feature-icon">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        <span>Tự động kiểm tra email tồn tại trong cơ sở dữ liệu</span>
                    </li>
                    <li>
                        <span class="feature-icon">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        <span>Ngăn đặt lại mật khẩu trùng với mật khẩu cũ hiện tại</span>
                    </li>
                </ul>
            </div>

            <div class="brand-bottom">
                <a href="/DOANBe1/" class="back-home">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    <span>Quay lại trang chủ</span>
                </a>
            </div>
        </aside>

        <!-- Cột phải: Form quên mật khẩu -->
        <main class="form-panel">
            <div class="form-header">
                <span class="form-badge">Khôi phục mật khẩu</span>
                <h2>Quên mật khẩu?</h2>
                <p>Nhập địa chỉ Email đã đăng ký tài khoản để chuyển sang bước xác nhận OTP mẫu và đặt lại mật khẩu mới.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form action="/DOANBe1/auth/forgotPassword" method="POST" id="forgotForm">
                <div class="form-group">
                    <label for="forgot-email">Địa chỉ Email đã đăng ký <span class="req">*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </span>
                        <input id="forgot-email" type="email" name="email" value="<?= htmlspecialchars($oldEmail ?? '') ?>" placeholder="example@gmail.com" autocomplete="email" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary" id="submitForgotBtn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    <span id="submitForgotText">Tiếp tục đặt lại mật khẩu</span>
                </button>
            </form>

            <div class="hint-note">
                <strong>Lưu ý:</strong> Chế độ test localhost sẽ chuyển thẳng sang trang nhập mã xác nhận mẫu (<strong>123456</strong>), không gửi email về Gmail.
            </div>

            <div class="auth-footer">
                Nhớ lại mật khẩu rồi? <a href="/DOANBe1/auth/login">Quay lại Đăng nhập</a>
            </div>
        </main>
    </div>

    <script>
        (function() {
            var form = document.getElementById('forgotForm');
            var btn  = document.getElementById('submitForgotBtn');
            var text = document.getElementById('submitForgotText');
            if (!form || !btn) return;

            form.addEventListener('submit', function() {
                btn.disabled = true;
                if (text) text.textContent = 'Đang xử lý...';
            });
        })();
    </script>
</body>
</html>