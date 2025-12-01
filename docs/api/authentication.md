# API Authentication

## API endpoint

URL: https://YOUR_SERVER/jsonrpc.php

```
https://YOUR_SERVER/jsonrpc.php
```

## Default method (HTTP Basic)

### Application credentials
- Username: jsonrpc
- Password: API token on the settings page

```
jsonrpc
```

### User credentials
- Username: username
- Password: user password or personal access token

The API use the [HTTP Basic Authentication Scheme described in the RFC2617](http://www.ietf.org/rfc/rfc2617.txt).

## Custom HTTP header

You can use an alternative HTTP header for authentication if your server has a very specific configuration.
- The header name can be anything, for example, X-API-Auth.
- The header value is the username:password encoded in Base64.

```
X-API-Auth
```

```
username:password
```

Configuration:
1. Define your custom header in your config.php: define('API_AUTHENTICATION_HEADER', 'X-API-Auth');
2. Encode the credentials in Base64. Example with PHP: base64_encode('jsonrpc:19ffd9709d03ce50675c3a43d1c49c1ac207f4bc45f06c5b2701fbdf8929');
3. Test with curl:

```
config.php
```

```
define('API_AUTHENTICATION_HEADER', 'X-API-Auth');
```

```
base64_encode('jsonrpc:19ffd9709d03ce50675c3a43d1c49c1ac207f4bc45f06c5b2701fbdf8929');
```

```
curl \
-H 'X-API-Auth: anNvbnJwYzoxOWZmZDk3MDlkMDNjZTUwNjc1YzNhNDNkMWM0OWMxYWMyMDdmNGJjNDVmMDZjNWIyNzAxZmJkZjg5Mjk=' \
-d '{"jsonrpc": "2.0", "method": "getAllProjects", "id": 1}' \
http://localhost/kanboard/jsonrpc.php
```

## Authentication error

If the credentials are wrong, you will receive a 401 Not Authorized and the corresponding JSON response.

```
401 Not Authorized
```

## Authorization error

If the connected user is not allowed to access to the resource, you will receive a 403 Forbidden.

```
403 Forbidden
```
