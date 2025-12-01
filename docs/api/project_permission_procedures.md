# Project Permission API Procedures

## getProjectUsers
- Purpose: Get all users for a project
- Parameters:
  - project_id (integer, required)
- Result on success: list of users with roles
- Result on failure: false

## getAssignableUsers
- Purpose: Get assignable users for a project
- Parameters:
  - project_id (integer, required)
  - prepend_unassigned (boolean, optional)
- Result on success: dictionary of user_id => username
- Result on failure: false

## addProjectUser
- Purpose: Add a user to a project
- Parameters:
  - project_id (integer, required)
  - user_id (integer, required)
  - role (string, optional)
- Result on success: true
- Result on failure: false

## addProjectGroup
- Purpose: Add a group to a project
- Parameters:
  - project_id (integer, required)
  - group_id (integer, required)
  - role (string, optional)
- Result on success: true
- Result on failure: false

## removeProjectUser
- Purpose: Remove a user from a project
- Parameters:
  - project_id (integer, required)
  - user_id (integer, required)
- Result on success: true
- Result on failure: false

## removeProjectGroup
- Purpose: Remove a group from a project
- Parameters:
  - project_id (integer, required)
  - group_id (integer, required)
- Result on success: true
- Result on failure: false

## changeProjectUserRole
- Purpose: Change user role for a project
- Parameters:
  - project_id (integer, required)
  - user_id (integer, required)
  - role (string, required)
- Result on success: true
- Result on failure: false

## changeProjectGroupRole
- Purpose: Change group role for a project
- Parameters:
  - project_id (integer, required)
  - group_id (integer, required)
  - role (string, required)
- Result on success: true
- Result on failure: false

## getProjectUserRole
- Purpose: Get user role for a project
- Parameters:
  - project_id (integer, required)
  - user_id (integer, required)
- Result on success: role name
- Result on failure: false
