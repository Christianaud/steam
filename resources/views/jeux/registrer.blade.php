<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('image/pageAcceuilImage/reseau.png') }}">
    <title>Créer un compte - Gamestream</title>
    <style>
        /* Styles cyberspunk - Repris de ta page login */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', 'SF Mono', 'Monaco', 'Inconsolata', monospace;
            background: rgb(1, 28, 59);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            line-height: 1.4;
            position: relative;
            overflow: hidden;
        }

        /* Cyber Grid Background */
        .cyber-grid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .grid-line {
            position: absolute;
            background: linear-gradient(90deg, transparent, rgba(232, 56, 248, 0.7), transparent);
            opacity: 0.1;
            animation: gridPulse 4s ease-in-out infinite;
        }

        .grid-h-1 { top: 20%; left: 0; width: 100%; height: 1px; animation-delay: 0s; }
        .grid-h-2 { top: 50%; left: 0; width: 100%; height: 1px; animation-delay: 1.5s; }
        .grid-h-3 { top: 80%; left: 0; width: 100%; height: 1px; animation-delay: 3s; }
        .grid-v-1 { top: 0; left: 25%; width: 1px; height: 100%; background: linear-gradient(0deg, transparent, rgba(56, 189, 248, 0.7), transparent); animation-delay: 0.75s; }
        .grid-v-2 { top: 0; left: 75%; width: 1px; height: 100%; background: linear-gradient(0deg, transparent, rgba(56, 189, 248, 0.7), transparent); animation-delay: 2.25s; }

        @keyframes gridPulse {
            0%, 100% { opacity: 0.1; }
            50% { opacity: 0.3; }
        }

        .cyber-glitch {
            position: absolute;
            width: 200px;
            height: 2px;
            background: #ff0080;
            opacity: 0;
            animation: glitchFlash 6s ease-in-out infinite;
        }

        .glitch-1 { top: 30%; left: 10%; animation-delay: 2s; }
        .glitch-2 { top: 70%; right: 10%; animation-delay: 4s; }

        @keyframes glitchFlash {
            0%, 95%, 100% { opacity: 0; transform: scaleX(0); }
            96%, 99% { opacity: 0.8; transform: scaleX(1); }
        }

        .register-container {
            width: 100%;
            max-width: 500px;
            position: relative;
            z-index: 1;
        }

        .cyber-terminal {
            background: rgba(0, 0, 0, 0.9);
            border: 2px solid rgba(41, 219, 243, 0.8);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 75px rgba(0, 255, 65, 0.3), inset 0 0 0 5px rgba(0, 255, 65, 0.1);
            position: relative;
        }

        .terminal-header {
            background: linear-gradient(90deg, #1a1a1a, #2a2a2a);
            padding: 12px 16px;
            border-bottom: 1px solid rgba(41, 219, 243, 0.8);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .terminal-buttons {
            display: flex;
            gap: 8px;
        }

        .term-btn {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .btn-red { background: rgba(34, 172, 182, 0.8); box-shadow: 0 0 8px rgba(255, 85, 85, 0.5); }
        .btn-yellow { background: rgb(249, 85, 255); box-shadow: 0 0 8px rgba(255, 255, 85, 0.5); }
        .btn-green { background: #55ff55; box-shadow: 0 0 8px rgba(85, 255, 85, 0.5); }

        .terminal-title {
            color: rgb(253, 253, 253);
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cyber-content {
            padding: 40px 32px;
        }

        .neon-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .cyber-logo {
            position: relative;
            width: 80px;
            height: 80px;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-frame {
            position: relative;
            z-index: 2;
            color: #00ff41;
            border: 2px solid #00ff41;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 255, 65, 0.05);
            animation: logoScan 3s ease-in-out infinite;
        }

        @keyframes logoScan {
            0%, 100% { border-color: rgb(80, 125, 250); box-shadow: 0 0 15px rgb(25, 0, 255); }
            50% { border-color: #00ff41; box-shadow: 0 0 10px rgba(0, 255, 65, 0.3); }
        }

        .logo-scanner {
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 153, 255, 0.6), transparent);
            animation: scanLine 2s linear infinite;
        }

        @keyframes scanLine {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .neon-glow {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(0, 255, 65, 0.2) 0%, transparent 70%);
            animation: neonPulse 2s ease-in-out infinite;
        }

        @keyframes neonPulse {
            0%, 100% { transform: scale(1); opacity: 0.6; }
            50% { transform: scale(1.2); opacity: 0.8; }
        }

        .cyber-title {
            color: rgb(0, 162, 255);
            font-size: 1.75rem;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
        }

        .title-glitch {
            position: relative;
            display: inline-block;
            animation: textGlitch 4s ease-in-out infinite;
        }

        @keyframes textGlitch {
            0%, 90%, 100% { transform: translate(0); filter: hue-rotate(0deg); }
            91%, 95% { transform: translate(-2px, 1px); filter: hue-rotate(90deg); }
            96%, 99% { transform: translate(1px, -1px); filter: hue-rotate(180deg); }
        }

        .access-text {
            color: rgb(243, 243, 243);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Cyber Form Fields */
        .cyber-field {
            position: relative;
            margin-bottom: 24px;
        }

        .field-frame {
            position: relative;
            background: rgba(0, 0, 0, 0.8);
            border: 1px solid rgba(0, 183, 255, 0.88);
            border-radius: 4px;
            overflow: hidden;
        }

        .field-border {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 1px solid transparent;
            border-radius: 4px;
            background: linear-gradient(45deg, #00ff41, #ff0080) border-box;
            -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: destination-out;
            mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .cyber-field input {
            width: 100%;
            background: transparent;
            border: none;
            padding: 16px 60px 16px 16px;
            color: rgb(5, 197, 245);
            font-size: 14px;
            font-weight: bold;
            outline: none;
            position: relative;
            z-index: 2;
            font-family: inherit;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cyber-field input::placeholder {
            color: transparent;
        }

        .cyber-field label {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgb(253, 253, 253);
            font-size: 14px;
            font-weight: bold;
            pointer-events: none;
            transition: all 0.3s ease;
            z-index: 3;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cyber-field input:focus + label,
        .cyber-field input:not(:placeholder-shown) + label {
            top: 8px;
            font-size: 10px;
            color: #00ff41;
            transform: translateY(0);
        }

        .cyber-field input:focus ~ .field-border {
            opacity: 1;
        }

        .cyber-scanner {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .scan-line {
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 65, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .cyber-field input:focus ~ .cyber-scanner .scan-line {
            left: 100%;
            animation: continuousScan 2s linear infinite;
        }

        @keyframes continuousScan {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Password Toggle */
        .cyber-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            z-index: 4;
            padding: 4px;
        }

        .toggle-frame {
            width: 24px;
            height: 24px;
            border: 1px solid rgba(0, 132, 255, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgb(0, 217, 255);
            transition: all 0.3s ease;
            background: rgba(0, 0, 0, 0.8);
        }

        .cyber-toggle:hover .toggle-frame {
            border-color: rgb(0, 238, 255);
            box-shadow: 0 0 8px rgba(0, 38, 255, 0.3);
        }

        .eye-blocked {
            display: none;
        }

        .cyber-toggle.toggle-active .eye-scan {
            display: none;
        }

        .cyber-toggle.toggle-active .eye-blocked {
            display: block;
        }

        /* Avatar Preview */
        .avatar-preview {
            text-align: center;
            margin-bottom: 24px;
        }

        .avatar-frame {
            width: 100px;
            height: 100px;
            margin: 0 auto 12px;
            border: 2px solid rgba(0, 183, 255, 0.88);
            border-radius: 50%;
            overflow: hidden;
            position: relative;
            background: rgba(0, 0, 0, 0.8);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .avatar-frame:hover {
            border-color: #00ff41;
            box-shadow: 0 0 20px rgba(0, 255, 65, 0.3);
        }

        .avatar-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 60, 120, 0.2);
            color: rgba(0, 183, 255, 0.88);
        }

        .avatar-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .avatar-upload-text {
            color: rgb(243, 243, 243);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Password Strength */
        .password-strength {
            margin-top: 8px;
        }

        .strength-meter {
            height: 4px;
            background: rgba(0, 183, 255, 0.2);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 4px;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            background: #ff0080;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-text {
            color: rgb(243, 243, 243);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .strength-text.weak { color: #ff0080; }
        .strength-text.fair { color: #ffaa00; }
        .strength-text.good { color: #00ff41; }
        .strength-text.strong { color: #00ff41; }

        /* Neon Button */
        .neon-button {
            width: 100%;
            background: transparent;
            color: rgb(0, 225, 255);
            border: 2px solid rgb(0, 47, 255);
            border-radius: 4px;
            padding: 0;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            font-weight: bold;
            position: relative;
            margin: 32px 0;
            overflow: hidden;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-matrix {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.9);
            transition: all 0.3s ease;
        }

        .neon-button:hover {
            border-color: #ff0080;
            color: #ff0080;
            box-shadow: 0 0 15px rgba(255, 0, 128, 0.5);
        }

        .neon-button:hover .btn-matrix {
            background: rgba(255, 0, 128, 0.1);
        }

        .neon-button:active {
            transform: scale(0.98);
        }

        .btn-text {
            position: relative;
            z-index: 2;
            transition: opacity 0.3s ease;
        }

        .btn-loader {
            position: absolute;
            z-index: 2;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .matrix-loader {
            display: flex;
            gap: 4px;
        }

        .matrix-bar {
            width: 3px;
            height: 16px;
            background: #00ff41;
            animation: matrixPulse 1.2s ease-in-out infinite;
        }

        .matrix-bar:nth-child(2) { animation-delay: 0.1s; }
        .matrix-bar:nth-child(3) { animation-delay: 0.2s; }
        .matrix-bar:nth-child(4) { animation-delay: 0.3s; }

        @keyframes matrixPulse {
            0%, 80%, 100% { transform: scaleY(0.5); opacity: 0.5; }
            40% { transform: scaleY(1); opacity: 1; }
        }

        .neon-button.loading .btn-text {
            opacity: 0;
        }

        .neon-button.loading .btn-loader {
            opacity: 1;
        }

        .btn-glow {
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: #00ff41;
            border-radius: 6px;
            opacity: 0;
            filter: blur(8px);
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .neon-button:hover .btn-glow {
            opacity: 0.3;
        }

        /* Cyber Error */
        .cyber-error {
            color: #ff0080;
            font-size: 11px;
            font-weight: bold;
            margin-top: 6px;
            opacity: 0;
            transform: translateY(-4px);
            transition: all 0.3s ease;
            position: relative;
            z-index: 5;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cyber-error.show {
            opacity: 1;
            transform: translateY(0);
        }

        .cyber-field.error .field-frame {
            border-color: #ff0080;
        }

        .cyber-field.error .field-border {
            opacity: 1;
        }

        .cyber-field.error label {
            color: #ff0080;
        }

        /* Cyber Divider */
        .cyber-divider {
            display: flex;
            align-items: center;
            margin: 32px 0;
            gap: 16px;
        }

        .divider-grid {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0, 132, 255, 0.3), transparent);
            position: relative;
            overflow: hidden;
        }

        .divider-grid::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgb(0, 110, 255), transparent);
            animation: dividerScan 3s linear infinite;
        }

        @keyframes dividerScan {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .divider-text {
            color: rgba(0, 217, 255, 0.7);
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Link to Login */
        .matrix-link {
            text-align: center;
            font-size: 12px;
            color: rgb(245, 245, 245);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cyber-link {
            color: rgb(0, 162, 255);
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            position: relative;
            margin-left: 5px;
        }

        .cyber-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: #ff0080;
            transition: width 0.3s ease;
        }

        .cyber-link:hover::after {
            width: 100%;
        }

        .cyber-link:hover {
            color: #ff4da6;
            text-shadow: 0 0 5px rgba(255, 0, 128, 0.5);
        }

        /* Cyber Success */
        .cyber-success {
            display: none;
            text-align: center;
            padding: 40px 20px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease;
        }

        .cyber-success.show {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .success-matrix {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .matrix-rings {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .success-ring {
            position: absolute;
            border: 2px solid #00ff41;
            border-radius: 50%;
            animation: matrixExpand 1.5s ease-out forwards;
            opacity: 0;
        }

        .ring-1 { width: 60px; height: 60px; top: 20px; left: 20px; animation-delay: 0s; }
        .ring-2 { width: 80px; height: 80px; top: 10px; left: 10px; animation-delay: 0.3s; }
        .ring-3 { width: 100px; height: 100px; top: 0; left: 0; animation-delay: 0.6s; }

        @keyframes matrixExpand {
            0% { opacity: 0; transform: scale(0); }
            50% { opacity: 1; transform: scale(1.1); }
            100% { opacity: 0.8; transform: scale(1); }
        }

        .success-core {
            position: relative;
            z-index: 2;
            color: #00ff41;
            animation: coreActivate 0.8s ease-out 0.9s forwards;
            opacity: 0;
        }

        @keyframes coreActivate {
            0% { opacity: 0; transform: scale(0); }
            100% { opacity: 1; transform: scale(1); }
        }

        .success-title {
            color: #00ff41;
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .success-desc {
            color: rgba(0, 255, 65, 0.7);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Mobile Responsive */
        @media (max-width: 480px) {
            body {
                padding: 16px;
            }
            
            .register-container {
                max-width: 100%;
            }
            
            .cyber-terminal {
                border-radius: 4px;
            }
            
            .cyber-content {
                padding: 32px 24px;
            }
            
            .cyber-title {
                font-size: 1.5rem;
            }
            
            .cyber-logo {
                width: 60px;
                height: 60px;
            }
            
            .logo-frame {
                width: 50px;
                height: 50px;
            }
            
            .avatar-frame {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>
    <div class="cyber-grid">
        <div class="grid-line grid-h-1"></div>
        <div class="grid-line grid-v-1"></div>
        <div class="grid-line grid-h-2"></div>
        <div class="grid-line grid-v-2"></div>
        <div class="grid-line grid-h-3"></div>
        <div class="cyber-glitch glitch-1"></div>
        <div class="cyber-glitch glitch-2"></div>
    </div>

    <div class="register-container">
        <div class="cyber-terminal">
            <div class="terminal-header">
                <div class="terminal-buttons">
                    <div class="term-btn btn-red"></div>
                    <div class="term-btn btn-yellow"></div>
                    <div class="term-btn btn-green"></div>
                </div>
                <div class="terminal-title"> >_SYSTEME_D'ENREGISTREMENT</div>
            </div>
            
            <div class="cyber-content">
                <div class="neon-header">
                    <div class="cyber-logo">
                        <div class="logo-frame">
                            <div class="logo-core">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                                    <path d="M20 4L36 12v16L20 36L4 28V12L20 4z" stroke="currentColor" stroke-width="2" fill="none"/>
                                    <circle cx="20" cy="20" r="6" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M14 14l12 12M26 14l-12 12" stroke="currentColor" stroke-width="1"/>
                                </svg>
                            </div>
                            <div class="logo-scanner"></div>
                        </div>
                        <div class="neon-glow"></div>
                    </div>
                    <h1 class="cyber-title">
                        <span class="title-glitch" data-text="NEW_USER_PROTOCOL">CREER_COMPTE</span>
                    </h1>
                    <p class="access-text">[ ENTREZ_VOS_DONNEES_DE_CONNEXION ]</p>
                </div>

                <!-- Avatar Upload -->
                <div class="avatar-preview">
                    <div class="avatar-frame" id="avatarFrame">
                        <div class="avatar-placeholder" id="avatarPlaceholder">
                            <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                                <circle cx="20" cy="13" r="5" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M5 35c0-8.28 6.72-15 15-15s15 6.72 15 15" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                        </div>
                        <img class="avatar-image" id="avatarImage" src="" alt="Avatar preview">
                    </div>
                    <p class="avatar-upload-text">CLIQUEZ_POUR_CHANGER_AVATAR</p>
                   
                </div>
                
                <form class="neon-form" id="registerForm" method="POST" action="{{ route('usagers.register') }}" novalidate enctype="multipart/form-data">
                    @csrf
                    <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display: none;">
                    <span class="cyber-error" id="avatarError"></span>
                    <div class="cyber-field">
                        <div class="field-frame">
                            <div class="field-border"></div>
                            <input type="text" id="login" name="login" required minlength="3" maxlength="50" pattern="[a-zA-Z0-9_]+">
                            <label for="login">&gt; IDENTIFIANT_DE_CONNEXION</label>
                            <div class="cyber-scanner">
                                <div class="scan-line"></div>
                            </div>
                        </div>
                        <span class="cyber-error" id="loginError"></span>
                    </div>

                    <div class="cyber-field">
                        <div class="field-frame">
                            <div class="field-border"></div>
                            <input type="email" id="email" name="email" required>
                            <label for="email">&gt; ADRESSE_COURRIEL</label>
                            <div class="cyber-scanner">
                                <div class="scan-line"></div>
                            </div>
                        </div>
                        <span class="cyber-error" id="emailError"></span>
                    </div>

                    <div class="cyber-field">
                        <div class="field-frame">
                            <div class="field-border"></div>
                            <input type="password" id="password" name="password" required minlength="6">
                            <label for="password">&gt; MOT_DE_PASSE</label>
                            <button type="button" class="cyber-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                                <div class="toggle-frame">
                                    <svg class="eye-scan" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M9 3c-4 0-7 3-8 6 1 3 4 6 8 6s7-3 8-6c-1-3-4-6-8-6zm0 10a4 4 0 110-8 4 4 0 010 8zm0-6a2 2 0 100 4 2 2 0 000-4z" fill="currentColor"/>
                                    </svg>
                                    <svg class="eye-blocked" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M3 3l12 12M7 7a3 3 0 003 3m3-3C13 7 10 4 9 4c-1 0-3 1-4 2M9 14c4 0 7-3 8-6-1-1-2-2-3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </button>
                            <div class="cyber-scanner">
                                <div class="scan-line"></div>
                            </div>
                        </div>
                        <div class="password-strength">
                            <div class="strength-meter">
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <div class="strength-text" id="strengthText">FORCE_DU_MOT_DE_PASSE</div>
                        </div>
                        <span class="cyber-error" id="passwordError"></span>
                    </div>

                    <div class="cyber-field">
                        <div class="field-frame">
                            <div class="field-border"></div>
                            <input type="password" id="confirmedPassword" name="password_confirmation" required>
                            <label for="confirmedPassword">&gt; CONFIRMER_MOT_DE_PASSE</label>
                            <button type="button" class="cyber-toggle" id="confirmPasswordToggle" aria-label="Toggle confirm password visibility">
                                <div class="toggle-frame">
                                    <svg class="eye-scan" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M9 3c-4 0-7 3-8 6 1 3 4 6 8 6s7-3 8-6c-1-3-4-6-8-6zm0 10a4 4 0 110-8 4 4 0 010 8zm0-6a2 2 0 100 4 2 2 0 000-4z" fill="currentColor"/>
                                    </svg>
                                    <svg class="eye-blocked" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M3 3l12 12M7 7a3 3 0 003 3m3-3C13 7 10 4 9 4c-1 0-3 1-4 2M9 14c4 0 7-3 8-6-1-1-2-2-3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </button>
                            <div class="cyber-scanner">
                                <div class="scan-line"></div>
                            </div>
                        </div>
                        <span class="cyber-error" id="confirmedPasswordError"></span>
                    </div>

                    <!-- Role is automatically set to 'visiteur' in controller -->
                    <input type="hidden" name="role" value="visiteur">

                    <button type="submit" class="neon-button">
                        <div class="btn-matrix"></div>
                        <span class="btn-text">[ _CREER_COMPTE_ ]</span>
                        <div class="btn-loader">
                            <div class="matrix-loader">
                                <div class="matrix-bar"></div>
                                <div class="matrix-bar"></div>
                                <div class="matrix-bar"></div>
                                <div class="matrix-bar"></div>
                            </div>
                        </div>
                        <div class="btn-glow"></div>
                    </button>
                </form>

                <div class="cyber-divider">
                    <div class="divider-grid"></div>
                    <span class="divider-text">[ DEJA_UN_COMPTE? ]</span>
                    <div class="divider-grid"></div>
                </div>

                <div class="matrix-link">
                    <span class="link-prefix">ACCES_DEJA_AUTORISE?</span>
                    <a href="{{ route('usagers.login') }}" class="cyber-link">CONNEXION</a>
                </div>

                <div class="cyber-success" id="successMessage">
                    <div class="success-matrix">
                        <div class="matrix-rings">
                            <div class="success-ring ring-1"></div>
                            <div class="success-ring ring-2"></div>
                            <div class="success-ring ring-3"></div>
                        </div>
                        <div class="success-core">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <path d="M10 16l6 6 12-12" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="success-title">[ COMPTE_CREE ]</h3>
                    <p class="success-desc">Redirection vers l'espace membre...</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Cyberpunk Registration Form
        class CyberRegisterForm {
            constructor() {
                this.form = document.getElementById('registerForm');
                this.loginInput = document.getElementById('login');
                this.emailInput = document.getElementById('email');
                this.passwordInput = document.getElementById('password');
                this.confirmPasswordInput = document.getElementById('confirmedPassword');
                this.passwordToggle = document.getElementById('passwordToggle');
                this.confirmPasswordToggle = document.getElementById('confirmPasswordToggle');
                this.submitButton = this.form.querySelector('.neon-button');
                this.successMessage = document.getElementById('successMessage');
                this.avatarInput = document.getElementById('avatarInput');
                this.avatarFrame = document.getElementById('avatarFrame');
                this.avatarPlaceholder = document.getElementById('avatarPlaceholder');
                this.avatarImage = document.getElementById('avatarImage');
                this.strengthBar = document.getElementById('strengthBar');
                this.strengthText = document.getElementById('strengthText');
                
                this.init();
            }
            
            init() {
                this.bindEvents();
                this.setupPasswordToggles();
                this.setupAvatarUpload();
                this.setupPasswordStrength();
                this.setupCyberEffects();
            }
            
            bindEvents() {
                this.loginInput.addEventListener('blur', () => this.validateLogin());
                this.emailInput.addEventListener('blur', () => this.validateEmail());
                this.passwordInput.addEventListener('blur', () => this.validatePassword());
                this.confirmPasswordInput.addEventListener('blur', () => this.validateConfirmPassword());
                
                // Clear errors on input
                this.loginInput.addEventListener('input', () => this.clearError('login'));
                this.emailInput.addEventListener('input', () => this.clearError('email'));
                this.passwordInput.addEventListener('input', () => {
                    this.clearError('password');
                    this.updatePasswordStrength();
                });
                this.confirmPasswordInput.addEventListener('input', () => this.clearError('confirmedPassword'));
                
                // Add placeholder for label animations
                [this.loginInput, this.emailInput, this.passwordInput, this.confirmPasswordInput].forEach(input => {
                    input.setAttribute('placeholder', ' ');
                });
            }
            
            setupPasswordToggles() {
                this.passwordToggle.addEventListener('click', () => {
                    const type = this.passwordInput.type === 'password' ? 'text' : 'password';
                    this.passwordInput.type = type;
                    this.passwordToggle.classList.toggle('toggle-active', type === 'text');
                    this.triggerCyberGlitch(this.passwordToggle);
                });
                
                this.confirmPasswordToggle.addEventListener('click', () => {
                    const type = this.confirmPasswordInput.type === 'password' ? 'text' : 'password';
                    this.confirmPasswordInput.type = type;
                    this.confirmPasswordToggle.classList.toggle('toggle-active', type === 'text');
                    this.triggerCyberGlitch(this.confirmPasswordToggle);
                });
            }
            
            setupAvatarUpload() {
                this.avatarFrame.addEventListener('click', () => {
                    this.avatarInput.click();
                });
                
                this.avatarInput.addEventListener('change', (e) => {
                    const file = e.target.files[0];
                    if (file) {
                        if (file.size > 2 * 1024 * 1024) { // 2MB limit
                            this.showError('avatar', '[ ERREUR: FICHIER_TROP_VOLUMINEUX ]');
                            return;
                        }
                        
                        const reader = new FileReader();
                        reader.onload = (event) => {
                            this.avatarImage.src = event.target.result;
                            this.avatarImage.style.display = 'block';
                            this.avatarPlaceholder.style.display = 'none';
                            this.triggerAvatarGlitch();
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
            
            setupPasswordStrength() {
                this.passwordInput.addEventListener('input', () => this.updatePasswordStrength());
            }
            
            updatePasswordStrength() {
                const password = this.passwordInput.value;
                let strength = 0;
                let text = 'FAIBLE';
                let color = '#ff0080';
                let width = '25%';
                
                if (password.length >= 6) {
                    strength += 25;
                    if (/[a-z]/.test(password)) strength += 25;
                    if (/[A-Z]/.test(password)) strength += 25;
                    if (/[0-9]/.test(password)) strength += 25;
                    if (/[^a-zA-Z0-9]/.test(password)) strength += 25;
                    
                    if (strength >= 100) {
                        text = 'TRES_FORT';
                        color = '#00ff41';
                        width = '100%';
                    } else if (strength >= 75) {
                        text = 'FORT';
                        color = '#00ff41';
                        width = '75%';
                    } else if (strength >= 50) {
                        text = 'MOYEN';
                        color = '#ffaa00';
                        width = '50%';
                    } else {
                        text = 'FAIBLE';
                        color = '#ff0080';
                        width = '25%';
                    }
                } else {
                    width = '0%';
                    text = 'FORCE_DU_MOT_DE_PASSE';
                    color = 'rgb(243, 243, 243)';
                }
                
                this.strengthBar.style.width = width;
                this.strengthBar.style.backgroundColor = color;
                this.strengthText.textContent = text;
                this.strengthText.style.color = color;
            }
            
            setupCyberEffects() {
                // Add cyber scanning effects on input focus
                [this.loginInput, this.emailInput, this.passwordInput, this.confirmPasswordInput].forEach(input => {
                    input.addEventListener('focus', (e) => {
                        this.triggerCyberScan(e.target.closest('.cyber-field'));
                    });
                    
                    input.addEventListener('blur', (e) => {
                        this.stopCyberScan(e.target.closest('.cyber-field'));
                    });
                });
                
                // Add random glitch effects
                this.startRandomGlitches();
            }
            
            triggerCyberScan(field) {
                const scanner = field.querySelector('.cyber-scanner');
                scanner.style.opacity = '1';
            }
            
            stopCyberScan(field) {
                const scanner = field.querySelector('.cyber-scanner');
                scanner.style.opacity = '0.3';
            }
            
            triggerCyberGlitch(element) {
                element.style.filter = 'hue-rotate(180deg)';
                setTimeout(() => {
                    element.style.filter = '';
                }, 200);
            }
            
            triggerAvatarGlitch() {
                this.avatarFrame.style.filter = 'hue-rotate(90deg)';
                setTimeout(() => {
                    this.avatarFrame.style.filter = '';
                }, 300);
            }
            
            startRandomGlitches() {
                setInterval(() => {
                    const titleGlitch = document.querySelector('.title-glitch');
                    if (Math.random() < 0.1) {
                        titleGlitch.style.animation = 'none';
                        titleGlitch.style.transform = `translate(${Math.random() * 4 - 2}px, ${Math.random() * 4 - 2}px)`;
                        titleGlitch.style.filter = `hue-rotate(${Math.random() * 360}deg)`;
                        
                        setTimeout(() => {
                            titleGlitch.style.animation = '';
                            titleGlitch.style.transform = '';
                            titleGlitch.style.filter = '';
                        }, 100);
                    }
                }, 2000);
            }
            
            validateLogin() {
                const login = this.loginInput.value.trim();
                const loginRegex = /^[a-zA-Z0-9_]+$/;
                
                if (!login) {
                    this.showError('login', '[ ERREUR: LOGIN_REQUIS ]');
                    return false;
                }
                
                if (login.length < 3) {
                    this.showError('login', '[ ERREUR: LOGIN_TROP_COURT ]');
                    return false;
                }
                
                if (!loginRegex.test(login)) {
                    this.showError('login', '[ ERREUR: CARACTERES_INVALIDES ]');
                    return false;
                }
                
                this.clearError('login');
                return true;
            }
            
            validateEmail() {
                const email = this.emailInput.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if (!email) {
                    this.showError('email', '[ ERREUR: COURRIEL_REQUIS ]');
                    return false;
                }
                
                if (!emailRegex.test(email)) {
                    this.showError('email', '[ ERREUR: FORMAT_INVALIDE ]');
                    return false;
                }
                
                this.clearError('email');
                return true;
            }
            
            validatePassword() {
                const password = this.passwordInput.value;
                
                if (!password) {
                    this.showError('password', '[ ERREUR: MOT_DE_PASSE_REQUIS ]');
                    return false;
                }
                
                if (password.length < 6) {
                    this.showError('password', '[ ERREUR: MINIMUM_6_CARACTERES ]');
                    return false;
                }
                
                this.clearError('password');
                return true;
            }
            
            validateConfirmPassword() {
                const password = this.passwordInput.value;
                const confirmPassword = this.confirmPasswordInput.value;
                
                if (!confirmPassword) {
                    this.showError('confirmedPassword', '[ ERREUR: CONFIRMATION_REQUISE ]');
                    return false;
                }
                
                if (password !== confirmPassword) {
                    this.showError('confirmedPassword', '[ ERREUR: MOTS_DE_PASSE_DIFFERENTS ]');
                    return false;
                }
                
                this.clearError('confirmedPassword');
                return true;
            }
            
            showError(field, message) {
                const cyberField = document.getElementById(field).closest('.cyber-field');
                const errorElement = document.getElementById(`${field}Error`);
                
                if (cyberField) {
                    cyberField.classList.add('error');
                    errorElement.textContent = message;
                    errorElement.classList.add('show');
                    this.triggerCyberGlitch(cyberField);
                }
            }
            
            clearError(field) {
                const cyberField = document.getElementById(field).closest('.cyber-field');
                const errorElement = document.getElementById(`${field}Error`);
                
                if (cyberField) {
                    cyberField.classList.remove('error');
                    errorElement.classList.remove('show');
                    setTimeout(() => {
                        errorElement.textContent = '';
                    }, 300);
                }
            }
            
            setLoading(loading) {
                this.submitButton.classList.toggle('loading', loading);
                this.submitButton.disabled = loading;
            }
            
            triggerSystemGlitch() {
                const terminal = document.querySelector('.cyber-terminal');
                terminal.style.animation = 'none';
                terminal.style.transform = 'translate(2px, -1px)';
                terminal.style.filter = 'hue-rotate(270deg)';
                
                setTimeout(() => {
                    terminal.style.animation = '';
                    terminal.style.transform = '';
                    terminal.style.filter = '';
                }, 200);
            }
            
            showMatrixSuccess() {
                this.form.style.transform = 'scale(0.9)';
                this.form.style.opacity = '0';
                this.form.style.filter = 'blur(2px)';
                
                setTimeout(() => {
                    this.form.style.display = 'none';
                    document.querySelector('.cyber-divider').style.display = 'none';
                    document.querySelector('.matrix-link').style.display = 'none';
                    
                    this.successMessage.classList.add('show');
                    this.triggerSuccessGlitch();
                    
                }, 300);
            }
            
            triggerSuccessGlitch() {
                setTimeout(() => {
                    const successTitle = document.querySelector('.success-title');
                    successTitle.style.animation = 'textGlitch 0.5s ease-in-out';
                    
                    setTimeout(() => {
                        successTitle.style.animation = '';
                    }, 500);
                }, 1500);
            }
        }
        
        // Initialize the cyber form when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            new CyberRegisterForm();
        });
    </script>
</body>
</html>