<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Management - Login</title>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Version: 2.0 - Premium Design */
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        /* Animated background elements */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: float 20s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-50px, -50px) rotate(360deg); }
        }
        
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 60px 50px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 10;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .login-header { 
            text-align: center; 
            margin-bottom: 50px; 
        }
        
        .logo-container { 
            margin-bottom: 30px; 
            position: relative;
        }
        
        .login-logo { 
            max-width: 140px; 
            height: auto; 
            border-radius: 20px;
            box-shadow: 
                0 10px 30px rgba(0, 0, 0, 0.15),
                0 0 0 4px rgba(255, 255, 255, 0.8);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: white;
            padding: 8px;
        }
        
        .login-logo:hover { 
            transform: scale(1.1) rotate(2deg); 
            box-shadow: 
                0 15px 40px rgba(0, 0, 0, 0.2),
                0 0 0 4px rgba(255, 255, 255, 0.9);
        }
        
        .login-header h1 { 
            font-size: 32px; 
            font-weight: 700;
            color: #1a202c; 
            margin-bottom: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .login-header p { 
            color: #64748b; 
            font-size: 16px; 
            font-weight: 400;
            line-height: 1.5;
        }
        
        .login-form { 
            width: 100%; 
        }
        
        .form-group { 
            margin-bottom: 30px; 
            position: relative; 
        }
        
        .form-group label { 
            display: block; 
            margin-bottom: 12px; 
            font-weight: 600; 
            color: #374151; 
            font-size: 15px;
            letter-spacing: 0.025em;
        }
        
        .input-with-icon { 
            position: relative; 
        }
        
        .input-icon { 
            position: absolute; 
            left: 20px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: #9ca3af; 
            font-size: 18px;
            transition: all 0.3s ease;
        }
        
        .form-control {
            width: 100%; 
            padding: 18px 20px 18px 60px; 
            border: 2px solid #e5e7eb;
            border-radius: 16px; 
            font-size: 16px; 
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            color: #1f2937;
        }
        
        .form-control:focus { 
            outline: none; 
            border-color: #667eea; 
            box-shadow: 
                0 0 0 4px rgba(102, 126, 234, 0.1),
                0 10px 25px rgba(102, 126, 234, 0.15); 
            background: white;
            transform: translateY(-2px);
        }
        
        .form-control:focus + .input-icon {
            color: #667eea;
            transform: translateY(-50%) scale(1.1);
        }
        
        .remember-me { 
            display: flex; 
            align-items: center; 
            margin-bottom: 35px; 
            font-size: 15px; 
            color: #6b7280;
            font-weight: 500;
        }
        
        .remember-me input { 
            margin-right: 12px; 
            accent-color: #667eea;
            transform: scale(1.2);
        }
        
        .login-btn {
            width: 100%; 
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; 
            border: none; 
            border-radius: 16px;
            font-size: 17px; 
            font-weight: 700; 
            cursor: pointer; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 
                0 10px 25px rgba(102, 126, 234, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            margin-bottom: 25px;
            letter-spacing: 0.025em;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }
        
        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .login-btn:hover {
            transform: translateY(-3px); 
            box-shadow: 
                0 15px 35px rgba(102, 126, 234, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }
        
        .login-btn:hover::before {
            left: 100%;
        }
        
        .login-btn:active { 
            transform: translateY(-1px); 
        }
        
        /* Loading animation */
        .login-btn.loading {
            pointer-events: none;
            opacity: 0.8;
        }
        
        .login-btn.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive design */
        @media (max-width: 480px) {
            .login-container {
                padding: 40px 30px;
                margin: 10px;
            }
            
            .login-header h1 {
                font-size: 28px;
            }
            
            .form-control {
                padding: 16px 18px 16px 55px;
            }
        }
        
        /* Error states */
        .form-control.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }
        
        .error-message {
            color: #ef4444;
            font-size: 14px;
            margin-top: 8px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo-container">
                <img src="{{ asset('storage/logo.jpg') }}" alt="Restaurant Logo" class="login-logo" onerror="this.style.display='none'">
            </div>
            <h1>Restaurant Management</h1>
            <p>Welcome back! Please sign in to your account</p>
        </div>
        
        <form class="login-form" action="{{ route('login') }}" method="POST" id="loginForm">
            @csrf
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-with-icon">
                    <div class="input-icon"><i class="fas fa-envelope"></i></div>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-with-icon">
                    <div class="input-icon"><i class="fas fa-lock"></i></div>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
            </div>
            
            <div class="remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Keep me signed in</label>
            </div>
            
            <button type="submit" class="login-btn" id="loginBtn">
                <span class="btn-text">Sign In to Dashboard</span>
            </button>
        </form>
    </div>

    <script>
        // Add loading animation to login button
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            const btnText = btn.querySelector('.btn-text');
            
            btn.classList.add('loading');
            btnText.textContent = 'Signing In...';
            btn.disabled = true;
        });

        // Add focus animations
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Add error handling
        @if($errors->any())
            @foreach($errors->all() as $error)
                console.error('Login Error: {{ $error }}');
            @endforeach
        @endif
    </script>
</body>
</html>