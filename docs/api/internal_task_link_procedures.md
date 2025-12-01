# Internal Task Link API Procedures

## createTaskLink
- Purpose: Create a link between two tasks
- Parameters:
  - task_id (integer, required)
  - opposite_task_id (integer, required)
  - link_id (integer, required)
- Result on success: task_link_id
- Result on failure: false

## updateTaskLink
- Purpose: Update a task link
- Parameters:
  - task_link_id (integer, required)
  - task_id (integer, required)
  - opposite_task_id (integer, required)
  - link_id (integer, required)
- Result on success: true
- Result on failure: false

## getTaskLinkById
- Purpose: Get a task link
- Parameters:
  - task_link_id (integer, required)
- Result on success: task link properties
- Result on failure: false

## getAllTaskLinks
- Purpose: Get all links for a task
- Parameters:
  - task_id (integer, required)
- Result on success: list of task links
- Result on failure: false

## removeTaskLink
- Purpose: Remove a task link
- Parameters:
  - task_link_id (integer, required)
- Result on success: true
- Result on failure: false
