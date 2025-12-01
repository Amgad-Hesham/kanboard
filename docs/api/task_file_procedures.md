# Task File API Procedures

## createTaskFile
- Purpose: Create and upload a task file
- Parameters:
  - project_id (integer, required)
  - task_id (integer, required)
  - filename (string, required)
  - blob (string, required - base64 encoded)
- Result on success: file_id
- Result on failure: false

## getAllTaskFiles
- Purpose: Get all files for a task
- Parameters:
  - task_id (integer, required)
- Result on success: list of files
- Result on failure: false

## getTaskFile
- Purpose: Get task file information
- Parameters:
  - file_id (integer, required)
- Result on success: file properties
- Result on failure: false

## downloadTaskFile
- Purpose: Download task file
- Parameters:
  - file_id (integer, required)
- Result on success: base64 encoded file content
- Result on failure: false

## removeTaskFile
- Purpose: Remove a task file
- Parameters:
  - file_id (integer, required)
- Result on success: true
- Result on failure: false

## removeAllTaskFiles
- Purpose: Remove all files for a task
- Parameters:
  - task_id (integer, required)
- Result on success: true
- Result on failure: false
