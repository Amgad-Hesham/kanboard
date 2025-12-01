# Subtask API Procedures

## createSubtask
- Purpose: Create a new subtask
- Parameters:
  - task_id (integer, required)
  - title (string, required)
  - user_id (integer, optional)
  - time_estimated (integer, optional)
  - time_spent (integer, optional)
  - status (integer, optional)
- Result on success: subtask_id
- Result on failure: false

## getSubtask
- Purpose: Get subtask information
- Parameters:
  - subtask_id (integer, required)
- Result on success: subtask properties
- Result on failure: false

## getAllSubtasks
- Purpose: Get all subtasks for a task
- Parameters:
  - task_id (integer, required)
- Result on success: list of subtasks
- Result on failure: false

## updateSubtask
- Purpose: Update a subtask
- Parameters:
  - subtask_id (integer, required)
  - task_id (integer, required)
  - title (string, optional)
  - user_id (integer, optional)
  - time_estimated (integer, optional)
  - time_spent (integer, optional)
  - status (integer, optional)
- Result on success: true
- Result on failure: false

## removeSubtask
- Purpose: Remove a subtask
- Parameters:
  - subtask_id (integer, required)
- Result on success: true
- Result on failure: false
