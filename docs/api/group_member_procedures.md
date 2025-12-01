# Group Member API Procedures

## getMemberGroups
- Purpose: Get all groups for a user
- Parameters:
  - user_id (integer, required)
- Result on success: list of groups
- Result on failure: false

## getGroupMembers
- Purpose: Get all members of a group
- Parameters:
  - group_id (integer, required)
- Result on success: list of users
- Result on failure: false

## addGroupMember
- Purpose: Add a user to a group
- Parameters:
  - group_id (integer, required)
  - user_id (integer, required)
- Result on success: true
- Result on failure: false

## removeGroupMember
- Purpose: Remove a user from a group
- Parameters:
  - group_id (integer, required)
  - user_id (integer, required)
- Result on success: true
- Result on failure: false

## isGroupMember
- Purpose: Check if a user is member of a group
- Parameters:
  - group_id (integer, required)
  - user_id (integer, required)
- Result on success: true or false
- Result on failure: false
