# Discord Broadcaster Pro - PHP Web Version

A powerful web-based Discord broadcasting application built with PHP that allows you to send direct messages to all members of your Discord server.

## 🌟 Features

- **Discord OAuth Authentication**: Secure login with Discord
- **Mass Direct Messaging**: Send messages to all server members
- **Target Filtering**: Choose between all members, online only, or offline only
- **Real-time Progress**: View broadcast progress and results
- **Failed Delivery Tracking**: See which users couldn't receive messages
- **Rate Limiting**: Built-in delays to comply with Discord API limits
- **Responsive Design**: Works on desktop and mobile devices
- **Modern UI**: Beautiful glassmorphism design with smooth animations

## 🚀 Quick Start

### Prerequisites

- PHP 7.4 or higher
- cURL extension enabled
- A Discord application and bot
- Web server (Apache, Nginx, etc.)

### Installation

1. **Clone or download this repository**
   ```bash
   git clone https://github.com/yourusername/discord-broadcaster-pro.git
   cd discord-broadcaster-pro
   ```

2. **Configure your Discord application**
   - Go to [Discord Developer Portal](https://discord.com/developers/applications)
   - Create a new application or use existing one
   - Go to "OAuth2" section and add your redirect URI: `https://yourdomain.com/auth.php`
   - Go to "Bot" section and create a bot
   - Enable these **Privileged Gateway Intents**:
     - ✅ Server Members Intent
     - ✅ Presence Intent (optional, for online/offline filtering)

3. **Configure the application**
   - Copy `config.php` and fill in your credentials:
   ```php
   return [
       'DISCORD_CLIENT_ID' => 'your_client_id_here',
       'DISCORD_CLIENT_SECRET' => 'your_client_secret_here',
       'REDIRECT_URI' => 'https://yourdomain.com/auth.php',
       'BOT_TOKEN' => 'your_bot_token_here'
   ];
   ```

4. **Upload to your web server**
   - Upload all files to your web server
   - Make sure PHP has write permissions for session handling

5. **Add bot to your server**
   - Generate an invite link with these permissions:
     - Send Messages
     - Read Message History
     - View Channels
   - Add the bot to your Discord server

## 📖 How to Use

### Step 1: Login
1. Visit your website
2. Click "Login with Discord"
3. Authorize the application

### Step 2: Access Broadcasting
1. Click "Start Broadcasting" from the homepage
2. Or visit `/broadcast.php` directly

### Step 3: Connect Your Bot
1. Enter your Discord bot token
2. Click "Connect Bot"
3. Select your Discord server from the dropdown

### Step 4: Compose Message
1. Type your message (max 2000 characters)
2. Choose target audience:
   - **All Members**: Send to everyone
   - **Online Members Only**: Send to currently online users
   - **Offline Members Only**: Send to currently offline users

### Step 5: Send Broadcast
1. Click "Send Broadcast"
2. Confirm your action
3. Wait for completion and view results

## 🔧 Configuration

### Environment Setup

For production deployment, consider:

1. **HTTPS**: Always use HTTPS in production
2. **Rate Limiting**: The app includes 1-second delays between messages
3. **Error Logging**: Enable PHP error logging for debugging
4. **Session Security**: Configure secure session settings

### Discord Bot Permissions

Your bot needs these permissions in the target server:
- ✅ Send Messages
- ✅ Read Message History  
- ✅ View Channels
- ✅ Access to send direct messages to members

### API Limits

- Discord allows 50 requests per second per bot
- The application includes built-in rate limiting
- Large servers may take time to complete broadcasts

## 🚨 Important Notes

### Privacy & Security
- Bot tokens are handled securely and not stored permanently
- User sessions are managed with PHP sessions
- No user data is permanently stored

### Discord Terms of Service
- This application is for legitimate use only
- Users must comply with Discord's Terms of Service
- Avoid spam or unsolicited messages
- Respect user privacy and server rules

### Limitations
- Maximum message length: 2000 characters
- Some users may have DMs disabled
- Bots cannot send DMs to other bots
- Rate limiting may slow down large broadcasts

## 🛠️ Deployment Options

### Railway Deployment
1. Fork this repository
2. Connect to Railway
3. Set environment variables in Railway dashboard
4. Deploy automatically

### Traditional Web Hosting
1. Upload files via FTP/cPanel
2. Configure database if needed
3. Set up SSL certificate
4. Configure domain settings

### VPS/Cloud Server
1. Set up LAMP/LEMP stack
2. Clone repository
3. Configure web server
4. Set up SSL with Let's Encrypt

## 📁 File Structure

```
discord-broadcaster-pro/
├── index.php              # Homepage with login
├── broadcast.php           # Main broadcasting interface
├── auth.php               # Discord OAuth handler
├── login.php              # Login redirect
├── logout.php             # Logout handler
├── config.php             # Configuration file
├── styles.css             # Styling
├── broadcast.js           # Frontend JavaScript
├── README.md              # This file
└── .gitignore            # Git ignore rules
```

## 🔍 Troubleshooting

### Common Issues

**Bot Connection Failed**
- Verify bot token is correct
- Ensure bot is added to target server
- Check that required intents are enabled

**Messages Not Sending**
- Verify bot permissions in server
- Check if users have DMs disabled
- Ensure bot isn't rate limited

**Empty Server List**
- Make sure bot is added to at least one server
- Verify bot has proper permissions
- Check bot token validity

**OAuth Errors**
- Verify client ID and secret
- Check redirect URI matches exactly
- Ensure application is not deleted

### Debug Mode

Enable PHP error reporting for debugging:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## ⚠️ Disclaimer

This application is for educational and legitimate use only. Users are responsible for complying with Discord's Terms of Service and API guidelines. Misuse of this application may result in account suspension or termination.

## 🆘 Support

For issues or questions:
1. Check the troubleshooting section above
2. Verify your bot setup and permissions
3. Ensure you're using valid Discord credentials
4. Create an issue on GitHub for bugs

---

**Made with ❤️ for the Discord community**

*Remember to use this tool responsibly and respect Discord's Terms of Service and your server members' privacy.*
