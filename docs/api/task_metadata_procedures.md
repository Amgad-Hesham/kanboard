# Task Metadata API Procedures

## getTaskMetadata
- Purpose: Get all metadata for a task
- Parameters:
  - task_id (integer, required)
- Result on success: metadata dictionary
- Result on failure: false

## getTaskMetadataByName
- Purpose: Get task metadata by name
- Parameters:
  - task_id (integer, required)
  - name (string, required)
- Result on success: metadata value
- Result on failure: empty string

## saveTaskMetadata
- Purpose: Save task metadata
- Parameters:
  - task_id (integer, required)
  - values (array, required)
- Result on success: true
- Result on failure: false

## removeTaskMetadata
- Purpose: Remove task metadata
- Parameters:
  - task_id (integer, required)
  - name (string, required)
- Result on success: true
- Result on failure: false
