# Project File API Procedures

## createProjectFile
- Purpose: Create and upload a new project file
- Parameters:
  - project_id (integer, required)
  - filename (string, required)
  - blob (string, required - base64 encoded)
- Result on success: file_id
- Result on failure: false

## getAllProjectFiles
- Purpose: Get all files for a project
- Parameters:
  - project_id (integer, required)
- Result on success: list of files
- Result on failure: false

## getProjectFile
- Purpose: Get project file information
- Parameters:
  - file_id (integer, required)
- Result on success: file properties
- Result on failure: false

## downloadProjectFile
- Purpose: Download project file
- Parameters:
  - file_id (integer, required)
- Result on success: base64 encoded file content
- Result on failure: false

## removeProjectFile
- Purpose: Remove a project file
- Parameters:
  - file_id (integer, required)
- Result on success: true
- Result on failure: false

## removeAllProjectFiles
- Purpose: Remove all files for a project
- Parameters:
  - project_id (integer, required)
- Result on success: true
- Result on failure: false
