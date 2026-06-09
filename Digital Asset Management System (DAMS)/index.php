<?php
// index.php - Landing page
session_start();
require_once 'config.php';

// Check if user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: user-dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAIS | Digital Asset Inheritance System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #05070c;
            color: #f0f3fa;
            line-height: 1.5;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; }
        
        /* Header */
        .header {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(5,7,12,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            z-index: 1000;
            padding: 1rem 0;
        }
        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2dd4bf, #3b82f6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        .nav-links a {
            color: #9aa4bf;
            text-decoration: none;
            transition: color 0.3s;
        }
        .nav-links a:hover { color: #2dd4bf; }
        .btn-outline {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 0.5rem 1.5rem;
            border-radius: 2rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-outline:hover {
            border-color: #2dd4bf;
            color: #2dd4bf;
        }
        .btn-primary {
            background: linear-gradient(135deg, #2dd4bf, #3b82f6);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 2rem;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .btn-primary:hover { transform: translateY(-2px); }
        
        /* Hero */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 6rem 0 4rem;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
        }
        .gradient-text {
            background: linear-gradient(135deg, #2dd4bf, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .hero p {
            color: #9aa4bf;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.95);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: #0c0f1a;
            border-radius: 1.5rem;
            padding: 2rem;
            max-width: 450px;
            width: 90%;
            border: 1px solid #2dd4bf;
        }
        .modal-content h2 {
            margin-bottom: 1rem;
            text-align: center;
        }
        .modal-content input {
            width: 100%;
            padding: 0.75rem;
            margin: 0.5rem 0;
            background: #1a1f2e;
            border: 1px solid #2a2f3e;
            border-radius: 0.75rem;
            color: white;
        }
        .modal-content input:focus {
            outline: none;
            border-color: #2dd4bf;
        }
        .tab-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .tab-btn {
            flex: 1;
            padding: 0.75rem;
            background: #1a1f2e;
            border: none;
            border-radius: 0.75rem;
            color: white;
            cursor: pointer;
            font-weight: 600;
        }
        .tab-btn.active {
            background: linear-gradient(135deg, #2dd4bf, #3b82f6);
            color: white;
        }
        .close-modal {
            float: right;
            font-size: 1.5rem;
            cursor: pointer;
            color: #9aa4bf;
        }
        .close-modal:hover { color: #2dd4bf; }
        
        /* Toast */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #0c0f1a;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            border-left: 4px solid #10b981;
            z-index: 3000;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-inner">
            <div class="logo">DAIS</div>
            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#features">Features</a>
                <a href="#security">Security</a>
                <button class="btn-outline" id="accessBtn"><i class="fas fa-key"></i> Access Portal</button>
            </div>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="container">
                <h1>Digital Asset<br><span class="gradient-text">Inheritance System</span></h1>
                <p>Secure, compliant, and intelligent legacy planning for digital assets,<br>cryptocurrencies, and intellectual property.</p>
                <button class="btn-primary" id="heroAccessBtn"><i class="fas fa-arrow-right"></i> Launch Console</button>
            </div>
        </section>
    </main>

    <!-- Auth Modal -->
    <div id="authModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" id="closeModal">&times;</span>
            <h2><i class="fas fa-shield-alt"></i> Secure Access</h2>
            <div class="tab-buttons">
                <button class="tab-btn active" id="loginTab">Sign In</button>
                <button class="tab-btn" id="signupTab">Create Account</button>
            </div>
            <div id="formContainer"></div>
        </div>
    </div>

    <script>
        // Toast notification
        function showToast(message, isError = false) {
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.style.borderLeftColor = isError ? '#ef4444' : '#10b981';
            toast.innerHTML = `<i class="fas ${isError ? 'fa-exclamation-circle' : 'fa-check-circle'}"></i> ${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // API Functions
        async function registerUser(name, email, password) {
            try {
                const response = await fetch('register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, email, password })
                });
                return await response.json();
            } catch (error) {
                return { success: false, message: 'Network error: ' + error.message };
            }
        }

        async function loginUser(email, password) {
            try {
                const response = await fetch('login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                return await response.json();
            } catch (error) {
                return { success: false, message: 'Network error: ' + error.message };
            }
        }

        // Modal functions
        const modal = document.getElementById('authModal');
        const formContainer = document.getElementById('formContainer');

        function showLoginForm() {
            formContainer.innerHTML = `
                <form id="loginForm">
                    <input type="email" id="loginEmail" placeholder="Email address" required>
                    <input type="password" id="loginPassword" placeholder="Password" required>
                    <button type="submit" class="btn-primary" style="width:100%; margin-top:1rem;">Sign In →</button>
                </form>
            `;
            document.getElementById('loginForm').onsubmit = async (e) => {
                e.preventDefault();
                const email = document.getElementById('loginEmail').value;
                const password = document.getElementById('loginPassword').value;
                const result = await loginUser(email, password);
                if (result.success) {
                    showToast('Login successful! Redirecting...');
                    setTimeout(() => { window.location.href = 'user-dashboard.php'; }, 1000);
                } else {
                    showToast(result.message, true);
                }
            };
        }

        function showSignupForm() {
            formContainer.innerHTML = `
                <form id="signupForm">
                    <input type="text" id="signupName" placeholder="Full name" required>
                    <input type="email" id="signupEmail" placeholder="Email address" required>
                    <input type="password" id="signupPassword" placeholder="Password (min 4 characters)" required>
                    <button type="submit" class="btn-primary" style="width:100%; margin-top:1rem;">Create Account →</button>
                </form>
            `;
            document.getElementById('signupForm').onsubmit = async (e) => {
                e.preventDefault();
                const name = document.getElementById('signupName').value;
                const email = document.getElementById('signupEmail').value;
                const password = document.getElementById('signupPassword').value;
                if (password.length < 4) {
                    showToast('Password must be at least 4 characters', true);
                    return;
                }
                const result = await registerUser(name, email, password);
                if (result.success) {
                    showToast('Account created! Redirecting...');
                    setTimeout(() => { window.location.href = 'user-dashboard.php'; }, 1000);
                } else {
                    showToast(result.message, true);
                }
            };
        }

        function openModal() {
            modal.classList.add('active');
            showLoginForm();
        }

        function closeModal() {
            modal.classList.remove('active');
        }

        // Tab switching
        document.getElementById('loginTab').onclick = () => {
            document.getElementById('loginTab').classList.add('active');
            document.getElementById('signupTab').classList.remove('active');
            showLoginForm();
        };
        document.getElementById('signupTab').onclick = () => {
            document.getElementById('signupTab').classList.add('active');
            document.getElementById('loginTab').classList.remove('active');
            showSignupForm();
        };

        // Event listeners
        document.getElementById('accessBtn')?.addEventListener('click', openModal);
        document.getElementById('heroAccessBtn')?.addEventListener('click', openModal);
        document.getElementById('closeModal')?.addEventListener('click', closeModal);
        modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

        console.log('Page loaded - authentication ready');
    </script>
</body>
</html>