# Tags API Procedures

## getAllTags
- Purpose: Get all tags
- Parameters: none
- Result on success: list of tags
- Result on failure: false

## getTagsByProject
- Purpose: Get all tags for a project
- Parameters:
  - project_id (integer, required)
- Result on success: list of tags
- Result on failure: false

## createTag
- Purpose: Create a new tag
- Parameters:
  - project_id (integer, required)
  - tag (string, required)
- Result on success: tag_id
- Result on failure: false

## updateTag
- Purpose: Update a tag
- Parameters:
  - tag_id (integer, required)
  - tag (string, required)
- Result on success: true
- Result on failure: false

## removeTag
- Purpose: Remove a tag
- Parameters:
  - tag_id (integer, required)
- Result on success: true
- Result on failure: false

## setTaskTags
- Purpose: Set tags for a task
- Parameters:
  - project_id (integer, required)
  - task_id (integer, required)
  - tags (array, required)
- Result on success: true
- Result on failure: false

## getTaskTags
- Purpose: Get tags for a task
- Parameters:
  - task_id (integer, required)
- Result on success: dictionary of tag_id => tag
- Result on failure: false
