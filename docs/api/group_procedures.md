# Group API Procedures

## createGroup
- Purpose: Create a new group
- Parameters:
  - name (string, required)
  - external_id (string, optional)
- Result on success: group_id
- Result on failure: false

## updateGroup
- Purpose: Update a group
- Parameters:
  - group_id (integer, required)
  - name (string, optional)
  - external_id (string, optional)
- Result on success: true
- Result on failure: false

## removeGroup
- Purpose: Remove a group
- Parameters:
  - group_id (integer, required)
- Result on success: true
- Result on failure: false

## getGroup
- Purpose: Get one group
- Parameters:
  - group_id (integer, required)
- Result on success: group properties
- Result on failure: false

## getAllGroups
- Purpose: Get all groups
- Parameters: none
- Result on success: list of groups
- Result on failure: false
