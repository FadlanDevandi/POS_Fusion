
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - POS Fusion</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --black: #171717;
            --dark: #262626;
            --gray-dark: #404040;
            --gray: #737373;
            --gray-light: #A3A3A3;
            --border: #E5E5E5;
            --background: #F5F5F5;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: var(--black);
            background: #171717;
        }

        /* BACKGROUND LOGIN */
        .login-page {
            position: relative;
            width: 100%;
            min-height: 100vh;
            min-height: 100svh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 24px;
            overflow: hidden;

            background:
                linear-gradient(
                    rgba(0, 0, 0, 0.48),
                    rgba(0, 0, 0, 0.48)
                ),
                url('<?= base_url('image/bglogin.jpeg') ?>');

            /* Gambar memenuhi seluruh halaman */
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
        }

        /* LOGIN CARD */
        .login-card {
            position: relative;
            z-index: 2;

            width: 100%;
            max-width: 420px;

            padding: 38px;

            background: #FFFFFF;
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 17px;

            box-shadow:
                0 20px 60px rgba(0,0,0,.30),
                0 5px 15px rgba(0,0,0,.12);
        }

        /* BRAND */
        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand h2 {
            font-size: 28px;
            font-weight: 750;
            letter-spacing: -0.8px;
            color: var(--black);
            margin-bottom: 7px;
        }

        .brand-accent {
            width: 36px;
            height: 3px;
            background: var(--gray);
            border-radius: 10px;
            margin: 13px auto 0;
        }

        /* HEADING */
        .login-heading {
            margin-bottom: 25px;
        }

        .login-heading h3 {
            font-size: 21px;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 7px;
        }

        .login-heading p {
            font-size: 13px;
            color: var(--gray);
            margin: 0;
        }

        /* ALERT */
        .login-card .alert {
            font-size: 13px;
            border-radius: 9px;
        }

        /* FORM */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--gray-dark);
            margin-bottom: 8px;
        }

        .form-control {
            height: 48px;
            font-size: 14px;
            border: 1px solid #D4D4D4;
            border-radius: 8px;
            padding: 10px 13px;
            color: var(--black);
            box-shadow: none;
        }

        .form-control::placeholder {
            color: var(--gray-light);
        }

        .form-control:focus {
            border-color: var(--gray-dark);
            box-shadow: 0 0 0 3px rgba(0,0,0,.08);
        }

        /* PASSWORD */
        .password-group {
            position: relative;
            display: flex;
            align-items: center;
            height: 48px;
            border: 1px solid #D4D4D4;
            border-radius: 8px;
            overflow: hidden;
            background: #FFFFFF;
        }

        .password-group:focus-within {
            border-color: var(--gray-dark);
            box-shadow: 0 0 0 3px rgba(0,0,0,.08);
        }

        .password-group .form-control {
            height: 100%;
            min-width: 0;
            border: none;
            border-radius: 0;
            box-shadow: none;
            background: transparent;
            position: relative;
            z-index: 2;
            font-family: monospace;
            letter-spacing: 2px;
            padding-right: 5px;
        }

        /* PASSWORD INPUT */
        .password-input {
            color: transparent !important;
            caret-color: var(--black);
            -webkit-text-fill-color: transparent;
        }

        .password-input::placeholder {
            font-family: 'Segoe UI', Arial, sans-serif;
            letter-spacing: normal;
            color: var(--gray-light);
            -webkit-text-fill-color: var(--gray-light);
        }

        /* PASSWORD DISPLAY */
        .password-display {
            position: absolute;
            z-index: 1;
            left: 13px;
            right: 48px;
            top: 50%;
            transform: translateY(-50%);
            height: 24px;
            display: flex;
            align-items: center;
            overflow: hidden;
            white-space: pre;
            pointer-events: none;
            font-family: monospace;
            font-size: 14px;
            letter-spacing: 2px;
            color: var(--black);
        }

        .password-display span {
            flex: 0 0 auto;
            color: var(--black);
        }

        /* TOGGLE PASSWORD */
        .toggle-password {
            position: relative;
            z-index: 3;
            height: 100%;
            width: 46px;
            flex: 0 0 46px;
            border: none;
            background: #FFFFFF;
            color: var(--gray);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
            cursor: pointer;
        }

        .toggle-password:hover {
            color: var(--black);
            background: #F5F5F5;
        }

        .toggle-password:focus-visible {
            outline: 2px solid var(--gray-dark);
            outline-offset: -3px;
        }

        /* LOGIN BUTTON */
        .btn-login {
            width: 100%;
            height: 48px;
            background: var(--black);
            border: 1px solid var(--black);
            border-radius: 8px;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .btn-login:hover {
            background: var(--gray-dark);
            border-color: var(--gray-dark);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(0,0,0,.12);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login .arrow {
            color: #D4D4D4;
            margin-left: 5px;
        }

        /* FOOTER */
        .login-footer {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 11px;
            color: var(--gray-light);
        }

        /* TABLET */
        @media (max-width: 768px) {
            .login-card {
                max-width: 400px;
                padding: 34px;
            }
        }

        /* MOBILE */
        @media (max-width: 480px) {
            .login-page {
                padding: 18px;
                background-position: center center;
            }

            .login-card {
                padding: 27px 22px;
                border-radius: 13px;
            }

            .brand h2 {
                font-size: 24px;
            }

            .login-heading h3 {
                font-size: 19px;
            }

            .form-control,
            .password-group,
            .btn-login {
                height: 46px;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <div class="login-card">

        <!-- BRAND -->
        <div class="brand">
            <h2>POS Fusion</h2>
            <div class="brand-accent"></div>
        </div>

        <!-- HEADING -->
        <div class="login-heading">
            <h3>Selamat Datang!</h3>
            <p>Silakan masuk untuk melanjutkan ke aplikasi.</p>
        </div>

        <!-- ERROR MESSAGE -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 px-3 mb-4">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <form method="post" action="<?= base_url('login') ?>">
            <?= csrf_field() ?>

            <!-- USERNAME -->
            <div class="mb-3">
                <label class="form-label" for="usernameInput">
                    Nama Pengguna
                </label>

                <input
                    type="text"
                    id="usernameInput"
                    name="nama_pengguna"
                    class="form-control"
                    placeholder="Masukkan nama pengguna"
                    value="<?= esc(old('nama_pengguna')) ?>"
                    autocomplete="username"
                    autofocus
                    required
                >
            </div>

            <!-- PASSWORD -->
            <div class="mb-4">
                <label class="form-label" for="passwordInput">
                    Kata Sandi
                </label>

                <div class="password-group">

                    <input
                        type="password"
                        id="passwordInput"
                        name="password"
                        class="form-control password-input"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                        spellcheck="false"
                    >

                    <div
                        id="passwordDisplay"
                        class="password-display"
                        aria-hidden="true"
                    ></div>

                    <button
                        type="button"
                        id="togglePasswordBtn"
                        class="toggle-password"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                    >
                        <!-- EYE OPEN -->
                        <svg
                            id="iconEyeOpen"
                            xmlns="http://www.w3.org/2000/svg"
                            width="18"
                            height="18"
                            fill="currentColor"
                            viewBox="0 0 16 16"
                        >
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5"/>
                        </svg>

                        <!-- EYE CLOSED -->
                        <svg
                            id="iconEyeClosed"
                            class="d-none"
                            xmlns="http://www.w3.org/2000/svg"
                            width="18"
                            height="18"
                            fill="currentColor"
                            viewBox="0 0 16 16"
                        >
                            <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7 7 0 0 0 2.79-.588"/>
                            <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12z"/>
                        </svg>
                    </button>

                </div>
            </div>

            <!-- SUBMIT -->
            <button type="submit" class="btn btn-login">
                Masuk <span class="arrow">→</span>
            </button>

        </form>

        <!-- FOOTER -->
        <div class="login-footer">
            &copy; 2026 POS Fusion. All rights reserved.
        </div>

    </div>

</div>

<!-- PASSWORD SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const passwordInput = document.getElementById('passwordInput');
    const passwordDisplay = document.getElementById('passwordDisplay');
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const iconEyeOpen = document.getElementById('iconEyeOpen');
    const iconEyeClosed = document.getElementById('iconEyeClosed');

    if (!passwordInput || !passwordDisplay || !toggleBtn) return;

    let hideTimer = null;
    let visibleIndex = -1;
    let manualVisible = false;

    const PEEK_DURATION = 700;

    function renderPassword() {
        const value = passwordInput.value;

        passwordDisplay.replaceChildren();

        if (manualVisible) {
            passwordDisplay.style.display = 'none';
            passwordInput.classList.remove('password-input');
            return;
        }

        passwordInput.classList.add('password-input');
        passwordDisplay.style.display = 'flex';

        for (let i = 0; i < value.length; i++) {
            const span = document.createElement('span');

            span.textContent = i === visibleIndex
                ? value[i]
                : '•';

            passwordDisplay.appendChild(span);
        }
    }

    function updateEyeIcon(visible) {
        iconEyeOpen.classList.toggle('d-none', visible);
        iconEyeClosed.classList.toggle('d-none', !visible);

        toggleBtn.setAttribute('aria-pressed', String(visible));

        toggleBtn.setAttribute(
            'aria-label',
            visible
                ? 'Sembunyikan kata sandi'
                : 'Tampilkan kata sandi'
        );
    }

    function hidePassword() {
        clearTimeout(hideTimer);

        manualVisible = false;
        visibleIndex = -1;

        passwordInput.type = 'password';

        updateEyeIcon(false);
        renderPassword();
    }

    function showPassword() {
        clearTimeout(hideTimer);

        manualVisible = true;
        visibleIndex = -1;

        passwordInput.type = 'text';

        updateEyeIcon(true);
        renderPassword();
    }

    passwordInput.addEventListener('input', function (event) {

        if (manualVisible) return;

        clearTimeout(hideTimer);

        const value = passwordInput.value;
        const cursor = passwordInput.selectionStart;
        const inputType = event.inputType || '';

        if (inputType.startsWith('insert') && value.length > 0) {
            visibleIndex = Math.max(0, cursor - 1);
        } else {
            visibleIndex = -1;
        }

        renderPassword();

        if (visibleIndex >= 0) {
            hideTimer = setTimeout(function () {
                visibleIndex = -1;
                renderPassword();
            }, PEEK_DURATION);
        }
    });

    toggleBtn.addEventListener('click', function () {

        if (manualVisible) {
            hidePassword();
        } else {
            showPassword();
        }

        passwordInput.focus();
    });

    passwordInput.addEventListener('blur', function () {
        hidePassword();
    });

    // KONDISI AWAL
    passwordInput.type = 'password';
    hidePassword();

});
</script>

</body>
</html>
