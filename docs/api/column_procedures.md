# Column API Procedures

## getColumns
- Purpose: Get all columns for a project
- Parameters:
  - project_id (integer, required)
- Result on success: list of columns
- Result on failure: false

## getColumn
- Purpose: Get a single column
- Parameters:
  - column_id (integer, required)
- Result on success: column properties
- Result on failure: false

## changeColumnPosition
- Purpose: Change column position
- Parameters:
  - project_id (integer, required)
  - column_id (integer, required)
  - position (integer, required)
- Result on success: true
- Result on failure: false

## updateColumn
- Purpose: Update column properties
- Parameters:
  - column_id (integer, required)
  - title (string, required)
  - task_limit (integer, optional)
  - description (string, optional)
- Result on success: true
- Result on failure: false

## addColumn
- Purpose: Add a new column
- Parameters:
  - project_id (integer, required)
  - title (string, required)
  - task_limit (integer, optional)
  - description (string, optional)
- Result on success: column_id
- Result on failure: false

## removeColumn
- Purpose: Remove a column
- Parameters:
  - column_id (integer, required)
- Result on success: true
- Result on failure: false
