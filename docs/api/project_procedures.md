# Project API Procedures

## createProject
- Purpose: Create a new project
- Parameters:
  - name (string, required)
  - description (string, optional)
- Result on success: project_id
- Result on failure: false

## getProjectById
- Purpose: Get project information by ID
- Parameters:
  - project_id (integer, required)
- Result on success: project properties
- Result on failure: false

## getProjectByName
- Purpose: Get project information by name
- Parameters:
  - name (string, required)
- Result on success: project properties
- Result on failure: false

## getProjectByIdentifier
- Purpose: Get project information by identifier
- Parameters:
  - identifier (string, required)
- Result on success: project properties
- Result on failure: false

## getProjectByEmail
- Purpose: Get project information by email address
- Parameters:
  - email (string, required)
- Result on success: project properties
- Result on failure: false

## getAllProjects
- Purpose: Get all projects
- Parameters: none
- Result on success: list of projects
- Result on failure: false

## updateProject
- Purpose: Update a project
- Parameters:
  - project_id (integer, required)
  - name (string, optional)
  - description (string, optional)
- Result on success: true
- Result on failure: false

## removeProject
- Purpose: Remove a project
- Parameters:
  - project_id (integer, required)
- Result on success: true
- Result on failure: false

## enableProject
- Purpose: Enable a project
- Parameters:
  - project_id (integer, required)
- Result on success: true
- Result on failure: false

## disableProject
- Purpose: Disable a project
- Parameters:
  - project_id (integer, required)
- Result on success: true
- Result on failure: false

## enableProjectPublicAccess
- Purpose: Enable public access for a project
- Parameters:
  - project_id (integer, required)
- Result on success: true
- Result on failure: false

## disableProjectPublicAccess
- Purpose: Disable public access for a project
- Parameters:
  - project_id (integer, required)
- Result on success: true
- Result on failure: false

## getProjectActivity
- Purpose: Get project activity
- Parameters:
  - project_id (integer, required)
- Result on success: list of events
- Result on failure: false

## getProjectActivities
- Purpose: Get project activities
- Parameters:
  - project_ids (array, required)
- Result on success: list of events
- Result on failure: false
