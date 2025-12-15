<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocalHands - Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1E88E5;
            --accent-green: #43A047;
            --light-bg: #F5F7FA;
            --text-dark: #2C3E50;
            --text-light: #7F8C8D;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #E3F2FD 0%, #F1F8E9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container-wrapper {
            max-width: 420px;
            width: 100%;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-green));
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            box-shadow: 0 8px 20px rgba(30, 136, 229, 0.3);
        }

        .logo-icon i {
            font-size: 35px;
            color: white;
        }

        .app-name {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .tagline {
            font-size: 15px;
            color: var(--text-light);
            font-weight: 400;
        }

        .login-card {
            background: white;
            border-radius: 24px;
            padding: 40px 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .card-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 10px;
            text-align: center;
        }

        .card-subtitle {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 30px;
            text-align: center;
        }

        .phone-input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-wrapper {
            position: relative;
        }

        .phone-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-blue);
            font-size: 20px;
            z-index: 2;
        }

        .country-code {
            position: absolute;
            left: 55px;
            top: 50%;
            transform: translateY(-50%);
            font-weight: 600;
            color: var(--text-dark);
            font-size: 16px;
            z-index: 2;
        }

        .phone-input {
            width: 100%;
            padding: 18px 20px 18px 95px;
            border: 2px solid #E0E0E0;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 500;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .phone-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(30, 136, 229, 0.1);
        }

        .phone-input::placeholder {
            color: #BDBDBD;
            font-weight: 400;
        }

        .error-message {
            color: #F44336;
            font-size: 14px;
            font-weight: 500;
            margin-top: 5px;
        }

        .continue-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary-blue), #1565C0);
            border: none;
            border-radius: 16px;
            color: white;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(30, 136, 229, 0.3);
            margin-bottom: 25px;
        }

        .continue-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 136, 229, 0.4);
        }

        .continue-btn:active {
            transform: translateY(0);
        }

        .trust-badges {
            display: flex;
            justify-content: space-around;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #E0E0E0;
        }

        .trust-item {
            text-align: center;
            flex: 1;
        }

        .trust-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #E3F2FD, #F1F8E9);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .trust-icon i {
            font-size: 22px;
            color: var(--primary-blue);
        }

        .trust-icon.green i {
            color: var(--accent-green);
        }

        .trust-text {
            font-size: 12px;
            color: var(--text-light);
            font-weight: 500;
        }

        .privacy-text {
            text-align: center;
            font-size: 12px;
            color: var(--text-light);
            margin-top: 20px;
            line-height: 1.6;
        }

        .privacy-text a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 35px 25px;
            }
            
            .app-name {
                font-size: 28px;
            }
            
            .trust-item {
                font-size: 11px;
            }
        }
           .otp-card {
            background: white;
            border-radius: 24px;
            padding: 40px 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .back-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 14px;
            cursor: pointer;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0;
            transition: color 0.3s;
        }

        .back-btn:hover {
            color: var(--primary-blue);
        }

        .card-title {
            font-size: 22px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 12px;
            text-align: center;
        }

        .phone-display {
            font-size: 15px;
            color: var(--text-secondary);
            text-align: center;
            margin-bottom: 8px;
        }

        .phone-number {
            color: var(--text-primary);
            font-weight: 600;
        }

        .security-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #E8F5E9;
            padding: 8px 16px;
            border-radius: 20px;
            margin: 0 auto 30px;
            display: flex;
            justify-content: center;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .security-badge i {
            color: var(--accent-green);
            font-size: 14px;
        }

        .security-badge span {
            color: var(--accent-green);
            font-size: 13px;
            font-weight: 600;
        }

        .otp-container {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .otp-input {
            width: 60px;
            height: 60px;
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            border: 2px solid #E0E0E0;
            border-radius: 14px;
            color: var(--text-primary);
            transition: all 0.3s ease;
            background: #FAFAFA;
        }

        .otp-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(30, 136, 229, 0.1);
            background: white;
        }

        .otp-input:disabled {
            background: #F5F5F5;
            cursor: not-allowed;
        }

        .timer-text {
            text-align: center;
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 25px;
            font-weight: 500;
        }

        .timer-text .time {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .verify-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary-blue), #1565C0);
            border: none;
            border-radius: 16px;
            color: white;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(30, 136, 229, 0.3);
            margin-bottom: 20px;
        }

        .verify-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 136, 229, 0.4);
        }

        .verify-btn:active:not(:disabled) {
            transform: translateY(0);
        }

        .verify-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .resend-section {
            text-align: center;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .resend-link {
            color: var(--accent-green);
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.3s;
        }

        .resend-link:hover {
            color: #388E3C;
            text-decoration: underline;
        }

        .resend-link.disabled {
            color: var(--text-secondary);
            cursor: not-allowed;
            pointer-events: none;
        }

        .help-text {
            text-align: center;
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #E0E0E0;
            line-height: 1.6;
        }

        .success-animation {
            display: none;
            text-align: center;
            color: var(--accent-green);
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .success-animation i {
            font-size: 50px;
            margin-bottom: 10px;
            animation: scaleIn 0.5s ease;
        }

        @keyframes scaleIn {
            0% {
                transform: scale(0);
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
            }
        }

        @media (max-width: 480px) {
            .otp-card {
                padding: 35px 25px;
            }

            .otp-input {
                width: 55px;
                height: 55px;
                font-size: 22px;
            }

            .otp-container {
                gap: 10px;
            }
        }

        @media (max-width: 360px) {
            .otp-input {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .otp-container {
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <div class="logo-section">
            <div class="logo-icon">
               <img src="local_hands.png" alt="" height="200px" width="200px">
            </div>
            <h1 class="app-name">LocalHands</h1>
            <p class="tagline">Find trusted local workers near you</p>
        </div>

        <div class="login-card">
            <h2 class="card-title">Welcome!</h2>
            <p class="card-subtitle">Enter your mobile number to continue</p>

            <form id="loginForm" novalidate>
                <div class="phone-input-group">
                    <div class="input-wrapper">
                        <i class="fas fa-mobile-alt phone-icon"></i>
                        <span class="country-code">+91</span>
                        <input 
                            type="tel" 
                            class="phone-input" 
                            id="mobileNumber"
                            placeholder="Enter 10-digit mobile number"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            required
                        >
                    </div>
                    <span id="mobileError" class="error-message" style="visibility: hidden;"></span>
                </div>

                <button type="submit" class="continue-btn">
                    Continue
                </button>
            </form>

            <div class="trust-badges">
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="trust-text">Secure &amp; Safe</div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon green">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="trust-text">Verified Workers</div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="trust-text">Local & Nearby</div>
                </div>
            </div>

            <p class="privacy-text">
                By continuing, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
            </p>
        </div>
        <div class="otp-card" style="display: none;" id="otpCard">
            <button class="back-btn" onclick="goBack()">
                <i class="fas fa-arrow-left"></i> Back
            </button>

            <h2 class="card-title">Verify OTP</h2>
            <p class="phone-display">
                Enter the 4-digit OTP sent to<br>
                <span class="phone-number" id="phoneDisplay">+91 98765 43210</span>
            </p>

            <div class="security-badge">
                <i class="fas fa-shield-alt"></i>
                <span>Secure Verification</span>
            </div>

            <div class="success-animation" id="successAnimation">
                <i class="fas fa-check-circle"></i>
                <div>Verification Successful!</div>
            </div>

            <form id="otpForm">
                <div class="otp-container">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp1">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp2">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp3">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp4">
                </div>

                <div class="timer-text" id="timerText">
                    Resend OTP in <span class="time" id="countdown">23s</span>
                </div>

                <button type="submit" class="verify-btn" id="verifyBtn">
                    Verify OTP
                </button>
            </form>

            <div class="resend-section">
                Didn't receive OTP? <a href="#" class="resend-link disabled" id="resendLink">Resend</a>
            </div>

            <p class="help-text">
                <i class="fas fa-info-circle"></i> Make sure you have a stable network connection. OTP may take up to 60 seconds to arrive.
            </p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // ===== LOGIN FUNCTIONALITY =====
            const form = $('#loginForm');
            const mobileInput = $('#mobileNumber');
            const mobileError = $('#mobileError');
            let generatedOTP;

            /**
             * Displays an error message for the mobile input.
             * @param {string} message - The error message to display.
             */
            function showError(message) {
                mobileError.text(message).css('visibility', 'visible');
            }

            /**
             * Hides the error message for the mobile input.
             */
            function hideError() {
                mobileError.css('visibility', 'hidden');
            }

            // Allow only numbers in mobile input and hide error on input
            mobileInput.on('input', function() {
                hideError();
                $(this).val($(this).val().replace(/[^0-9]/g, ''));
            });

            // Handle login form submission
            form.on('submit', function(e) {
                e.preventDefault();
                
                const mobile = mobileInput.val().trim();
                
                if (mobile === '') {
                    showError('Mobile number is required');
                } else if (mobile.length !== 10) {
                    showError('Please enter a valid 10-digit mobile number');
                } else {
                    const btn = form.find('.continue-btn');
                    const originalText = btn.text();
                    btn.text('Sending OTP...');
                    btn.css('background', 'linear-gradient(135deg, var(--accent-green), #388E3C)');
                    // Generate 4-digit OTP
                    generatedOTP = Math.floor(1000 + Math.random() * 9000);
                    // Simulate OTP sending
                    setTimeout(() => {
                        btn.text(originalText);
                        btn.css('background', 'linear-gradient(135deg, var(--primary-blue), #1565C0)');
                        $('#otpCard').show();
                        $('.login-card').hide();
                        $('#phoneDisplay').text(`+91 ${mobile}`);
                        startOTP();
                        // For demo, alert the OTP
                        alert('OTP sent: ' + generatedOTP);
                    }, 2000);
                }
            });

            // ===== OTP SECTION =====
            const otpInputs = $('.otp-input');
            const otpForm = $('#otpForm');
            const verifyBtn = $('#verifyBtn');
            const timerText = $('#timerText');
            const countdownEl = $('#countdown');
            const resendLink = $('#resendLink');
            let timeLeft = 30;
            let timer;

            /**
             * Initializes the OTP input screen, resets inputs, starts timer, etc.
             */
            function startOTP() {
                otpInputs.each(function() { $(this).val(''); });
                otpInputs.first().focus();
                verifyBtn.prop('disabled', true);
                timeLeft = 30;
                countdownEl.text('30s');
                timerText.show();
                resendLink.addClass('disabled');
                $('#successAnimation').hide();
                otpForm.show();
                $('.resend-section').show();

                // Start countdown timer
                timer = setInterval(() => {
                    timeLeft--;
                    countdownEl.text(timeLeft + 's');
                    if (timeLeft <= 0) {
                        clearInterval(timer);
                        timerText.hide();
                        resendLink.removeClass('disabled');
                    }
                }, 1000);
            }

            /**
             * Checks if all OTP inputs are filled and enables/disables the verify button.
             */
            function checkOTPComplete() {
                const allFilled = otpInputs.toArray().every(input => input.value.length === 1);
                verifyBtn.prop('disabled', !allFilled);
            }

            // Handle OTP input events
            otpInputs.each(function(index) {
                const input = $(this);
                // On input, allow only numbers and auto-focus next
                input.on('input', function(e) {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    
                    if (this.value.length === 1 && index < otpInputs.length - 1) {
                        otpInputs.eq(index + 1).focus();
                    }
                    
                    checkOTPComplete();
                });

                // Handle backspace to focus previous input
                input.on('keydown', function(e) {
                    if (e.key === 'Backspace' && this.value === '' && index > 0) {
                        otpInputs.eq(index - 1).focus();
                    }
                });

                // Handle paste event
                input.on('paste', function(e) {
                    e.preventDefault();
                    const pastedData = e.clipboardData.getData('text').slice(0, 4);
                    const digits = pastedData.split('');
                    digits.forEach((digit, i) => {
                        if (otpInputs[i]) {
                            otpInputs[i].value = digit.replace(/[^0-9]/g, '');
                        }
                    });
                    if (digits.length > 0) {
                        otpInputs.eq(Math.min(digits.length - 1, 3)).focus();
                    }
                    checkOTPComplete();
                });
            });

            // Handle resend OTP link click
            resendLink.on('click', function(e) {
                e.preventDefault();
                if (!resendLink.hasClass('disabled')) {
                    timeLeft = 30;
                    countdownEl.text('30s');
                    timerText.show();
                    resendLink.addClass('disabled');
                    otpInputs.each(function() { $(this).val(''); });
                    otpInputs.first().focus();
                    timer = setInterval(() => {
                        timeLeft--;
                        countdownEl.text(timeLeft + 's');
                        if (timeLeft <= 0) {
                            clearInterval(timer);
                            timerText.hide();
                            resendLink.removeClass('disabled');
                        }
                    }, 1000);
                    const btn = verifyBtn;
                    const originalBg = btn.css('background');
                    btn.text('OTP Sent!');
                    btn.css('background', 'linear-gradient(135deg, var(--accent-green), #388E3C)');
                    // Generate new OTP
                    generatedOTP = Math.floor(1000 + Math.random() * 9000);
                    alert('New OTP sent: ' + generatedOTP);
                    setTimeout(() => {
                        btn.text('Verify OTP');
                        btn.css('background', originalBg);
                    }, 2000);
                }
            });

            // Handle OTP form submission
            otpForm.on('submit', function(e) {
                e.preventDefault();
                const otp = otpInputs.toArray().map(input => input.value).join('');
                if (otp === generatedOTP.toString()) {
                    otpInputs.each(function() { $(this).prop('disabled', true); });
                    verifyBtn.prop('disabled', true);
                    verifyBtn.text('Verifying...');
                    setTimeout(() => {
                        $('#successAnimation').show();
                        otpForm.hide();
                        $('.resend-section').hide();
                        window.location.href = 'dashboard.php';
                    }, 1500);
                } else {
                    alert('Invalid OTP. Please try again.');
                    otpInputs.each(function() { $(this).prop('disabled', false); });
                    verifyBtn.prop('disabled', false);
                    verifyBtn.text('Verify OTP');
                }
            });

            // Handle back button click
            $('.back-btn').on('click', function() {
                $('#otpCard').hide();
                $('.login-card').show();
                clearInterval(timer);
                otpInputs.each(function() { $(this).val(''); });
                verifyBtn.prop('disabled', true);
            });
        });
    </script>
</body>
</html>