# Task API Procedures

## createTask
- Purpose: Create a new task
- Parameters:
  - title (string, required)
  - project_id (integer, required)
  - color_id (string, optional)
  - column_id (integer, optional)
  - owner_id (integer, optional)
  - creator_id (integer, optional)
  - date_due (string, optional)
  - description (string, optional)
  - category_id (integer, optional)
  - score (integer, optional)
  - swimlane_id (integer, optional)
  - recurrence_status (integer, optional)
  - recurrence_trigger (integer, optional)
  - recurrence_factor (integer, optional)
  - recurrence_timeframe (integer, optional)
  - recurrence_basedate (integer, optional)
- Result on success: task_id
- Result on failure: false

## getTask
- Purpose: Get task information
- Parameters:
  - task_id (integer, required)
- Result on success: task properties
- Result on failure: false

## getTaskByReference
- Purpose: Get task by reference
- Parameters:
  - project_id (integer, required)
  - reference (string, required)
- Result on success: task properties
- Result on failure: false

## getAllTasks
- Purpose: Get all tasks for a project
- Parameters:
  - project_id (integer, required)
  - status_id (integer, optional)
- Result on success: list of tasks
- Result on failure: false

## getOverdueTasks
- Purpose: Get all overdue tasks
- Parameters: none
- Result on success: list of tasks
- Result on failure: false

## getOverdueTasksByProject
- Purpose: Get overdue tasks by project
- Parameters:
  - project_id (integer, required)
- Result on success: list of tasks
- Result on failure: false

## updateTask
- Purpose: Update a task
- Parameters:
  - task_id (integer, required)
  - title (string, optional)
  - color_id (string, optional)
  - owner_id (integer, optional)
  - date_due (string, optional)
  - description (string, optional)
  - category_id (integer, optional)
  - score (integer, optional)
  - recurrence_status (integer, optional)
  - recurrence_trigger (integer, optional)
  - recurrence_factor (integer, optional)
  - recurrence_timeframe (integer, optional)
  - recurrence_basedate (integer, optional)
- Result on success: true
- Result on failure: false

## openTask
- Purpose: Open a task
- Parameters:
  - task_id (integer, required)
- Result on success: true
- Result on failure: false

## closeTask
- Purpose: Close a task
- Parameters:
  - task_id (integer, required)
- Result on success: true
- Result on failure: false

## removeTask
- Purpose: Remove a task
- Parameters:
  - task_id (integer, required)
- Result on success: true
- Result on failure: false

## moveTaskPosition
- Purpose: Move task position
- Parameters:
  - project_id (integer, required)
  - task_id (integer, required)
  - column_id (integer, required)
  - position (integer, required)
  - swimlane_id (integer, optional)
- Result on success: true
- Result on failure: false

## moveTaskToProject
- Purpose: Move task to another project
- Parameters:
  - task_id (integer, required)
  - project_id (integer, required)
  - swimlane_id (integer, optional)
  - column_id (integer, optional)
  - category_id (integer, optional)
  - owner_id (integer, optional)
- Result on success: true
- Result on failure: false

## duplicateTaskToProject
- Purpose: Duplicate task to another project
- Parameters:
  - task_id (integer, required)
  - project_id (integer, required)
  - swimlane_id (integer, optional)
  - column_id (integer, optional)
  - category_id (integer, optional)
  - owner_id (integer, optional)
- Result on success: task_id
- Result on failure: false

## searchTasks
- Purpose: Search tasks
- Parameters:
  - project_id (integer, required)
  - query (string, required)
- Result on success: list of tasks
- Result on failure: false
