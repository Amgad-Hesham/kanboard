# Project Metadata API Procedures

## getProjectMetadata
- Purpose: Get all metadata for a project
- Parameters:
  - project_id (integer, required)
- Result on success: metadata dictionary
- Result on failure: false

## getProjectMetadataByName
- Purpose: Get project metadata by name
- Parameters:
  - project_id (integer, required)
  - name (string, required)
- Result on success: metadata value
- Result on failure: empty string

## saveProjectMetadata
- Purpose: Save project metadata
- Parameters:
  - project_id (integer, required)
  - values (array, required)
- Result on success: true
- Result on failure: false

## removeProjectMetadata
- Purpose: Remove project metadata
- Parameters:
  - project_id (integer, required)
  - name (string, required)
- Result on success: true
- Result on failure: false
