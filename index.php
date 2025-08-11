<?php
session_start();

// Load configuration
try {
    $config = require_once 'config.php';
} catch (Exception $e) {
    // Fallback configuration if config.php doesn't exist
    $config = [
        'DISCORD_CLIENT_ID' => '1404415002269712394',
        'DISCORD_CLIENT_SECRET' => '_IkY6jLnzkm9Sm06km0-4pKsUcpfe9P8',
        'REDIRECT_URI' => 'https://brodcast-discord-pro.42web.io/auth.php',
        'BOT_TOKEN' => 'MTQwNDQxNTAwMjI2OTcxMjM5NA.GA7dlW.X1qNTdGbcBIuVWO1ev5LG1i8dVcRujx5kHM1ew'
    ];
}

// Check if user is logged in
$user = isset($_SESSION['discord_user']) ? $_SESSION['discord_user'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discord Broadcaster Pro</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="header">
            <div class="header-content">
                <div class="logo">
                    <i class="fab fa-discord"></i>
                    <h1>Discord Broadcaster Pro</h1>
                </div>
                <div class="user-section" id="userSection">
                    <?php if (!$user): ?>
                    <!-- Login button (shown when not logged in) -->
                    <div class="login-section" id="loginSection">
                        <a href="login.php" class="btn btn-discord">
                            <i class="fab fa-discord"></i>
                            Login with Discord
                        </a>
                    </div>
                    <?php else: ?>
                    <!-- User profile (shown when logged in) -->
                    <div class="user-profile" id="userProfile">
                        <div class="user-info">
                            <img src="<?php echo htmlspecialchars($user['avatar_url']); ?>" alt="User Avatar" class="user-avatar">
                            <div class="user-details">
                                <span class="user-name"><?php echo htmlspecialchars($user['username'] . '#' . $user['discriminator']); ?></span>
                                <div class="connection-status" id="connectionStatus">
                                    <span class="status-indicator offline"></span>
                                    <span class="status-text">Ready to Connect Bot</span>
                                </div>
                            </div>
                        </div>
                        <a href="broadcast.php" class="btn btn-primary btn-small">
                            <i class="fas fa-broadcast-tower"></i>
                            Start Broadcasting
                        </a>
                        <a href="logout.php" class="btn btn-secondary btn-small">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <?php if (!$user): ?>
            <!-- Welcome/Login Message -->
            <section class="card welcome-card">
                <div class="card-header">
                    <h2><i class="fab fa-discord"></i> Welcome to Discord Broadcaster Pro</h2>
                </div>
                <div class="card-body">
                    <div class="welcome-content">
                        <p>Please login with your Discord account to access the broadcasting features.</p>
                        <div class="features-list">
                            <div class="feature-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>Secure Discord OAuth Authentication</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-broadcast-tower"></i>
                                <span>Mass Direct Message Broadcasting</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-users"></i>
                                <span>Target Online/Offline/All Members</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-robot"></i>
                                <span>Bot Integration & Management</span>
                            </div>
                        </div>
                        <a href="login.php" class="btn btn-discord btn-large">
                            <i class="fab fa-discord"></i>
                            Get Started - Login with Discord
                        </a>
                    </div>
                </div>
            </section>
            <?php else: ?>
            <!-- Bot Connection Section -->
            <section class="card connection-card">
                <div class="card-header">
                    <h2><i class="fas fa-robot"></i> Bot Configuration</h2>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Note:</strong> Due to hosting limitations, this version uses a simplified interface. 
                        For full bot functionality, please use the local Node.js version.
                    </div>
                    
                    <div class="input-group">
                        <label for="botToken">Discord Bot Token</label>
                        <div class="input-wrapper">
                            <input type="password" id="botToken" placeholder="Enter your Discord bot token..." class="input-field">
                            <button type="button" id="toggleToken" class="toggle-btn">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="button-group">
                        <button id="connectBtn" class="btn btn-primary" onclick="showLimitationMessage()">
                            <i class="fas fa-plug"></i>
                            Connect Bot
                        </button>
                        <button id="helpBtn" class="btn btn-info" onclick="toggleHelp()">
                            <i class="fas fa-question-circle"></i>
                            Bot Setup Help
                        </button>
                    </div>
                    
                    <!-- Bot Setup Help -->
                    <div class="help-section" id="helpSection" style="display: none;">
                        <h3><i class="fas fa-info-circle"></i> Bot Setup Instructions</h3>
                        <ol>
                            <li>Go to <a href="https://discord.com/developers/applications" target="_blank">Discord Developer Portal</a></li>
                            <li>Create a new application or select existing one</li>
                            <li>Go to "Bot" section and create a bot</li>
                            <li>Copy the bot token and paste it above</li>
                            <li>Enable these <strong>Privileged Gateway Intents</strong>:
                                <ul>
                                    <li>✅ Server Members Intent</li>
                                    <li>✅ Presence Intent</li>
                                </ul>
                            </li>
                            <li>Add bot to your server with these permissions:
                                <ul>
                                    <li>✅ Send Messages</li>
                                    <li>✅ Read Message History</li>
                                    <li>✅ View Channels</li>
                                </ul>
                            </li>
                        </ol>
                        <p><strong>Note:</strong> For full functionality, download and run the Node.js version locally.</p>
                    </div>
                </div>
            </section>

            <!-- Limitation Notice -->
            <section class="card info-card">
                <div class="card-header">
                    <h2><i class="fas fa-exclamation-triangle"></i> Hosting Limitations</h2>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <h4>Important Notice</h4>
                        <p>This web version has limited functionality due to free hosting restrictions:</p>
                        <ul>
                            <li>❌ Real-time bot connections not supported</li>
                            <li>❌ Live message broadcasting not available</li>
                            <li>❌ Discord API interactions limited</li>
                        </ul>
                        <p><strong>For full functionality:</strong></p>
                        <ol>
                            <li>Download the complete Node.js version</li>
                            <li>Run it locally on your computer</li>
                            <li>Or deploy to a Node.js hosting service (Heroku, Railway, etc.)</li>
                        </ol>
                    </div>
                </div>
            </section>
            <?php endif; ?>
        </main>

        <!-- Toast Notifications -->
        <div class="toast-container" id="toastContainer"></div>
    </div>

    <script>
        // Toggle token visibility
        document.getElementById('toggleToken')?.addEventListener('click', function() {
            const tokenInput = document.getElementById('botToken');
            const isPassword = tokenInput.type === 'password';
            tokenInput.type = isPassword ? 'text' : 'password';
            this.innerHTML = isPassword ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
        });

        // Toggle help section
        function toggleHelp() {
            const helpSection = document.getElementById('helpSection');
            const isVisible = helpSection.style.display !== 'none';
            helpSection.style.display = isVisible ? 'none' : 'block';
            
            if (!isVisible) {
                helpSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        // Show limitation message
        function showLimitationMessage() {
            showToast('This feature requires the Node.js version for full functionality. Please download and run locally.', 'warning');
        }

        // Toast notification function
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.textContent = message;
            
            const container = document.getElementById('toastContainer');
            container.appendChild(toast);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.style.animation = 'slideIn 0.3s ease reverse';
                    setTimeout(() => {
                        if (toast.parentNode) {
                            container.removeChild(toast);
                        }
                    }, 300);
                }
            }, 5000);
        }

        // Show login success message if redirected from auth
        <?php if (isset($_GET['login']) && $_GET['login'] === 'success'): ?>
        showToast('Successfully logged in with Discord!', 'success');
        <?php endif; ?>
    </script>
</body>
</html>
