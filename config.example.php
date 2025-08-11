<?php
// Discord Broadcaster Pro Configuration Example
// This project now uses .env files for configuration

/*
IMPORTANT: This project now uses environment variables for configuration.

Instead of editing this file, please:
1. Copy .env.example to .env
2. Edit .env file with your actual Discord credentials
3. The config.php file will automatically load values from .env

Example .env file content:
DISCORD_CLIENT_ID=your_actual_client_id
DISCORD_CLIENT_SECRET=your_actual_client_secret
REDIRECT_URI=https://yourdomain.com/auth.php
BOT_TOKEN=your_actual_bot_token

This approach is more secure because:
- .env file is protected by .gitignore
- No sensitive data gets committed to GitHub
- Easy to deploy on platforms like Railway, Heroku, etc.
*/

// Load environment variables
require_once 'env-loader.php';

return [
    // Discord OAuth Configuration
    // These values are loaded from .env file
    'DISCORD_CLIENT_ID' => env('DISCORD_CLIENT_ID', 'YOUR_DISCORD_CLIENT_ID'),
    'DISCORD_CLIENT_SECRET' => env('DISCORD_CLIENT_SECRET', 'YOUR_DISCORD_CLIENT_SECRET'),
    
    // Your website URL
    'REDIRECT_URI' => env('REDIRECT_URI', 'https://yourdomain.com/auth.php'),
    
    // Bot Token (required for broadcasting functionality)
    'BOT_TOKEN' => env('BOT_TOKEN', 'YOUR_BOT_TOKEN_HERE'),
    
    // Optional configuration
    'APP_ENV' => env('APP_ENV', 'production'),
    'DEBUG' => env('DEBUG', false)
];

/*
Setup Instructions:

1. Go to https://discord.com/developers/applications
2. Create a new application or select an existing one
3. Go to "OAuth2" section:
   - Add your redirect URI: https://yourdomain.com/auth.php
   - Select scopes: identify, guilds
4. Go to "Bot" section:
   - Create a bot if you haven't already
   - Copy the bot token
   - Enable these Privileged Gateway Intents:
     ✅ Server Members Intent
     ✅ Presence Intent (optional)
5. Generate bot invite link with permissions:
   - Send Messages
   - Read Message History
   - View Channels
6. Add the bot to your Discord server
7. Copy .env.example to .env and fill in your credentials

For Railway deployment:
- Add environment variables in Railway dashboard
- No need to create .env file on Railway
*/
?>
