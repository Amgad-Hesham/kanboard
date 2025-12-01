# User API Procedures

## createUser
- Purpose: Create a new user
- Parameters:
  - username (string, required)
  - password (string, required)
  - name (string, optional)
  - email (string, optional)
  - role (string, optional)
- Result on success: user_id
- Result on failure: false

## createLdapUser
- Purpose: Create a new LDAP user
- Parameters:
  - username (string, optional)
- Result on success: user_id
- Result on failure: false

## getUser
- Purpose: Get user information
- Parameters:
  - user_id (integer, required)
- Result on success: user properties
- Result on failure: false

## getUserByName
- Purpose: Get user by username
- Parameters:
  - username (string, required)
- Result on success: user properties
- Result on failure: false

## getAllUsers
- Purpose: Get all users
- Parameters: none
- Result on success: list of users
- Result on failure: false

## updateUser
- Purpose: Update a user
- Parameters:
  - user_id (integer, required)
  - username (string, optional)
  - name (string, optional)
  - email (string, optional)
  - role (string, optional)
- Result on success: true
- Result on failure: false

## removeUser
- Purpose: Remove a user
- Parameters:
  - user_id (integer, required)
- Result on success: true
- Result on failure: false

## disableUser
- Purpose: Disable a user
- Parameters:
  - user_id (integer, required)
- Result on success: true
- Result on failure: false

## enableUser
- Purpose: Enable a user
- Parameters:
  - user_id (integer, required)
- Result on success: true
- Result on failure: false

## isActiveUser
- Purpose: Check if user is active
- Parameters:
  - user_id (integer, required)
- Result on success: true or false
- Result on failure: false
