# Comment API Procedures

## createComment
- Purpose: Create a new comment
- Parameters:
  - task_id (integer, required)
  - user_id (integer, required)
  - content (string, required)
- Result on success: comment_id
- Result on failure: false

## getComment
- Purpose: Get a comment
- Parameters:
  - comment_id (integer, required)
- Result on success: comment properties
- Result on failure: false

## getAllComments
- Purpose: Get all comments for a task
- Parameters:
  - task_id (integer, required)
- Result on success: list of comments
- Result on failure: false

## updateComment
- Purpose: Update a comment
- Parameters:
  - comment_id (integer, required)
  - content (string, required)
- Result on success: true
- Result on failure: false

## removeComment
- Purpose: Remove a comment
- Parameters:
  - comment_id (integer, required)
- Result on success: true
- Result on failure: false
