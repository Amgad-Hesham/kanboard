# JWT Authentication Plugin for Kanboard

Modern JWT-based authentication plugin for Kanboard that provides stateless token authentication with access/refresh token pattern, following OAuth 2.0 best practices.

## Features

- ✅ **Modern Authentication Flow**: Login with credentials to receive JWT access and refresh tokens
- ✅ **Stateless Access Tokens**: Short-lived JWT tokens (default: 15 minutes) for API access
- ✅ **Refresh Tokens**: Long-lived tokens (default: 7 days) for obtaining new access tokens
- ✅ **Secure Storage**: Refresh tokens stored in database with revocation support
- ✅ **Bearer Token Authentication**: Use `Authorization: Bearer <token>` header
- ✅ **Token Validation**: Built-in signature verification and expiration checks
- ✅ **Multiple Database Support**: MySQL, PostgreSQL, and SQLite
- ✅ **Security Features**: Token rotation, IP tracking, user agent logging, account lockout support
- ✅ **Clean API**: RESTful endpoints for login, refresh, logout, and validate

## Installation

1. Extract the plugin to the `plugins/JwtAuth` directory:
   ```
   plugins/
   └── JwtAuth/
       ├── Plugin.php
       ├── Auth/
       ├── Api/
       ├── Helper/
       ├── Model/
       └── Schema/
   ```

2. The plugin will automatically create the required database table on first load.

3. Configure JWT secret (IMPORTANT for production):
   
   **Option 1: Environment Variable (Recommended)**
   ```bash
   export JWT_SECRET="your-secret-key-at-least-32-characters-long"
   ```

   **Option 2: Config File**
   Add to `config.php`:
   ```php
   define('JWT_SECRET', 'your-secret-key-at-least-32-characters-long');
   ```

## Configuration Options

Add these constants to your `config.php` to customize behavior:

```php
// Required: JWT signing secret (use strong random string)
define('JWT_SECRET', 'your-secret-key-at-least-32-characters-long');

// Optional: JWT issuer name (default: 'Kanboard')
define('JWT_ISSUER', 'Your App Name');

// Optional: Access token expiration in seconds (default: 900 = 15 minutes)
define('JWT_ACCESS_TOKEN_EXPIRATION', 900);

// Optional: Refresh token expiration in seconds (default: 604800 = 7 days)
define('JWT_REFRESH_TOKEN_EXPIRATION', 604800);

// Optional: Rotate refresh tokens on each use (default: false)
define('JWT_ROTATE_REFRESH_TOKEN', true);

// Optional: Allow token in query parameter (default: false, not recommended)
define('JWT_ALLOW_QUERY_PARAM', false);
```

## API Usage

### 1. Login (Get Tokens)

**Endpoint**: `POST /jsonrpc.php`

**Request**:
```json
{
  "jsonrpc": "2.0",
  "method": "jwt.login",
  "params": {
    "username": "admin",
    "password": "admin"
  },
  "id": 1
}
```

**Response**:
```json
{
  "jsonrpc": "2.0",
  "result": {
    "access_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "refresh_token": "a1b2c3d4e5f6...",
    "token_type": "Bearer",
    "expires_in": 900,
    "user": {
      "id": 1,
      "username": "admin",
      "name": "Administrator",
      "email": "admin@example.com",
      "role": "app-admin"
    }
  },
  "id": 1
}
```

### 2. Use Access Token

**Request**:
```bash
curl -X POST http://localhost/jsonrpc.php \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Content-Type: application/json" \
  -d '{
    "jsonrpc": "2.0",
    "method": "getAllProjects",
    "id": 1
  }'
```

### 3. Refresh Access Token

**Endpoint**: `POST /jsonrpc.php`

**Request**:
```json
{
  "jsonrpc": "2.0",
  "method": "jwt.refresh",
  "params": {
    "refreshToken": "a1b2c3d4e5f6..."
  },
  "id": 1
}
```

**Response**:
```json
{
  "jsonrpc": "2.0",
  "result": {
    "access_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "token_type": "Bearer",
    "expires_in": 900
  },
  "id": 1
}
```

### 4. Validate Token

**Endpoint**: `POST /jsonrpc.php`

**Request**:
```json
{
  "jsonrpc": "2.0",
  "method": "jwt.validate",
  "id": 1
}
```
*Note: Requires Authorization header with Bearer token*

**Response**:
```json
{
  "jsonrpc": "2.0",
  "result": {
    "valid": true,
    "user": {
      "id": 1,
      "username": "admin",
      "name": "Administrator",
      "email": "admin@example.com",
      "role": "app-admin"
    },
    "expires_at": 1701234567,
    "issued_at": 1701233667
  },
  "id": 1
}
```

### 5. Logout (Revoke Refresh Token)

**Endpoint**: `POST /jsonrpc.php`

**Request**:
```json
{
  "jsonrpc": "2.0",
  "method": "jwt.logout",
  "params": {
    "refreshToken": "a1b2c3d4e5f6..."
  },
  "id": 1
}
```

**Response**:
```json
{
  "jsonrpc": "2.0",
  "result": {
    "success": true,
    "message": "Logged out successfully"
  },
  "id": 1
}
```

## Example Client Implementation

### JavaScript (Fetch API)

```javascript
class KanboardJwtClient {
  constructor(baseUrl) {
    this.baseUrl = baseUrl;
    this.accessToken = null;
    this.refreshToken = null;
  }

  async login(username, password) {
    const response = await fetch(`${this.baseUrl}/jsonrpc.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        jsonrpc: '2.0',
        method: 'jwt.login',
        params: { username, password },
        id: 1
      })
    });

    const data = await response.json();
    
    if (data.result) {
      this.accessToken = data.result.access_token;
      this.refreshToken = data.result.refresh_token;
      
      // Store tokens securely (e.g., localStorage, sessionStorage)
      localStorage.setItem('access_token', this.accessToken);
      localStorage.setItem('refresh_token', this.refreshToken);
      
      return data.result;
    }
    
    throw new Error(data.error?.message || 'Login failed');
  }

  async callApi(method, params = {}) {
    // Try with current access token
    let response = await this.makeRequest(method, params);
    
    // If token expired, refresh and retry
    if (response.error && response.error.code === 401) {
      await this.refreshAccessToken();
      response = await this.makeRequest(method, params);
    }
    
    return response;
  }

  async makeRequest(method, params) {
    const response = await fetch(`${this.baseUrl}/jsonrpc.php`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${this.accessToken}`
      },
      body: JSON.stringify({
        jsonrpc: '2.0',
        method,
        params,
        id: Date.now()
      })
    });

    return await response.json();
  }

  async refreshAccessToken() {
    const response = await fetch(`${this.baseUrl}/jsonrpc.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        jsonrpc: '2.0',
        method: 'jwt.refresh',
        params: { refreshToken: this.refreshToken },
        id: 1
      })
    });

    const data = await response.json();
    
    if (data.result) {
      this.accessToken = data.result.access_token;
      localStorage.setItem('access_token', this.accessToken);
      
      // Update refresh token if rotated
      if (data.result.refresh_token) {
        this.refreshToken = data.result.refresh_token;
        localStorage.setItem('refresh_token', this.refreshToken);
      }
    } else {
      // Refresh failed, clear tokens and require re-login
      this.logout();
      throw new Error('Session expired, please login again');
    }
  }

  async logout() {
    if (this.refreshToken) {
      await fetch(`${this.baseUrl}/jsonrpc.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          jsonrpc: '2.0',
          method: 'jwt.logout',
          params: { refreshToken: this.refreshToken },
          id: 1
        })
      });
    }

    this.accessToken = null;
    this.refreshToken = null;
    localStorage.removeItem('access_token');
    localStorage.removeItem('refresh_token');
  }
}

// Usage
const client = new KanboardJwtClient('http://localhost');

// Login
await client.login('admin', 'admin');

// Make API calls
const projects = await client.callApi('getAllProjects');
const tasks = await client.callApi('getAllTasks', { project_id: 1 });

// Logout
await client.logout();
```

### Python

```python
import requests
import time

class KanboardJwtClient:
    def __init__(self, base_url):
        self.base_url = base_url
        self.access_token = None
        self.refresh_token = None

    def login(self, username, password):
        response = requests.post(
            f"{self.base_url}/jsonrpc.php",
            json={
                "jsonrpc": "2.0",
                "method": "jwt.login",
                "params": {"username": username, "password": password},
                "id": 1
            }
        )
        data = response.json()
        
        if "result" in data:
            self.access_token = data["result"]["access_token"]
            self.refresh_token = data["result"]["refresh_token"]
            return data["result"]
        
        raise Exception(data.get("error", {}).get("message", "Login failed"))

    def call_api(self, method, params=None):
        headers = {
            "Authorization": f"Bearer {self.access_token}",
            "Content-Type": "application/json"
        }
        
        response = requests.post(
            f"{self.base_url}/jsonrpc.php",
            json={
                "jsonrpc": "2.0",
                "method": method,
                "params": params or {},
                "id": int(time.time())
            },
            headers=headers
        )
        
        data = response.json()
        
        # If token expired, refresh and retry
        if "error" in data and data["error"].get("code") == 401:
            self.refresh_access_token()
            return self.call_api(method, params)
        
        return data

    def refresh_access_token(self):
        response = requests.post(
            f"{self.base_url}/jsonrpc.php",
            json={
                "jsonrpc": "2.0",
                "method": "jwt.refresh",
                "params": {"refreshToken": self.refresh_token},
                "id": 1
            }
        )
        
        data = response.json()
        
        if "result" in data:
            self.access_token = data["result"]["access_token"]
            if "refresh_token" in data["result"]:
                self.refresh_token = data["result"]["refresh_token"]
        else:
            raise Exception("Session expired, please login again")

    def logout(self):
        if self.refresh_token:
            requests.post(
                f"{self.base_url}/jsonrpc.php",
                json={
                    "jsonrpc": "2.0",
                    "method": "jwt.logout",
                    "params": {"refreshToken": self.refresh_token},
                    "id": 1
                }
            )
        
        self.access_token = None
        self.refresh_token = None

# Usage
client = KanboardJwtClient("http://localhost")

# Login
client.login("admin", "admin")

# Make API calls
projects = client.call_api("getAllProjects")
tasks = client.call_api("getAllTasks", {"project_id": 1})

# Logout
client.logout()
```

## Security Considerations

1. **Secret Key**: Always use a strong, random secret key for JWT signing (minimum 32 characters)
2. **HTTPS**: Always use HTTPS in production to protect tokens in transit
3. **Token Storage**: Store refresh tokens securely (httpOnly cookies, secure storage)
4. **Token Expiration**: Use short-lived access tokens (15 minutes recommended)
5. **Token Rotation**: Enable refresh token rotation for additional security
6. **Token Revocation**: Implement logout to revoke refresh tokens
7. **Rate Limiting**: Implement rate limiting on login endpoint
8. **Account Lockout**: Kanboard's built-in account lockout still applies

## Database Schema

The plugin creates a `jwt_refresh_tokens` table:

```sql
CREATE TABLE jwt_refresh_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    refresh_token VARCHAR(255) NOT NULL,
    expires_at BIGINT NOT NULL,
    created_at BIGINT NOT NULL,
    last_used_at BIGINT DEFAULT NULL,
    revoked TINYINT(1) DEFAULT 0,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## Maintenance

### Cleanup Expired Tokens

Add a periodic task to clean up expired tokens:

```php
// In a scheduled job or cron
$this->jwtTokenModel->cleanup();
```

### Revoke All User Tokens

When changing a user's password or suspending their account:

```php
$this->jwtTokenModel->revokeAllByUser($userId);
```

## Troubleshooting

### Token not recognized

- Ensure JWT_SECRET is set and matches across all instances
- Check Authorization header format: `Bearer <token>`
- Verify token hasn't expired

### Login fails

- Check username/password are correct
- Verify user account is active
- Check if login form is disabled for the user (LDAP users)

### Database errors

- Ensure plugin schema migrations ran successfully
- Check database permissions

## License

MIT License - See Kanboard's main license

## Support

For issues and feature requests, please use the GitHub issue tracker.

## Version History

- **1.0.0** (2025-12-01): Initial release
  - JWT access and refresh tokens
  - Login, refresh, logout, validate endpoints
  - MySQL, PostgreSQL, SQLite support
  - Token rotation and revocation
