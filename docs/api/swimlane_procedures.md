# Swimlane API Procedures

## getActiveSwimlanes
- Purpose: Get all active swimlanes for a project
- Parameters:
  - project_id (integer, required)
- Result on success: list of swimlanes
- Result on failure: false

## getAllSwimlanes
- Purpose: Get all swimlanes for a project
- Parameters:
  - project_id (integer, required)
- Result on success: list of swimlanes
- Result on failure: false

## getSwimlane
- Purpose: Get default swimlane
- Parameters:
  - project_id (integer, required)
- Result on success: swimlane properties
- Result on failure: false

## getSwimlaneById
- Purpose: Get swimlane by ID
- Parameters:
  - swimlane_id (integer, required)
- Result on success: swimlane properties
- Result on failure: false

## getSwimlaneByName
- Purpose: Get swimlane by name
- Parameters:
  - project_id (integer, required)
  - name (string, required)
- Result on success: swimlane properties
- Result on failure: false

## changeSwimlanePosition
- Purpose: Change swimlane position
- Parameters:
  - project_id (integer, required)
  - swimlane_id (integer, required)
  - position (integer, required)
- Result on success: true
- Result on failure: false

## updateSwimlane
- Purpose: Update a swimlane
- Parameters:
  - swimlane_id (integer, required)
  - name (string, required)
  - description (string, optional)
- Result on success: true
- Result on failure: false

## addSwimlane
- Purpose: Add a new swimlane
- Parameters:
  - project_id (integer, required)
  - name (string, required)
  - description (string, optional)
- Result on success: swimlane_id
- Result on failure: false

## removeSwimlane
- Purpose: Remove a swimlane
- Parameters:
  - project_id (integer, required)
  - swimlane_id (integer, required)
- Result on success: true
- Result on failure: false

## disableSwimlane
- Purpose: Disable a swimlane
- Parameters:
  - project_id (integer, required)
  - swimlane_id (integer, required)
- Result on success: true
- Result on failure: false

## enableSwimlane
- Purpose: Enable a swimlane
- Parameters:
  - project_id (integer, required)
  - swimlane_id (integer, required)
- Result on success: true
- Result on failure: false
