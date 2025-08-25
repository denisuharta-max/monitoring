<?php
    // Memulai sesi di paling atas sebelum output apapun
    session_start();

    // Sertakan file koneksi database Anda
    include "service/database.php";

    // Inisialisasi variabel pesan
    $message = "";
    $message_class = ""; // Class untuk styling (success/error)

    // Jika pengguna sudah login, arahkan ke dashboard
    if(isset($_SESSION["is_login"])) {
        header("location: monitoring.php");
        exit();
    }

    // --- LOGIKA REGISTRASI ---
    if(isset($_POST['register'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        $hash_password = hash("sha256", $password);
        
        $sql = "INSERT INTO pengguna (username, password) VALUES (?, ?)";
        $stmt = $db->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ss", $username, $hash_password);
            if ($stmt->execute()) {
                $message = "Pendaftaran berhasil! Silakan login.";
                $message_class = 'success';
            } else {
                if ($db->errno == 1062) { // Error code for duplicate entry
                    $message = "Username sudah digunakan, silakan ganti yang lain.";
                } else {
                    $message = "Pendaftaran gagal, terjadi kesalahan pada server.";
                }
                $message_class = 'error';
            }
            $stmt->close();
        } else {
            $message = "Terjadi kesalahan pada sistem. Silakan coba lagi.";
            $message_class = 'error';
        }
    }

    // --- LOGIKA LOGIN ---
    if(isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        $hash_password = hash('sha256', $password); 

        $sql = "SELECT * FROM pengguna WHERE username = ? AND password = ?";
        $stmt = $db->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ss", $username, $hash_password);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows > 0) {
                $data = $result->fetch_assoc();
                $_SESSION["username"] = $data["username"];
                $_SESSION["is_login"] = true;
                header("location: monitoring.php");
                exit();
            } else {
                $message = "Username atau password yang Anda masukkan salah.";
                $message_class = 'error';
            } 
            $stmt->close();
        } else {
            $message = "Terjadi kesalahan pada sistem. Silakan coba lagi.";
            $message_class = 'error';
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentikasi - Tecton</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        :root {
            --primary-color: #00a99d;
            --login-btn-color: #007bff;
            --login-btn-hover: #0056b3;
            --register-btn-color: #28a745;
            --register-btn-hover: #218838;
            --light-gray-bg: #f3f4f6;
            --border-color: #e5e7eb;
            --text-dark: #1f2937;
            --text-secondary: #6b7280;
            --success-bg: #e6ffed;
            --success-border: #a3d9b3;
            --success-text: #1e462b;
            --error-bg: #ffebee;
            --error-border: #c88a8a;
            --error-text: #c62828;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { height: 100%; font-family: 'Poppins', sans-serif; background-color: #ffffff; }
        .container { display: flex; width: 100%; min-height: 100vh; }
        .auth-section { width: 50%; padding: 40px 60px; display: flex; flex-direction: column; justify-content: center; }
        .image-section { width: 50%; background-image: url('https://ptsp.bmkg.go.id/resources/themes/frontend_ptsp/images/icons/katalog.png'); background-size: cover; background-position: center; }
        
        /* Header & Stepper Styles */
        .auth-header { margin-bottom: 3rem; }
        .logo { display: flex; align-items: center; font-weight: 700; font-size: 1.8rem; color: var(--primary-color); margin-bottom: 2.5rem; }
        .logo svg { height: 35px; width: auto; margin-right: 12px; }
        .stepper { display: flex; gap: 2rem; }
        .step { display: flex; align-items: center; color: var(--text-secondary); opacity: 0.6; }
        .step.active { opacity: 1; }
        .step-number { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; margin-right: 1rem; background-color: var(--light-gray-bg); }
        .step.active .step-number { background-color: var(--primary-color); color: white; }
        .step-label strong { display: block; font-weight: 600; color: var(--text-dark); }
        .step-label span { font-size: 0.8rem; }

        /* Form Styles */
        .auth-form h1 { font-size: 1.75rem; font-weight: 600; color: var(--text-dark); margin-bottom: 1rem; }
        .auth-form p { color: var(--text-secondary); margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.9rem; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background-color: var(--light-gray-bg); font-family: 'Poppins', sans-serif; font-size: 1rem; }
        .form-group input:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 2px rgba(0, 169, 157, 0.2); }
        .switch-link { text-align: center; margin-top: 2rem; font-size: 0.9rem; }
        .switch-link a { color: var(--primary-color); text-decoration: none; font-weight: 500; }
        .switch-link a:hover { text-decoration: underline; }
        .submit-btn { width: 100%; padding: 14px; border: none; border-radius: 8px; color: white; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background-color 0.3s ease; margin-top: 1rem; }
        .login-btn { background-color: var(--login-btn-color); }
        .login-btn:hover { background-color: var(--login-btn-hover); }
        .register-btn { background-color: var(--register-btn-color); }
        .register-btn:hover { background-color: var(--register-btn-hover); }
        .message-box { padding: 12px; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.9rem; border: 1px solid transparent; }
        .message-box.success { color: var(--success-text); background-color: var(--success-bg); border-color: var(--success-border); }
        .message-box.error { color: var(--error-text); background-color: var(--error-bg); border-color: var(--error-border); }
        
        @media (max-width: 768px) {
            .container { flex-direction: column-reverse; }
            .auth-section, .image-section { width: 100%; }
            .image-section { min-height: 250px; }
            .auth-section { padding: 30px; }
        }
                /* Placeholder untuk reCAPTCHA */
        .recaptcha {
            display: flex;
            align-items: center;
            border: 1px solid var(--border-color);
            padding: 8px;
            border-radius: 4px;
        }

        .recaptcha input {
            margin-right: 10px;
        }

        .recaptcha-logo {
            margin-left: auto;
            text-align: center;
            font-size: 0.6rem;
            color: var(--text-secondary);
        }
        .recaptcha-logo img {
            width: 32px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-section">
            <header class="auth-header">
                <div class="logo">
                    <svg viewBox="0 0 172 172" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M112.553 171.016L171.016 112.553V58.4627L112.553 0H58.4627L0 58.4627V112.553L58.4627 171.016H112.553Z" fill="#00A99D"></path><path d="M123.633 47.383L86.0081 85.0081L48.383 47.383L35.7578 60.0082L73.3829 97.6333L35.7578 135.258L48.383 147.883L86.0081 110.258L123.633 147.883L136.258 135.258L98.6332 97.6333L136.258 60.0082L123.633 47.383Z" fill="white"></path></svg>
                    <span>JAM ATOM CESIUM</span>
                </div>
                <div class="stepper">
                    <div class="step active">
                        <div class="step-number">1</div>
                        <div class="step-label">
                            <strong>Login</strong>
                            <span>Login details</span>
                        </div>
                    </div>
                <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-label">
                            <strong>Project</strong>
                            <span>Choose project</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="auth-form">
                
                <?php
                    // Tentukan halaman mana yang akan ditampilkan (login atau register)
                    $page = $_GET['page'] ?? 'login';
                    // Membuat link dinamis berdasarkan nama file saat ini
                    $self_url = htmlspecialchars($_SERVER['PHP_SELF']);

                    if ($page === 'register'):
                ?>
                    <!-- FORMULIR REGISTRASI -->
                    <h1>Buat Akun Baru</h1>
                    <p>Daftarkan diri Anda untuk memulai monitoring.</p>

                    <?php if(!empty($message)): ?>
                        <div class="message-box <?php echo $message_class; ?>"><?php echo htmlspecialchars($message); ?></div>
                    <?php endif; ?>

                    <form action="<?php echo $self_url; ?>?page=register" method="POST">
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input type="text" id="username" name="username" placeholder="Buat username/email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" placeholder="Buat password kuat sobat atom" required>
                        </div>
                                        <div class="form-footer">
                    <div class="recaptcha">
                        <input type="checkbox" id="robot-check">
                        <label for="robot-check">Saya bukan robot</label>
                            <div class="recaptcha-logo">
                            <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" alt="reCAPTCHA logo">
                            <span>reCAPTCHA</span>
                        </div>
                    </div>
                        <button type="submit" name="register" class="submit-btn register-btn">Daftar Sekarang</button>
                    </form>
                    <div class="switch-link">
                        Sudah punya akun? <a href="<?php echo $self_url; ?>">Login di sini</a>
                    </div>
                <?php else: ?>
                    <!-- FORMULIR LOGIN -->
                    <h1>Welcome to Monitoring Jam Atom!</h1>
                    <p>Silakan masuk untuk melanjutkan.</p>

                    <?php if(!empty($message)): ?>
                        <div class="message-box <?php echo $message_class; ?>"><?php echo htmlspecialchars($message); ?></div>
                    <?php endif; ?>

                    <form action="<?php echo $self_url; ?>" method="POST">
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input type="text" id="username" name="username" placeholder="Masukkan username/email terdaftar" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" placeholder="Masukkan password terdaftar" required>
                        </div>
                                        <div class="form-footer">
                    <div class="recaptcha">
                        <input type="checkbox" id="robot-check">
                        <label for="robot-check">Saya bukan robot</label>
                            <div class="recaptcha-logo">
                            <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" alt="reCAPTCHA logo">
                            <span>reCAPTCHA</span>
                        </div>
                    </div>
                        <button type="submit" name="login" class="submit-btn login-btn">Login</button>
                    </form>
                    <div class="switch-link">
                        Belum punya akun? <a href="<?php echo $self_url; ?>?page=register">Daftar di sini</a>
                    </div>
                <?php endif; ?>
            </main>
        </div>
        <div class="image-section"></div>
    </div>
</body>
</html>