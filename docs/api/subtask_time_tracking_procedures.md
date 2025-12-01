# Subtask Time Tracking API Procedures

## hasSubtaskTimer
- Purpose: Check if a subtask timer is started
- Parameters:
  - subtask_id (integer, required)
  - user_id (integer, optional)
- Result on success: true or false
- Result on failure: false

## setSubtaskStartTime
- Purpose: Start subtask timer
- Parameters:
  - subtask_id (integer, required)
  - user_id (integer, optional)
- Result on success: true
- Result on failure: false

## setSubtaskEndTime
- Purpose: Stop subtask timer
- Parameters:
  - subtask_id (integer, required)
  - user_id (integer, optional)
- Result on success: true
- Result on failure: false

## getSubtaskTimeSpent
- Purpose: Get time spent on a subtask
- Parameters:
  - subtask_id (integer, required)
  - user_id (integer, optional)
- Result on success: time spent in hours
- Result on failure: false
